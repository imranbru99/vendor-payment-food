<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorPaymentFoodRecord extends Model
{
    protected $table = 'b0108_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'priority_band', 'tax_amount', 'external_ref'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
