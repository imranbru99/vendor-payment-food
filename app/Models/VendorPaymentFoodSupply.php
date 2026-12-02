<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorPaymentFoodSupply extends Model
{
    protected $table = 'b0108_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'next_delivery', 'preferred', 'min_order', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'preferred' => 'boolean'];
}
