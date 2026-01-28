<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerRequest;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers with pagination and search.
     * Supports search by name or phone number.
     */
    public function index(Request $request)
    {
        $query = Customer::query();

        // Search functionality for name or phone
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        // Eager load transaction count to avoid N+1 queries
        $customers = $query->withCount('creditTransactions')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new customer.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created customer in storage.
     */
    public function store(CustomerRequest $request)
    {
        try {
            $customer = Customer::create($request->validated());

            return redirect()
                ->route('customers.show', $customer)
                ->with('success', 'Pelanggan berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan pelanggan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified customer with their transactions.
     */
    public function show(Customer $customer)
    {
        // Eager load credit transactions with related data and pagination
        $transactions = $customer->creditTransactions()
            ->with('product')
            ->orderBy('transaction_date', 'desc')
            ->paginate(10);

        return view('customers.show', compact('customer', 'transactions'));
    }

    /**
     * Show the form for editing the specified customer.
     */
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified customer in storage.
     */
    public function update(CustomerRequest $request, Customer $customer)
    {
        try {
            $customer->update($request->validated());

            return redirect()
                ->route('customers.show', $customer)
                ->with('success', 'Data pelanggan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data pelanggan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified customer from storage.
     * Only allows deletion if customer has no active transactions.
     */
    public function destroy(Customer $customer)
    {
        try {
            // Check if customer has any active transactions
            $activeTransactionsCount = $customer->creditTransactions()
                ->where('status', 'active')
                ->count();

            if ($activeTransactionsCount > 0) {
                return redirect()
                    ->back()
                    ->with('error', 'Tidak dapat menghapus pelanggan dengan transaksi aktif.');
            }

            // Check if customer has any transactions at all
            $totalTransactionsCount = $customer->creditTransactions()->count();

            if ($totalTransactionsCount > 0) {
                return redirect()
                    ->back()
                    ->with('error', 'Tidak dapat menghapus pelanggan yang memiliki riwayat transaksi.');
            }

            $customer->delete();

            return redirect()
                ->route('customers.index')
                ->with('success', 'Pelanggan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menghapus pelanggan: ' . $e->getMessage());
        }
    }
}
