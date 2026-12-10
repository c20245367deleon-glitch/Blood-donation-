<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'campaign_name',
        'campaign_location',
        'drive_date',
        'status',
        'blood_units_needed',
        'notes',
    ];

    protected $casts = [
        'drive_date' => 'date',
        'blood_units_needed' => 'integer',
    ];
}
