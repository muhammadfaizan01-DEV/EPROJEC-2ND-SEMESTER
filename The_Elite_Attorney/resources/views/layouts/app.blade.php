<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Premier Legal Services') | The Elite Attorney</title>

    <link href="{{ asset('assets/fonts/fonts.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/fontawesome/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/aos/css/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <i class="fas fa-balance-scale gold-icon"></i>
            <span class="brand-name">The Elite <span class="gold-text">Attorney</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-center gap-1">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('lawyers.*') ? 'active' : '' }}" href="{{ route('lawyers.index') }}">Find Lawyers</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">Services</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact.*') ? 'active' : '' }}" href="{{ route('contact.index') }}">Contact</a></li>

                @auth('web')
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link gold-text {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-cog me-1"></i>Admin Panel</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('customer.appointments') ? 'active' : '' }}" href="{{ route('customer.appointments') }}">
                            <i class="fas fa-calendar-check me-1"></i>My Appointments</a></li>
                    @endif
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" id="logout-form" class="m-0 p-0">
                            @csrf
                            <a class="nav-link btn-logout" href="#" onclick="document.getElementById('logout-form').submit(); return false;">Logout</a>
                        </form>
                    </li>
                @elseauth('lawyer')
                    <li class="nav-item"><a class="nav-link gold-text {{ request()->routeIs('lawyer.dashboard') ? 'active' : '' }}" href="{{ route('lawyer.dashboard') }}">
                        <i class="fas fa-tachometer-alt me-1"></i>Dashboard</a></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('lawyer.logout') }}" id="lawyer-logout-form" class="m-0 p-0">
                            @csrf
                            <a class="nav-link btn-logout" href="#" onclick="document.getElementById('lawyer-logout-form').submit(); return false;">Logout</a>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link btn-gold-outline" href="{{ route('lawyer.register') }}">Join as Lawyer</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>


@yield('content')

<footer class="site-footer mt-5">
    <div class="container">
        <div class="row g-4 py-5">
            <div class="col-lg-4" data-aos="fade-up">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="fas fa-balance-scale gold-icon fs-4"></i>
                    <span class="brand-name fs-5">The Elite <span class="gold-text">Attorney</span></span>
                </div>
                <p class="footer-text">Connecting you with top-tier legal professionals. Justice, expertise, and trust — all in one place.</p>
                <div class="social-links mt-3 d-flex gap-3">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-4" data-aos="fade-up" data-aos-delay="100">
                <h6 class="footer-heading">Quick Links</h6>
                <ul class="footer-list">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('lawyers.index') }}">Find Lawyers</a></li>
                    <li><a href="{{ route('services.index') }}">Services</a></li>
                    <li><a href="{{ route('contact.index') }}">Contact</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-4" data-aos="fade-up" data-aos-delay="200">
                <h6 class="footer-heading">For Lawyers</h6>
                <ul class="footer-list">
                    <li><a href="{{ route('lawyer.register') }}">Register</a></li>
                    <li><a href="{{ route('lawyer.login') }}">Login</a></li>
                    <li><a href="{{ route('lawyer.dashboard') }}">Dashboard</a></li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-4" data-aos="fade-up" data-aos-delay="300">
                <h6 class="footer-heading">Contact Us</h6>
                <ul class="footer-list">
                    <li><i class="fas fa-map-marker-alt gold-text me-2"></i>123 Justice Avenue, Karachi</li>
                    <li><i class="fas fa-phone gold-text me-2"></i>+92 300 1234567</li>
                    <li><i class="fas fa-envelope gold-text me-2"></i>info@eliteattorney.com</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom py-3 d-flex flex-wrap justify-content-between align-items-center">
            <p class="mb-0 footer-text">&copy; {{ date('Y') }} The Elite Attorney. All rights reserved.</p>
            <p class="mb-0 footer-text">Built with <i class="fas fa-heart gold-text"></i> using Laravel</p>
        </div>
    </div>
</footer>

<script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/aos/js/aos.js') }}"></script>
<script>AOS.init({ duration: 800, once: true });</script>
<script src="{{ asset('js/main.js') }}"></script>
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
