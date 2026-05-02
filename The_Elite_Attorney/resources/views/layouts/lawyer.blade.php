<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | The Elite Attorney</title>
    <link href="{{ asset('assets/fonts/fonts.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/fontawesome/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="dashboard-body">

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-balance-scale gold-icon me-2"></i>
        <span class="gold-text">Elite</span> Attorney
    </div>
    <nav>
        <a href="{{ route('lawyer.dashboard') }}" class="{{ request()->routeIs('lawyer.dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt"></i>Dashboard
        </a>
        <a href="{{ route('lawyers.show', auth('lawyer')->id()) }}">
            <i class="fas fa-user"></i>My Profile
        </a>
        <a href="{{ route('lawyer.appointments') }}" class="{{ request()->routeIs('lawyer.appointments') ? 'active' : '' }}">
            <i class="fas fa-list"></i>Manage Appointments
        </a>
        <a href="{{ route('lawyer.schedule') }}" class="{{ request()->routeIs('lawyer.schedule') ? 'active' : '' }}">
            <i class="fas fa-calendar-alt"></i>Appointment Schedule
        </a>
        <a href="{{ route('lawyer.availability.edit') }}" class="{{ request()->routeIs('lawyer.availability.*') ? 'active' : '' }}">
            <i class="fas fa-clock"></i>Working Hours
        </a>
        <a href="{{ route('home') }}"><i class="fas fa-globe"></i>View Site</a>
        <form method="POST" action="{{ route('lawyer.logout') }}" style="margin:0">
            @csrf
            <button type="submit" style="background:none;border:none;padding:0;width:100%;text-align:left;cursor:pointer">
                <a href="#" onclick="this.closest('form').submit();return false;" style="color:#ff6b6b">
                    <i class="fas fa-sign-out-alt"></i>Logout
                </a>
            </button>
        </form>
    </nav>
</div>

<!-- Main Content -->
<div class="main-content">
    <!-- Top Bar -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h4 class="brand-name mb-1">
                Welcome back, <span class="gold-text">{{ auth('lawyer')->user()->name }}</span>
            </h4>
            @if(auth('lawyer')->user()->is_approved)
                <span class="badge-green px-2 py-1 small"><i class="fas fa-check-circle me-1"></i>Verified Professional</span>
            @else
                <span class="badge-gold px-2 py-1 small"><i class="fas fa-clock me-1"></i>Awaiting Verification</span>
            @endif
        </div>
        <div class="glass-card p-1 shadow-sm" style="border-radius:14px">
            <img src="{{ asset('uploads/photos/' . auth('lawyer')->user()->photo) }}"
                 onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(auth('lawyer')->user()->name) }}&background=C9A84C&color=000'"
                 style="width:50px;height:50px;border-radius:10px;border:1px solid var(--dark-border);object-fit:cover" alt="">
        </div>
    </div>


    @yield('content')
</div>

<script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false,
                background: '#1a1a1a',
                color: '#fff',
                iconColor: '#C9A84C'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: "{{ session('error') }}",
                background: '#1a1a1a',
                color: '#fff',
                iconColor: '#ff6b6b'
            });
        @endif

        @if(session('status'))
            Swal.fire({
                icon: 'info',
                title: 'Status',
                text: "{{ session('status') }}",
                timer: 3000,
                showConfirmButton: false,
                background: '#1a1a1a',
                color: '#fff'
            });
        @endif
    });
</script>
@stack('scripts')
</body>
</html>
