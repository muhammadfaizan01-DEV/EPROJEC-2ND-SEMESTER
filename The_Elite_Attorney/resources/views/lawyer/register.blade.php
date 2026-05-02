@extends('layouts.app')

@section('title', 'Join as Attorney')

@section('content')
<div style="padding:140px 0 60px;background:linear-gradient(135deg,#0d0d0d,#1a1200);border-bottom:1px solid var(--dark-border)">
    <div class="container text-center" data-aos="fade-up">
        <h1 class="section-heading mb-0">Join Our <span class="gold-text">Network</span></h1>
        <p class="text-muted mt-2">Apply to become an Elite Attorney and reach thousands of clients</p>
    </div>
</div>

<section style="padding: 4rem 0; background: var(--dark-bg); min-height: 50vh;">
    <div class="container">
        <div class="glass-card mx-auto" style="max-width: 800px; padding: 3rem;" data-aos="fade-up">
            
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('lawyer.register') }}" enctype="multipart/form-data" novalidate>
                @csrf
                <h5 class="brand-name gold-text mb-4 border-bottom pb-2" style="border-color: rgba(201,168,76,0.2) !important">Basic Information</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address *</label>
                        <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Password *</label>
                        <input type="password" name="password" class="form-control" required minlength="6">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone Number *</label>
                        <input type="text" name="phone" class="form-control" required value="{{ old('phone') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">City *</label>
                        <input type="text" name="city" class="form-control" placeholder="e.g. Karachi" required value="{{ old('city') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Profile Photo *</label>
                        <input type="file" name="photo" class="form-control" accept="image/*" required>
                    </div>
                </div>

                <h5 class="brand-name gold-text mb-4 mt-5 border-bottom pb-2" style="border-color: rgba(201,168,76,0.2) !important">Professional Details</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Primary Specialization *</label>
                        <input type="text" name="specialization" class="form-control" placeholder="e.g. Criminal Defense" required value="{{ old('specialization') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Bar Council Number</label>
                        <input type="text" name="bar_number" class="form-control" value="{{ old('bar_number') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Years of Experience *</label>
                        <input type="number" name="experience" class="form-control" min="0" required value="{{ old('experience') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Consultation Fee (Rs.) *</label>
                        <input type="number" name="fee" class="form-control" min="0" required value="{{ old('fee') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Professional Bio / About</label>
                        <textarea name="bio" class="form-control" rows="4">{{ old('bio') }}</textarea>
                    </div>
                </div>

                <h5 class="brand-name gold-text mb-4 mt-5 border-bottom pb-2" style="border-color: rgba(201,168,76,0.2) !important">Practice Areas *</h5>
                <p class="text-muted small mb-3">Select the services you provide (at least one).</p>
                <div class="row g-2 mb-4">
                    @foreach($services as $svc)
                    <div class="col-md-4">
                        <div class="form-check custom-checkbox">
                            <input class="form-check-input" type="checkbox" name="services[]" value="{{ $svc->id }}" id="svc_{{ $svc->id }}"
                                {{ is_array(old('services')) && in_array($svc->id, old('services')) ? 'checked' : '' }}>
                            <label class="form-check-label text-muted" for="svc_{{ $svc->id }}">
                                {{ $svc->name }}
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-5 text-center">
                    <button type="submit" class="btn-gold btn btn-lg px-5 w-100 fw-700">Submit Application</button>
                    <p class="text-muted small mt-3">Already part of our network? <a href="{{ route('lawyer.login') }}" class="gold-text">Login here</a></p>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
