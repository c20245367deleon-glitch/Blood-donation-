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
        'notes',
    ];

    protected $casts = [
        'drive_date' => 'date',
    ];
}
