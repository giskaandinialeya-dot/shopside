<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class CreditTransaction extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'customer_id',
        'product_id',
        'quantity',
        'total_price',
        'down_payment',
        'remaining_amount',
        'installment_amount',
        'installment_period',
        'status',
        'transaction_date',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'transaction_date' => 'date',
            'total_price' => 'decimal:2',
            'down_payment' => 'decimal:2',
            'remaining_amount' => 'decimal:2',
            'installment_amount' => 'decimal:2',
        ];
    }

    /**
     * Get the customer that owns this transaction.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the product for this transaction.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get all installments for this transaction.
     */
    public function installments(): HasMany
    {
        return $this->hasMany(Installment::class);
    }

    /**
     * Get all payments for this transaction.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Generate installment schedule automatically.
     * Creates N installments based on installment_period.
     *
     * @return void
     */
    public function generateInstallments(): void
    {
        $installmentAmount = $this->remaining_amount / $this->installment_period;
        $transactionDate = Carbon::parse($this->transaction_date);

        for ($i = 1; $i <= $this->installment_period; $i++) {
            $dueDate = $transactionDate->copy()->addMonths($i);

            Installment::create([
                'credit_transaction_id' => $this->id,
                'installment_number' => $i,
                'amount' => $installmentAmount,
                'due_date' => $dueDate,
                'status' => 'pending',
            ]);
        }
    }

    /**
     * Calculate the remaining debt for this transaction.
     * Sum of unpaid installments.
     *
     * @return float
     */
    public function calculateRemainingDebt(): float
    {
        return $this->installments()
            ->where('status', '!=', 'paid')
            ->sum('amount');
    }

    /**
     * Mark this transaction as paid.
     *
     * @return void
     */
    public function markAsPaid(): void
    {
        $this->status = 'paid';
        $this->remaining_amount = 0;
        $this->save();
    }

    /**
     * Cancel this transaction and restore product stock.
     *
     * @return void
     */
    public function cancel(): void
    {
        // Restore product stock
        $this->product->increaseStock($this->quantity);

        // Update transaction status
        $this->status = 'cancelled';
        $this->save();
    }
}
