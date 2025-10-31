<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    use HasFactory;

    protected $fillable = [
        'status', 'customer_name', 'customer_email', 'customer_phone', 'company', 'notes', 'total_estimate'
    ];

    public function items()
    {
        return $this->hasMany(QuoteItem::class);
    }
}
