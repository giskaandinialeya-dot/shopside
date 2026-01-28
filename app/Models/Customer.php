<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'name',
        'address',
        'phone',
        'id_card_number',
        'notes',
    ];

    /**
     * Get all credit transactions for this customer.
     */
    public function creditTransactions(): HasMany
    {
        return $this->hasMany(CreditTransaction::class);
    }

    /**
     * Get the total debt amount for this customer.
     * Calculates sum of remaining_amount from all active transactions.
     */
    public function getTotalDebtAttribute(): float
    {
        return $this->creditTransactions()
            ->where('status', 'active')
            ->sum('remaining_amount');
    }

    /**
     * Get all active credit transactions for this customer.
     */
    public function getActiveTransactionsAttribute()
    {
        return $this->creditTransactions()
            ->where('status', 'active')
            ->get();
    }
}
