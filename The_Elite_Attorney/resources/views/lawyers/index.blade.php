@extends('layouts.app')

@section('title', 'Find an Attorney')

@section('content')
<div style="padding:140px 0 60px;background:linear-gradient(135deg,#0d0d0d,#1a1200);border-bottom:1px solid var(--dark-border)">
    <div class="container" data-aos="fade-up">
        <h1 class="section-heading mb-0">Find an <span class="gold-text">Attorney</span></h1>
        <p class="text-muted mb-0">Browse our network of verified legal professionals</p>
    </div>
</div>
<section style="padding:4rem 0;background:var(--dark-bg)">
    <div class="container">
        <!-- Filter -->
        <div class="glass-card p-4 mb-5" data-aos="fade-up">
            <form method="GET" action="{{ route('lawyers.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-4">
                        <label class="form-label text-muted small">Search</label>
                        <input type="text" name="search" class="form-control shadow-none" placeholder="Name or specialization..." value="{{ request('search') }}">
                    </div>
                    <div class="col-lg-2">
                        <label class="form-label text-muted small">Practice Area</label>
                        <select name="service" class="form-select shadow-none">
                            <option value="">All Areas</option>
                            @foreach($services as $s)
                            <option value="{{ $s->id }}" {{ request('service') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2">
                        <label class="form-label text-muted small">City</label>
                        <select name="city" class="form-select shadow-none">
                            <option value="">All Cities</option>
                            @foreach($cities as $c)
                            <option value="{{ $c }}" {{ request('city') === $c ? 'selected' : '' }}>{{ $c }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2">
                        <label class="form-label text-muted small">Sort By</label>
                        <select name="sort" class="form-select shadow-none">
                            <option value="rating"     {{ request('sort', 'rating') === 'rating' ? 'selected' : '' }}>Top Rated</option>
                            <option value="experience" {{ request('sort') === 'experience' ? 'selected' : '' }}>Experience</option>
                            <option value="fee_low"    {{ request('sort') === 'fee_low' ? 'selected' : '' }}>Fee: Low–High</option>
                            <option value="fee_high"   {{ request('sort') === 'fee_high' ? 'selected' : '' }}>Fee: High–Low</option>
                        </select>
                    </div>
                    <div class="col-lg-2">
                        <button type="submit" class="btn-gold btn w-100 py-2"><i class="fas fa-search me-2 small"></i>Search</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <p class="text-muted mb-0">{{ $lawyers->count() }} professional{{ $lawyers->count() !== 1 ? 's' : '' }} found</p>
        </div>
        <div class="row g-4">
            @forelse($lawyers as $index => $lw)
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($index * 50) % 300 }}">
                <div class="glass-card lawyer-card h-100">
                    <div class="lawyer-photo-wrap">
                        <img src="{{ asset('uploads/photos/' . $lw->photo) }}"
                             onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($lw->name) }}&background=C9A84C&color=000&size=240'"
                             alt="{{ $lw->name }}">
                        <div class="overlay"></div>
                    </div>
                    <div class="card-body">
                        <h5 class="brand-name">{{ $lw->name }}</h5>
                        <div class="specialization-badge">{{ $lw->specialization ?: 'General' }}</div>
                        <div class="lawyer-meta d-flex flex-column gap-1 mb-3 mt-3">
                            <span class="small text-muted"><i class="fas fa-briefcase me-2 gold-text small"></i>{{ (int)$lw->experience }} Years Experience</span>
                            <span class="small text-muted"><i class="fas fa-map-marker-alt me-2 gold-text small"></i>{{ $lw->city ?: 'N/A' }}</span>
                            <span class="small text-muted"><i class="fas fa-tag me-2 gold-text small"></i>Rs. {{ number_format($lw->fee, 0) }} / Consultation</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="stars">
                                @for($i = 1; $i <= 5; $i++)
                                    {!! $i <= round($lw->rating) ? '<i class="fas fa-star gold-text small"></i>' : '<i class="far fa-star text-muted small"></i>' !!}
                                @endfor
                            </div>
                            <a href="{{ route('lawyers.show', $lw->id) }}" class="btn-gold btn btn-sm px-4 fw-600">View Profile</a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-search fa-3x mb-3 text-muted opacity-50"></i>
                <p class="text-muted mb-0">No lawyers matched your search criteria.</p>
                <a href="{{ route('lawyers.index') }}" class="btn-outline-gold btn mt-3 border-0">Clear All Filters</a>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
