<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $connection = 'admin';
    protected $table = 'settings';

    protected $fillable = [
        'key', 'value', 'type', 'group'
    ];

    protected $casts = [
        'value' => 'array',
    ];
}

