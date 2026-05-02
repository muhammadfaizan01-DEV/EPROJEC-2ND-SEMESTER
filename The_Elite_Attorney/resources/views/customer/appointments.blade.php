@extends('layouts.app')

@section('title', 'My Appointments')

@section('content')
<div style="padding:140px 0 60px;background:linear-gradient(135deg,#0d0d0d,#1a1200);border-bottom:1px solid var(--dark-border)">
    <div class="container text-center" data-aos="fade-up">
        <h1 class="section-heading mb-0">My <span class="gold-text">Appointments</span></h1>
        <p class="text-muted mt-2">Manage your consultations and upcoming meetings</p>
    </div>
</div>

<section style="padding: 4rem 0; background: var(--dark-bg); min-height: 50vh;">
    <div class="container" data-aos="fade-up">
        
        @if($appointments->count() === 0)
            <div class="glass-card text-center py-5">
                <i class="fas fa-calendar-times fa-3x text-muted mb-3 opacity-50"></i>
                <h5 class="brand-name text-white">No Appointments Found</h5>
                <p class="text-muted mb-4">You haven't requested any consultations yet.</p>
                <a href="{{ route('lawyers.index') }}" class="btn-gold btn px-4">Find a Lawyer</a>
            </div>
        @else
            <div class="glass-card p-4">
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0" style="background:transparent;--bs-table-bg:transparent;--bs-table-hover-bg:rgba(255,255,255,0.02);--bs-table-border-color:rgba(255,255,255,0.05)">
                        <thead>
                            <tr style="border-bottom: 2px solid rgba(201,168,76,0.3)">
                                <th class="text-uppercase small text-muted font-monospace pb-3">Date / Time</th>
                                <th class="text-uppercase small text-muted font-monospace pb-3">Lawyer</th>
                                <th class="text-uppercase small text-muted font-monospace pb-3">Status</th>
                                <th class="text-uppercase small text-muted font-monospace pb-3 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($appointments as $appt)
                            <tr>
                                <td class="py-3">
                                    <div class="fw-600">{{ \Carbon\Carbon::parse($appt->appt_date)->format('d M, Y') }}</div>
                                    <div class="text-muted small">{{ \Carbon\Carbon::parse($appt->appt_time)->format('h:i A') }}</div>
                                </td>
                                <td>
                                    <div class="fw-600">{{ $appt->lawyer->name }}</div>
                                    <div class="small text-muted">{{ $appt->lawyer->specialization }}</div>
                                </td>
                                <td>
                                    @if($appt->status === 'pending')
                                        <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Pending</span>
                                    @elseif($appt->status === 'confirmed')
                                        <span class="badge bg-success"><i class="fas fa-check me-1"></i>Confirmed</span>
                                    @elseif($appt->status === 'completed')
                                        <span class="badge bg-info text-dark"><i class="fas fa-check-double me-1"></i>Completed</span>
                                    @else
                                        <span class="badge bg-danger"><i class="fas fa-times me-1"></i>Cancelled</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('lawyers.show', $appt->lawyer_id) }}" class="btn btn-sm btn-outline-gold px-3">View Profile</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
