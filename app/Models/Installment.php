<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Carbon\Carbon;

class Installment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'credit_transaction_id',
        'installment_number',
        'amount',
        'due_date',
        'status',
        'paid_date',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'paid_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    /**
     * Get the credit transaction that owns this installment.
     */
    public function creditTransaction(): BelongsTo
    {
        return $this->belongsTo(CreditTransaction::class);
    }

    /**
     * Get the payment for this installment.
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Check if this installment is overdue.
     *
     * @return bool
     */
    public function isOverdue(): bool
    {
        return $this->status !== 'paid' 
            && Carbon::parse($this->due_date)->isPast();
    }

    /**
     * Get the number of days this installment is overdue.
     *
     * @return int
     */
    public function getDaysOverdue(): int
    {
        if (!$this->isOverdue()) {
            return 0;
        }

        return Carbon::parse($this->due_date)->diffInDays(Carbon::now());
    }

    /**
     * Mark this installment as paid.
     *
     * @param Carbon $paidDate
     * @return void
     */
    public function markAsPaid(Carbon $paidDate): void
    {
        $this->status = 'paid';
        $this->paid_date = $paidDate;
        $this->save();
    }
}
