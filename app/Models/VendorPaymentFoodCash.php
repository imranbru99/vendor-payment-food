<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorPaymentFoodCash extends Model
{
    protected $table = 'b0108_cash';

    protected $fillable = ['money_title', 'due_on', 'paid_amount', 'currency_code', 'late_fee', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'paid_amount' => 'decimal:2', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
