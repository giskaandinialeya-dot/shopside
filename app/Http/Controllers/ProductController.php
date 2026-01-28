<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of products with pagination.
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Optional: Search functionality for product name
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('name', 'like', '%' . $search . '%');
        }

        // Eager load transaction count to avoid N+1 queries
        $products = $query->withCount('creditTransactions')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(ProductRequest $request)
    {
        try {
            $product = Product::create($request->validated());

            return redirect()
                ->route('products.show', $product)
                ->with('success', 'Produk berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan produk: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified product with related transactions.
     */
    public function show(Product $product)
    {
        // Eager load credit transactions with related data and pagination
        $transactions = $product->creditTransactions()
            ->with('customer')
            ->orderBy('transaction_date', 'desc')
            ->paginate(10);

        return view('products.show', compact('product', 'transactions'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(ProductRequest $request, Product $product)
    {
        try {
            $product->update($request->validated());

            return redirect()
                ->route('products.show', $product)
                ->with('success', 'Data produk berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data produk: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified product from storage.
     * Only allows deletion if product has no related transactions.
     */
    public function destroy(Product $product)
    {
        try {
            // Check if product has any related transactions
            $transactionsCount = $product->creditTransactions()->count();

            if ($transactionsCount > 0) {
                return redirect()
                    ->back()
                    ->with('error', 'Tidak dapat menghapus produk yang memiliki transaksi.');
            }

            $product->delete();

            return redirect()
                ->route('products.index')
                ->with('success', 'Produk berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menghapus produk: ' . $e->getMessage());
        }
    }
}
