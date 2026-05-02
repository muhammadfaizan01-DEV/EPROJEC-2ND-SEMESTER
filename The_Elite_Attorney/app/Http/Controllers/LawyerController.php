<?php

namespace App\Http\Controllers;

use App\Models\Lawyer;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LawyerController extends Controller
{
    public function index(Request $request)
    {
        $query = Lawyer::where('is_approved', 1)->where('is_active', 1);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('specialization', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        if ($request->filled('service')) {
            $query->whereHas('services', function($q) use ($request) {
                $q->where('services.id', $request->service);
            });
        }

        $sort = $request->input('sort', 'rating');
        if ($sort === 'experience') {
            $query->orderBy('experience', 'desc');
        } elseif ($sort === 'fee_low') {
            $query->orderBy('fee', 'asc');
        } elseif ($sort === 'fee_high') {
            $query->orderBy('fee', 'desc');
        } else {
            $query->orderBy('rating', 'desc');
        }

        $lawyers = $query->get();
        $services = \App\Models\Service::where('is_active', 1)->get();
        $cities = Lawyer::where('is_approved', 1)->whereNotNull('city')->distinct()->orderBy('city')->pluck('city');

        return view('lawyers.index', compact('lawyers', 'services', 'cities'));
    }

    public function show($id)
    {
        $lawyer = Lawyer::with(['services', 'reviews.customer'])
            ->where('is_approved', 1)
            ->where('is_active', 1)
            ->findOrFail($id);
            
        return view('lawyers.show', compact('lawyer'));
    }
    public function dashboard()
    {
        $lawyer = Auth::guard('lawyer')->user();
        $lawyerId = $lawyer->id;

        $stats = [
            'totalAppts'   => Appointment::where('lawyer_id', $lawyerId)->count(),
            'pendingAppts' => Appointment::where('lawyer_id', $lawyerId)->where('status', 'pending')->count(),
            'doneAppts'    => Appointment::where('lawyer_id', $lawyerId)->where('status', 'completed')->count(),
            'reviewCount'  => \App\Models\Review::where('lawyer_id', $lawyerId)->count(),
        ];

        $appointments = Appointment::with('customer')
            ->where('lawyer_id', $lawyerId)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('lawyer.dashboard', compact('lawyer', 'stats', 'appointments'));
    }

    public function updateAppointment(Request $request, $id)
    {
        $lawyerId = Auth::guard('lawyer')->id();
        $appt = Appointment::where('id', $id)->where('lawyer_id', $lawyerId)->firstOrFail();
        
        $status = $request->input('status');
        if (in_array($status, ['confirmed', 'cancelled', 'completed'])) {
            $appt->update(['status' => $status]);
        }

        return back()->with('success', 'Appointment updated successfully.');
    }

    public function appointments(Request $request)
    {
        $lawyerId = Auth::guard('lawyer')->id();
        $status = $request->input('status');

        $query = Appointment::with('customer')->where('lawyer_id', $lawyerId);

        if ($status && in_array($status, ['pending', 'confirmed', 'cancelled', 'completed'])) {
            $query->where('status', $status);
        }

        $appointments = $query->orderBy('appt_date', 'desc')->orderBy('appt_time', 'desc')->get();

        $counts = [
            'pending'   => Appointment::where('lawyer_id', $lawyerId)->where('status', 'pending')->count(),
            'confirmed' => Appointment::where('lawyer_id', $lawyerId)->where('status', 'confirmed')->count(),
            'completed' => Appointment::where('lawyer_id', $lawyerId)->where('status', 'completed')->count(),
            'cancelled' => Appointment::where('lawyer_id', $lawyerId)->where('status', 'cancelled')->count(),
        ];

        return view('lawyer.appointments', compact('appointments', 'counts', 'status'));
    }

    public function schedule()
    {
        $lawyerId = Auth::guard('lawyer')->id();
        $appointments = Appointment::with('customer')
            ->where('lawyer_id', $lawyerId)
            ->whereIn('status', ['confirmed', 'pending'])
            ->get();

        $events = [];
        foreach ($appointments as $appt) {
            $color = '#C9A84C'; // Default Gold (Pending)
            if ($appt->status === 'confirmed') {
                $color = '#28a745'; // Green
            }

            $events[] = [
                'id' => $appt->id,
                'title' => $appt->customer->name . ' (' . ucfirst($appt->status) . ')',
                'start' => $appt->appt_date . 'T' . $appt->appt_time,
                'color' => $color,
                'extendedProps' => [
                    'id' => $appt->id,
                    'status' => $appt->status,
                    'message' => $appt->message,
                ]
            ];
        }

        return view('lawyer.schedule', compact('events'));
    }

    public function updateAppointmentStatus(Request $request, $id)
    {
        $lawyerId = Auth::guard('lawyer')->id();
        $appt = Appointment::where('id', $id)->where('lawyer_id', $lawyerId)->firstOrFail();
        
        $status = $request->input('status');
        if (in_array($status, ['confirmed', 'cancelled', 'completed'])) {
            $appt->update(['status' => $status]);
            return response()->json(['success' => true, 'message' => 'Appointment ' . $status . ' successfully!']);
        }

        return response()->json(['success' => false, 'message' => 'Invalid status.'], 422);
    }

    public function editAvailability()
    {
        $lawyer = Auth::guard('lawyer')->user();
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        
        $availabilities = [];
        foreach ($days as $day) {
            $availabilities[$day] = $lawyer->availabilities()->where('day', $day)->first() ?? new \App\Models\LawyerAvailability();
        }

        return view('lawyer.availability', compact('availabilities', 'days'));
    }

    public function updateAvailability(Request $request)
    {
        $lawyer = Auth::guard('lawyer')->user();
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

        foreach ($days as $day) {
            $isAvailable = $request->has("available.$day");
            $startTime = $request->input("start.$day", '09:00');
            $endTime = $request->input("end.$day", '17:00');

            \App\Models\LawyerAvailability::updateOrCreate(
                ['lawyer_id' => $lawyer->id, 'day' => $day],
                ['is_available' => $isAvailable, 'start_time' => $startTime, 'end_time' => $endTime]
            );
        }

        return redirect()->back()->with('success', 'Working hours updated successfully!');
    }

    public function editProfile()
    {
        $lawyer = Auth::guard('lawyer')->user();
        $services = \App\Models\Service::where('is_active', 1)->get();
        $myServices = $lawyer->services->pluck('id')->toArray();

        return view('lawyer.profile', compact('lawyer', 'services', 'myServices'));
    }

    public function updateProfile(Request $request)
    {
        $lawyer = Auth::guard('lawyer')->user();
        
        $validated = $request->validate([
            'phone' => 'required|string|max:20',
            'city' => 'required|string|max:100',
            'specialization' => 'required|string|max:100',
            'experience' => 'required|integer|min:0',
            'fee' => 'required|numeric|min:0',
            'bar_number' => 'nullable|string|max:50',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'services' => 'required|array|min:1',
            'services.*' => 'exists:services,id',
            'new_password' => 'nullable|string|min:6|confirmed',
        ]);

        $data = [
            'phone' => $validated['phone'],
            'city' => $validated['city'],
            'specialization' => $validated['specialization'],
            'experience' => $validated['experience'],
            'fee' => $validated['fee'],
            'bar_number' => $validated['bar_number'],
            'bio' => $validated['bio'],
        ];

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $photoName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/photos'), $photoName);
            $data['photo'] = $photoName;
        }

        if ($request->filled('new_password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($validated['new_password']);
        }

        $lawyer->update($data);
        $lawyer->services()->sync($validated['services']);

        return redirect()->route('lawyer.profile.edit')->with('success', 'Profile updated successfully!');
    }
}
