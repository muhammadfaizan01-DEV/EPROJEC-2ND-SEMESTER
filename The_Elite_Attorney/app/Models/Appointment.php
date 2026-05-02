<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'customer_id',
        'lawyer_id',
        'appt_date',
        'appt_time',
        'message',
        'status',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function lawyer()
    {
        return $this->belongsTo(Lawyer::class);
    }
}
