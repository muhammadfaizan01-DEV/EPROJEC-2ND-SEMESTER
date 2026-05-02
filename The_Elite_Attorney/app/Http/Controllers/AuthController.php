<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Customer/Admin Login
    public function loginForm() { return view('auth.login'); }
    
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('web')->attempt($credentials)) {
            $request->session()->regenerate();
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('home');
        }

        return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email');
    }

    public function registerForm() { return view('auth.register'); }
    
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $user = \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'role' => 'customer'
        ]);

        Auth::guard('web')->login($user);

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // Lawyer Login
    public function lawyerLoginForm() { return view('lawyer.login'); }
    
    public function lawyerLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('lawyer')->attempt($credentials)) {
            $lawyer = Auth::guard('lawyer')->user();
            if (!$lawyer->is_approved) {
                Auth::guard('lawyer')->logout();
                return back()->withErrors(['email' => 'Your account is pending admin approval.'])->onlyInput('email');
            }
            if (!$lawyer->is_active) {
                Auth::guard('lawyer')->logout();
                return back()->withErrors(['email' => 'Your account is deactivated.'])->onlyInput('email');
            }

            $request->session()->regenerate();
            return redirect()->route('lawyer.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email');
    }

    public function lawyerRegisterForm()
    {
        $services = \App\Models\Service::where('is_active', 1)->get();
        return view('lawyer.register', compact('services'));
    }
    
    public function lawyerRegister(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:lawyers,email',
            'password' => 'required|string|min:6',
            'phone' => 'required|string|max:20',
            'specialization' => 'required|string|max:100',
            'experience' => 'required|integer|min:0',
            'fee' => 'required|numeric|min:0',
            'city' => 'required|string|max:100',
            'bar_number' => 'nullable|string|max:50',
            'bio' => 'nullable|string',
            'photo' => 'required|image|max:2048',
            'services' => 'required|array|min:1',
            'services.*' => 'exists:services,id'
        ]);

        // Handle Photo Upload
        $photoName = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $photoName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/photos'), $photoName);
        }

        $lawyer = \App\Models\Lawyer::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'phone' => $validated['phone'],
            'specialization' => $validated['specialization'],
            'experience' => $validated['experience'],
            'fee' => $validated['fee'],
            'city' => $validated['city'],
            'bar_number' => $validated['bar_number'],
            'bio' => $validated['bio'],
            'photo' => $photoName,
            'is_approved' => 0,
            'is_active' => 1,
            'rating' => 0,
        ]);

        $lawyer->services()->attach($validated['services']);

        return redirect()->route('lawyer.login')->with('success', 'Registration successful! Please wait for admin approval before logging in.');
    }

    public function lawyerLogout(Request $request)
    {
        Auth::guard('lawyer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('lawyer.login');
    }

    // Admin & Customer Dashboards (mapped here just for routing placeholders)
    public function adminDashboard() { return view('admin.dashboard'); }
    
    public function myAppointments()
    {
        $appointments = \App\Models\Appointment::with('lawyer')
            ->where('customer_id', Auth::id())
            ->orderBy('appt_date', 'desc')
            ->orderBy('appt_time', 'desc')
            ->get();
            
        return view('customer.appointments', compact('appointments'));
    }
}
