<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'status', 'total', 'currency', 'customer_name', 'customer_email', 'customer_phone', 'shipping_address', 'payment_status'
    ];

    protected $casts = [
        'shipping_address' => 'array',
        'total' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
