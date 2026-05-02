<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LawyerAvailability extends Model
{
    protected $fillable = [
        'lawyer_id',
        'day',
        'start_time',
        'end_time',
        'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
    ];

    public function lawyer()
    {
        return $this->belongsTo(Lawyer::class);
    }
}
