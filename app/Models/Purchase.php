<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = ['product_name', 'quantity', 'unit_price', 'total', 'purchase_date'];

    protected function casts(): array
    {
        return ['purchase_date' => 'date', 'unit_price' => 'decimal:2', 'total' => 'decimal:2'];
    }
}
