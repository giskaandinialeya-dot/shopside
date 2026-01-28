<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreditTransactionRequest;
use App\Models\CreditTransaction;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CreditTransactionController extends Controller
{
    /**
     * Display a listing of credit transactions with pagination and filters.
     */
    public function index(Request $request)
    {
        $query = CreditTransaction::with(['customer', 'product']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by customer
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        $transactions = $query->orderBy('transaction_date', 'desc')->paginate(10);
        $customers = Customer::orderBy('name')->get();

        return view('transactions.index', compact('transactions', 'customers'));
    }

    /**
     * Show the form for creating a new credit transaction.
     */
    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();

        return view('transactions.create', compact('customers', 'products'));
    }

    /**
     * Store a newly created credit transaction in storage.
     */
    public function store(CreditTransactionRequest $request)
    {
        try {
            DB::beginTransaction();

            $product = Product::findOrFail($request->product_id);

            // Calculate transaction amounts
            $totalPrice = $product->price * $request->quantity;
            $remainingAmount = $totalPrice - $request->down_payment;
            $installmentAmount = $remainingAmount / $request->installment_period;

            // Create the transaction
            $transaction = CreditTransaction::create([
                'customer_id' => $request->customer_id,
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'total_price' => $totalPrice,
                'down_payment' => $request->down_payment,
                'remaining_amount' => $remainingAmount,
                'installment_amount' => $installmentAmount,
                'installment_period' => $request->installment_period,
                'status' => 'active',
                'transaction_date' => $request->transaction_date,
            ]);

            // Generate installment schedule
            $transaction->generateInstallments();

            // Decrease product stock
            $product->decreaseStock($request->quantity);

            DB::commit();

            return redirect()
                ->route('transactions.show', $transaction)
                ->with('success', 'Transaksi kredit berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal membuat transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified credit transaction with installment schedule.
     */
    public function show(CreditTransaction $transaction)
    {
        $transaction->load(['customer', 'product', 'installments' => function ($query) {
            $query->orderBy('installment_number');
        }, 'payments']);

        return view('transactions.show', compact('transaction'));
    }

    /**
     * Cancel the specified credit transaction and restore stock.
     */
    public function cancel(CreditTransaction $transaction)
    {
        try {
            // Check if transaction has any payments
            if ($transaction->payments()->count() > 0) {
                return redirect()
                    ->back()
                    ->with('error', 'Tidak dapat membatalkan transaksi yang sudah ada pembayaran.');
            }

            // Check if transaction is already cancelled or paid
            if (in_array($transaction->status, ['cancelled', 'paid'])) {
                return redirect()
                    ->back()
                    ->with('error', 'Transaksi sudah ' . $transaction->status . '.');
            }

            DB::beginTransaction();

            // Cancel the transaction (this will restore stock)
            $transaction->cancel();

            DB::commit();

            return redirect()
                ->route('transactions.index')
                ->with('success', 'Transaksi berhasil dibatalkan dan stok dikembalikan.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'Gagal membatalkan transaksi: ' . $e->getMessage());
        }
    }
}
