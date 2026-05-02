<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') | The Elite Attorney</title>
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
        <i class="fas fa-cog gold-icon me-2"></i>
        <span class="gold-text">Admin</span> Panel
    </div>
    <nav>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt"></i>Dashboard
        </a>
        <a href="{{ route('admin.lawyers.index') }}" class="{{ request()->routeIs('admin.lawyers.*') ? 'active' : '' }}">
            <i class="fas fa-gavel"></i>Manage Lawyers
        </a>
        <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
            <i class="fas fa-users"></i>Customers
        </a>
        <a href="{{ route('admin.appointments.index') }}" class="{{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}">
            <i class="fas fa-calendar-check"></i>Appointments
        </a>
        <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
            <i class="fas fa-envelope"></i>Messages
            @php $unread = \App\Models\ContactMessage::where('is_read', 0)->count(); @endphp
            @if($unread > 0)
                <span class="badge-red ms-1">{{ $unread }}</span>
            @endif
        </a>
        <a href="{{ route('home') }}"><i class="fas fa-globe"></i>View Site</a>
        <form method="POST" action="{{ route('logout') }}" style="margin:0">
            @csrf
            <button type="submit" style="background:none;border:none;padding:0;width:100%;text-align:left;cursor:pointer">
                <a href="#" onclick="this.closest('form').submit();return false;" style="color:#ff6b6b">
                    <i class="fas fa-sign-out-alt"></i>Logout
                </a>
            </button>
        </form>
    </nav>
</div>

<!-- Main -->
<div class="main-content">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="brand-name mb-1">@yield('page-title', 'Admin') <span class="gold-text">@yield('page-title-gold', 'Panel')</span></h4>
            <p class="text-muted small mb-0">{{ now()->format('l, d F Y') }}</p>
        </div>
        <div class="glass-card px-3 py-2 d-flex align-items-center gap-2">
            <i class="fas fa-user-shield gold-text"></i>
            <span class="small fw-500">{{ auth()->user()->name }}</span>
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
    });
</script>
@stack('scripts')
</body>
</html>
