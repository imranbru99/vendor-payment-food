<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorPaymentFoodCrew extends Model
{
    protected $table = 'b0108_crew';

    protected $fillable = ['crew_name', 'phone_no', 'hired_on', 'hours_week', 'active_crew', 'skill_name'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
