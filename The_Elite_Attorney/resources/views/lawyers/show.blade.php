@extends('layouts.app')

@section('title', $lawyer->name)

@section('content')
<!-- Profile Hero -->
<section class="profile-hero" style="padding-top:140px;">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-md-auto text-center text-md-start" data-aos="fade-right">
                <img src="{{ asset('uploads/photos/' . $lawyer->photo) }}"
                     onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($lawyer->name) }}&background=C9A84C&color=000&size=280'"
                     alt="{{ $lawyer->name }}"
                     class="profile-photo" style="border-radius:20px; width:220px; border:4px solid var(--gold);">
            </div>
            <div class="col-md" data-aos="fade-left">
                <h1 class="section-heading mb-1">{{ $lawyer->name }}</h1>
                <div class="specialization-badge mb-2">{{ $lawyer->specialization ?: 'Attorney at Law' }}</div>
                <div class="lawyer-meta d-flex flex-wrap gap-3 mb-3">
                    <span><i class="fas fa-briefcase me-1 gold-text"></i>{{ (int)$lawyer->experience }} Years Exp.</span>
                    <span><i class="fas fa-map-marker-alt me-1 gold-text"></i>{{ $lawyer->city ?: 'N/A' }}</span>
                    <span><i class="fas fa-tag me-1 gold-text"></i>Rs. {{ number_format($lawyer->fee, 0) }}</span>
                    @if($lawyer->bar_number)
                    <span><i class="fas fa-id-badge me-1 gold-text"></i>Bar #{{ $lawyer->bar_number }}</span>
                    @endif
                </div>
                <div class="stars mb-3">
                    @for ($i=1; $i<=5; $i++)
                        {!! $i<=round($lawyer->rating) ? '<i class="fas fa-star gold-text"></i>' : '<i class="far fa-star text-muted"></i>' !!}
                    @endfor
                    <span class="text-muted ms-2">{{ number_format($lawyer->rating,1) }} / 5</span>
                </div>
                <a href="#book" class="btn-gold btn me-2 btn-lg fw-600"><i class="fas fa-calendar-plus me-2"></i>Book Appointment</a>
                <a href="tel:{{ $lawyer->phone }}" class="btn-outline-gold btn btn-lg fw-600 border-0"><i class="fas fa-phone me-2"></i>Call</a>
            </div>
        </div>
    </div>
</section>

