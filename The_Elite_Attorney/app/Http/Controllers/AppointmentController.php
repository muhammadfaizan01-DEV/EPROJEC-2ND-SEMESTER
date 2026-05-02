<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'lawyer_id' => 'required|exists:lawyers,id',
            'appt_date' => 'required|date|after:today',
            'appt_time' => 'required|string',
            'message' => 'nullable|string'
        ]);

        $validated['customer_id'] = Auth::id();
        $validated['status'] = 'pending';

        Appointment::create($validated);

        return redirect()->back()->with('success', 'Appointment request sent! We\'ll notify you once confirmed.');
    }
}
