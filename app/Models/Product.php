<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
    ];

    /**
     * Get all credit transactions for this product.
     */
    public function creditTransactions(): HasMany
    {
        return $this->hasMany(CreditTransaction::class);
    }

    /**
     * Decrease the product stock by the specified quantity.
     *
     * @param int $quantity
     * @return void
     */
    public function decreaseStock(int $quantity): void
    {
        $this->stock -= $quantity;
        $this->save();
    }

    /**
     * Increase the product stock by the specified quantity.
     *
     * @param int $quantity
     * @return void
     */
    public function increaseStock(int $quantity): void
    {
        $this->stock += $quantity;
        $this->save();
    }
}
