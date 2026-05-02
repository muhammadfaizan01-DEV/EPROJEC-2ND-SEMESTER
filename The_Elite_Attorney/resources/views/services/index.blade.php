@extends('layouts.app')

@section('title', 'Our Services')

@section('content')
<!-- Page Header -->
<div style="padding: 140px 0 80px; background: linear-gradient(135deg, #0d0d0d, #1a1200); border-bottom: 1px solid var(--dark-border);">
    <div class="container text-center" data-aos="fade-up">
        <h1 class="section-heading mb-0">Legal <span class="gold-text">Services</span></h1>
        <div class="gold-divider mx-auto my-4"></div>
        <p class="text-muted mx-auto" style="max-width:600px; font-size:1.1rem">
            Our network of verified attorneys covers every major area of law. We provide expert counsel tailored to your specific legal needs.
        </p>
    </div>
</div>

<section style="padding: 5rem 0; background: var(--dark-bg); min-height: 50vh;">
    <div class="container">
        <div class="row g-4">
            @forelse($services as $index => $svc)
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($index * 100) % 400 }}">
                <div class="glass-card p-4 h-100 transition shadow-hover d-flex flex-column">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div style="width:60px;height:60px;background:rgba(201,168,76,0.1);border:1px solid var(--dark-border);border-radius:15px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:var(--gold);flex-shrink:0">
                            <i class="fas {{ $svc->icon }}"></i>
                        </div>
                        <div>
                            <h5 class="brand-name mb-1">{{ $svc->name }}</h5>
                            <span class="badge-gold px-2 py-0 small" style="font-size:0.65rem">
                                {{ $svc->lawyers_count }} Professional{{ $svc->lawyers_count != 1 ? 's' : '' }}
                            </span>
                        </div>
                    </div>

                    <p class="text-muted small mb-4" style="line-height:1.8; min-height:60px">
                        {{ $svc->description }}
                    </p>

                    <a href="{{ route('lawyers.index', ['service' => $svc->id]) }}" class="btn-gold btn btn-sm px-4 py-2 fw-600 w-100 mt-auto">
                        <i class="fas fa-search-plus me-2 small"></i>Find Experts
                    </a>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-layer-group fa-3x text-muted mb-3 opacity-50"></i>
                <p class="text-muted">No practice areas listed at the moment.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section mt-5">
    <div class="container text-center" data-aos="zoom-in">
        <h3 class="brand-name mb-3">
            Not sure which <span class="gold-text">practice area</span> you need?
        </h3>
        <p class="text-muted mb-5 mx-auto" style="max-width:500px">Contact our support team directly and we'll help connect you with the right legal professional.</p>
        <a href="{{ route('contact.index') }}" class="btn-outline-gold btn px-5 py-3 fw-600 border-0">
            <i class="fas fa-paper-plane me-2"></i>Get Personalized Help
        </a>
    </div>
</section>
@endsection
