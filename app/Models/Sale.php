<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['customer_name', 'quantity', 'unit_price', 'total', 'delivery_date', 'delivery_time', 'delivery_place'];

    protected function casts(): array
    {
        return ['delivery_date' => 'date', 'unit_price' => 'decimal:2', 'total' => 'decimal:2'];
    }

    public function getFriendlyTimeAttribute(): string
    {
        [$hour, $minute] = array_map('intval', explode(':', $this->delivery_time));
        $period = $hour < 12 ? 'de la mañana' : ($hour < 18 ? 'de la tarde' : 'de la noche');

        return sprintf('%d:%02d %s', $hour % 12 ?: 12, $minute, $period);
    }
}
