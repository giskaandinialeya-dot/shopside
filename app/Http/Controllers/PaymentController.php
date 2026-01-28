<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\CreditTransaction;
use App\Models\Installment;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Show the form for creating a new payment.
     * Display unpaid installments for the transaction.
     *
     * @param CreditTransaction $transaction
     * @return View
     */
    public function create(CreditTransaction $transaction): View
    {
        // Load relationships
        $transaction->load(['customer', 'product']);
        
        // Get unpaid installments
        $unpaidInstallments = $transaction->installments()
            ->where('status', '!=', 'paid')
            ->orderBy('installment_number')
            ->get();

        return view('payments.create', compact('transaction', 'unpaidInstallments'));
    }

    /**
     * Store a newly created payment in storage.
     * Update installment status, reduce remaining debt, and check if all paid.
     *
     * @param PaymentRequest $request
     * @return RedirectResponse
     */
    public function store(PaymentRequest $request): RedirectResponse
    {
        try {
            $validated = $request->validated();

            // Get the installment
            $installment = Installment::findOrFail($validated['installment_id']);
            $transaction = $installment->creditTransaction;

            // Create the payment
            $payment = Payment::create([
                'credit_transaction_id' => $transaction->id,
                'installment_id' => $installment->id,
                'amount' => $validated['amount'],
                'payment_date' => $validated['payment_date'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // Mark installment as paid
            $installment->markAsPaid(\Carbon\Carbon::parse($validated['payment_date']));

            // Update remaining amount on transaction
            $transaction->remaining_amount -= $validated['amount'];
            $transaction->save();

            // Check if all installments are paid
            $unpaidCount = $transaction->installments()
                ->where('status', '!=', 'paid')
                ->count();

            if ($unpaidCount === 0) {
                $transaction->markAsPaid();
            }

            return redirect()
                ->route('payments.index', $transaction)
                ->with('success', 'Pembayaran berhasil dicatat.');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal mencatat pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Display payment history for a specific transaction.
     *
     * @param CreditTransaction $transaction
     * @return View
     */
    public function index(CreditTransaction $transaction): View
    {
        // Load relationships
        $transaction->load(['customer', 'product']);
        
        // Get all payments for this transaction with pagination
        $payments = $transaction->payments()
            ->with('installment')
            ->orderBy('payment_date', 'desc')
            ->paginate(10);

        return view('payments.index', compact('transaction', 'payments'));
    }
}
