<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiceStock extends Model
{
    protected $table = 'rice_stock';

    protected $fillable = [
        'rice_name',
        'quantity',
        'price',
        'supplier',
    ];
}
