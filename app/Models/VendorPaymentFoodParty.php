<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorPaymentFoodParty extends Model
{
    protected $table = 'b0108_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'guest_note', 'credit_ok', 'reference_code'];

    protected $casts = ['credit_ok' => 'boolean'];
}
