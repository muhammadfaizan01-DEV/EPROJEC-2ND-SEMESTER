<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Lawyer extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'specialization',
        'experience',
        'bio',
        'photo',
        'fee',
        'bar_number',
        'city',
        'is_approved',
        'is_active',
        'rating',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'is_active' => 'boolean',
        'fee' => 'decimal:2',
        'rating' => 'decimal:2',
    ];

    public function services()
    {
        return $this->belongsToMany(Service::class, 'lawyer_services');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function availabilities()
    {
        return $this->hasMany(LawyerAvailability::class);
    }
}
