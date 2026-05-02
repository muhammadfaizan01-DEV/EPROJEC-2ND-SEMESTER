@extends('layouts.app')

@section('title', 'Login')

@section('content')
<section class="auth-section" style="padding-top:140px; min-height:80vh; display:flex; align-items:center; justify-content:center;">
    <div class="container">
        <div class="auth-card glass-card mx-auto" style="max-width:450px; padding:2.5rem;" data-aos="zoom-in">
            <div class="text-center mb-4">
                <i class="fas fa-balance-scale gold-icon" style="font-size:2.5rem"></i>
                <h3 class="mt-2" style="font-family:'Playfair Display',serif">Welcome Back</h3>
                <p style="color:var(--text-muted);font-size:0.9rem">Sign in to your account</p>
            </div>
            
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="you@example.com" required value="{{ old('email') }}">
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn-gold btn w-100 mb-3"><i class="fas fa-sign-in-alt me-2"></i>Login</button>
                <div class="text-center" style="font-size:0.88rem;color:var(--text-muted)">
                    Don't have an account? <a href="{{ route('register') }}" class="gold-text ms-1">Register</a>
                </div>
                <div class="text-center mt-2" style="font-size:0.88rem;color:var(--text-muted)">
                    Are you a lawyer? <a href="{{ route('lawyer.login') }}" class="gold-text ms-1">Lawyer Login</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
