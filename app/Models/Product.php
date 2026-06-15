<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Allow mass assignment on these fields
    protected $fillable = [
        'name',
        'price',
        'description',
        'category',
        'image'
    ];

    // Optional: cast price as integer
    protected $casts = [
        'price' => 'integer'
    ];
}