<section style="padding: 4rem 0; background: var(--dark-bg);">
    <div class="container">
        <div class="row g-5">

            <!-- Left Column -->
            <div class="col-lg-8">
                <!-- Bio -->
                @if($lawyer->bio)
                <div class="glass-card p-4 mb-4" data-aos="fade-up">
                    <h4 class="brand-name mb-4">Professional <span class="gold-text">Biography</span></h4>
                    <p class="text-muted" style="line-height:2; font-size:1.05rem">{!! nl2br(e($lawyer->bio)) !!}</p>
                </div>
                @endif

                <!-- Services -->
                @if($lawyer->services->count() > 0)
                <div class="glass-card p-4 mb-4" data-aos="fade-up">
                    <h4 class="brand-name mb-4">Practice <span class="gold-text">Areas</span></h4>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($lawyer->services as $svc)
                        <span class="specialization-badge px-3 py-2">
                            <i class="fas {{ $svc->icon }} me-2 gold-text"></i>
                            {{ $svc->name }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Reviews -->
                <div class="glass-card p-4 mb-4" data-aos="fade-up">
                    <h4 class="brand-name mb-4">Client <span class="gold-text">Feedback</span></h4>
                    @if($lawyer->reviews->count() === 0)
                        <div class="text-center py-4">
                            <i class="far fa-comment-dots fa-2x text-muted mb-2 opacity-50"></i>
                            <p class="text-muted">No reviews yet. Be the first to share your experience!</p>
                        </div>
                    @else
                        @foreach($lawyer->reviews as $rev)
                        <div class="mb-4 pb-4" style="border-bottom:1px solid rgba(255,255,255,0.05)">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="fw-600">{{ $rev->customer->name ?? 'Anonymous' }}</div>
                                <small class="text-muted">{{ $rev->created_at->format('d M, Y') }}</small>
                            </div>
                            <div class="stars mb-2">
                                @for ($i=1; $i<=5; $i++)
                                    {!! $i<=$rev->rating ? '<i class="fas fa-star gold-text small"></i>' : '<i class="far fa-star text-muted small"></i>' !!}
                                @endfor
                            </div>
                            <p class="text-muted small" style="line-height:1.7">{{ $rev->comment }}</p>
                        </div>
                        @endforeach
                    @endif

                    <!-- Submit Review -->
                    @auth('web')
                        @if(!auth()->user()->isAdmin())
                        <div class="mt-5 p-4 rounded-4" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(201,168,76,0.1)">
                            <h6 class="brand-name mb-4 gold-text">Leave a Review</h6>
                            <form method="POST" action="{{ route('reviews.store') }}">
                                @csrf
                                <input type="hidden" name="lawyer_id" value="{{ $lawyer->id }}">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label text-muted small">Rating</label>
                                        <select name="rating" class="form-select shadow-none" required style="background: var(--dark-bg); border-color: rgba(255,255,255,0.1); color: white;">
                                            <option value="">Select Star</option>
                                            @for ($i=5; $i>=1; $i--)
                                            <option value="{{$i}}">{{$i}} Star{{$i>1?'s':''}}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label text-muted small">Your Review</label>
                                        <textarea name="comment" class="form-control shadow-none" rows="3" required placeholder="Share your experience..." style="background: var(--dark-bg); border-color: rgba(255,255,255,0.1); color: white;"></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn-gold btn px-4">Post Review</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        @endif
                    @else
                        <p class="text-muted small mt-4">
                            <i class="fas fa-info-circle me-1 gold-text"></i>
                            Please <a href="{{ route('login') }}" class="gold-text text-decoration-none fw-600">Login</a> as a customer to leave a review.
                        </p>
                    @endauth
                </div>
            </div>

            <!-- Right Column — Booking -->
            <div class="col-lg-4">
                <div class="glass-card p-4 sticky-top" style="top: 100px; border-top: 3px solid var(--gold)" data-aos="fade-left" id="book">
                    <h5 class="brand-name mb-4">Request <span class="gold-text">Consultation</span></h5>

                    @auth('web')
                        @if(!auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('appointments.store') }}">
                            @csrf
                            <input type="hidden" name="lawyer_id" value="{{ $lawyer->id }}">
                            <div class="mb-3">
                                <label class="form-label text-muted small">Preferred Date *</label>
                                <input type="date" name="appt_date" class="form-control shadow-none" required
                                       min="{{ \Carbon\Carbon::now()->addDay()->format('Y-m-d') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small">Preferred Time *</label>
                                <input type="time" name="appt_time" class="form-control shadow-none" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-muted small">Brief about your case</label>
                                <textarea name="message" class="form-control shadow-none" rows="3" placeholder="Describe your case briefly..."></textarea>
                            </div>
                            <button type="submit" class="btn-gold btn w-100 py-3 fw-700">
                                Confirm Appointment Request
                            </button>
                        </form>
                        @else
                            <p class="text-muted small">Admins cannot book appointments.</p>
                        @endif
                    @else
                    <div class="text-center py-3">
                        <i class="fas fa-lock fa-2x text-muted mb-3 opacity-50"></i>
                        <p class="text-muted small mb-4">You must be logged in as a customer to book an appointment.</p>
                        <a href="{{ route('login') }}" class="btn-gold btn w-100 mb-2 py-2">Login to Book</a>
                        <a href="{{ route('register') }}" class="btn-outline-gold btn w-100 py-2 border-0">Create Free Account</a>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
