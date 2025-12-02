<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promocode extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'discount_percent',
        'discount_amount',
        'max_uses',
        'used_count',
        'valid_from',
        'valid_to',
        'is_active'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class, 'promo_code', 'code');
    }

    public function isValid()
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->max_uses && $this->used_count >= $this->max_uses) {
            return false;
        }

        $now = now();
        if ($this->valid_from && $now->lt($this->valid_from)) {
            return false;
        }

        if ($this->valid_to && $now->gt($this->valid_to)) {
            return false;
        }

        return true;
    }

    public function calculateDiscount($total)
    {
        if (!$this->isValid()) {
            return 0;
        }

        $discount = 0;
        
        if ($this->discount_percent > 0) {
            $discount = $total * ($this->discount_percent / 100);
        }
        
        if ($this->discount_amount > 0) {
            $discount = max($discount, $this->discount_amount);
        }

        return min($discount, $total); // Не больше суммы заказа
    }
}