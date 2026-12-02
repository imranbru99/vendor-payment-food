<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorPaymentFoodDiary extends Model
{
    protected $table = 'b0108_diary';

    protected $fillable = ['entry_title', 'location_name', 'severity', 'witness_name', 'attachment_ref', 'next_step'];

    protected $casts = [];
}
