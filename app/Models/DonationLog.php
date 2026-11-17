<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonationLog extends Model
{
    protected $fillable = [
        'donor_id',
        'donation_date',
        'amount',
        'status',
        'notes',
    ];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }
}
