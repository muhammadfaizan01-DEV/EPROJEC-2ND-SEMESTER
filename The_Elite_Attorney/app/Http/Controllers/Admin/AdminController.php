<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lawyer;
use App\Models\User;
use App\Models\Appointment;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function dashboard()
    {
        $stats = [
            'totalLawyers'   => Lawyer::count(),
            'pendingLawyers' => Lawyer::where('is_approved', 0)->count(),
            'totalCustomers' => User::where('role', 'customer')->count(),
            'totalAppts'     => Appointment::count(),
            'unreadMsgs'     => ContactMessage::where('is_read', 0)->count(),
        ];

        $pendingList = Lawyer::where('is_approved', 0)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentAppts = Appointment::with(['customer', 'lawyer'])
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingList', 'recentAppts'));
    }

    // Manage Lawyers
    public function lawyers(Request $request)
    {
        $query = Lawyer::query();

        if ($request->filled('filter')) {
            if ($request->filter === 'pending') {
                $query->where('is_approved', 0);
            } elseif ($request->filter === 'approved') {
                $query->where('is_approved', 1);
            }
        }

        $lawyers = $query->orderBy('created_at', 'desc')->get();
        return view('admin.lawyers', compact('lawyers'));
    }

    public function approveLawyer($id)
    {
        Lawyer::where('id', $id)->update(['is_approved' => 1, 'is_active' => 1]);
        return back()->with('success', 'Lawyer approved successfully.');
    }

    public function rejectLawyer($id)
    {
        Lawyer::where('id', $id)->update(['is_approved' => 0, 'is_active' => 0]);
        return back()->with('success', 'Lawyer rejected.');
    }

    public function deleteLawyer($id)
    {
        Lawyer::findOrFail($id)->delete();
        return back()->with('success', 'Lawyer deleted.');
    }

    // Manage Customers
    public function customers()
    {
        $customers = User::where('role', 'customer')->orderBy('created_at', 'desc')->get();
        return view('admin.customers', compact('customers'));
    }

    // Manage Appointments
    public function appointments()
    {
        $appointments = Appointment::with(['customer', 'lawyer'])
            ->orderBy('appt_date', 'desc')
            ->get();
        return view('admin.appointments', compact('appointments'));
    }

    public function updateAppointment(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->update(['status' => $request->status]);
        return back()->with('success', 'Appointment status updated.');
    }

    // Manage Messages
    public function messages()
    {
        $messages = ContactMessage::orderBy('created_at', 'desc')->get();
        ContactMessage::where('is_read', 0)->update(['is_read' => 1]);
        return view('admin.messages', compact('messages'));
    }

    // Manage Services
    public function services(Request $request)
    {
        $services = \App\Models\Service::orderBy('created_at', 'desc')->get();
        $editSvc = null;
        if ($request->filled('edit')) {
            $editSvc = \App\Models\Service::find($request->edit);
        }
        return view('admin.services', compact('services', 'editSvc'));
    }

    public function storeService(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'icon' => 'required|string|max:50',
        ]);

        if ($request->filled('service_id')) {
            $svc = \App\Models\Service::findOrFail($request->service_id);
            $svc->update($validated);
            $msg = 'Service updated successfully!';
        } else {
            \App\Models\Service::create($validated);
            $msg = 'New service added!';
        }

        return redirect()->route('admin.services.index')->with('success', $msg);
    }

    public function toggleService($id)
    {
        $svc = \App\Models\Service::findOrFail($id);
        $svc->update(['is_active' => !$svc->is_active]);
        return back()->with('success', 'Service status updated.');
    }

    public function deleteService($id)
    {
        \App\Models\Service::findOrFail($id)->delete();
        return back()->with('success', 'Service deleted.');
    }
}
