@extends('layouts.app')

@section('title', 'Register')

@section('content')
<section class="auth-section" style="padding-top:140px; min-height:80vh; display:flex; align-items:center; justify-content:center;">
    <div class="container">
        <div class="auth-card glass-card mx-auto" style="max-width:500px; padding:2.5rem;" data-aos="zoom-in">
            <div class="text-center mb-4">
                <i class="fas fa-balance-scale gold-icon" style="font-size:2.5rem"></i>
                <h3 class="mt-2" style="font-family:'Playfair Display',serif">Create an Account</h3>
                <p style="color:var(--text-muted);font-size:0.9rem">Join as a client to book appointments</p>
            </div>
            
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="John Doe" required value="{{ old('name') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="you@example.com" required value="{{ old('email') }}">
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required minlength="6">
                </div>
                <button type="submit" class="btn-gold btn w-100 mb-3"><i class="fas fa-user-plus me-2"></i>Register</button>
                <div class="text-center" style="font-size:0.88rem;color:var(--text-muted)">
                    Already have an account? <a href="{{ route('login') }}" class="gold-text ms-1">Login</a>
                </div>
                <div class="text-center mt-2" style="font-size:0.88rem;color:var(--text-muted)">
                    Are you a lawyer? <a href="{{ route('lawyer.register') }}" class="gold-text ms-1">Join as Lawyer</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
