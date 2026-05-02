@extends('layouts.lawyer')

@section('title', 'Lawyer Dashboard')

@section('content')
<!-- Stat Cards -->
<div class="row g-4 mb-5">
    <div class="col-md-3 col-6">
        <div class="glass-card stat-card text-center h-100">
            <div class="stat-value">{{ $stats['totalAppts'] }}</div>
            <div class="stat-label">Total Appointments</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="glass-card stat-card text-center h-100">
            <div class="stat-value" style="color:#f39c12">{{ $stats['pendingAppts'] }}</div>
            <div class="stat-label">Pending Review</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="glass-card stat-card text-center h-100">
            <div class="stat-value" style="color:#27ae60">{{ $stats['doneAppts'] }}</div>
            <div class="stat-label">Completed Sessions</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="glass-card stat-card text-center h-100">
            <div class="stat-value">{{ number_format($lawyer->rating, 1) }}</div>
            <div class="stat-label">Avg Rating ({{ $stats['reviewCount'] }})</div>
        </div>
    </div>
</div>

<!-- Appointments Table -->
<div class="glass-card p-0">
    <div class="p-4 d-flex justify-content-between align-items-center" style="border-bottom:1px solid rgba(255,255,255,0.06)">
        <h5 class="brand-name mb-0">Recent <span class="gold-text">Bookings</span></h5>
    </div>

    @if($appointments->isEmpty())
    <div class="text-center py-5">
        <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
        <p class="text-muted">No appointments yet. Share your profile to get bookings!</p>
    </div>
    @else
    <div class="table-responsive">
        <table class="table dash-table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Client</th>
                    <th>Schedule</th>
                    <th>Request</th>
                    <th>Status</th>
                    <th class="pe-4 text-end">Quick Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($appointments as $apt)
                <tr>
                    <td class="ps-4 py-3">
                        <div class="fw-600 mb-0">{{ $apt->customer->name ?? 'N/A' }}</div>
                        <div class="text-muted small">{{ $apt->customer->email ?? '' }}</div>
                    </td>
                    <td class="align-middle">
                        <div class="fw-500 mb-0">{{ \Carbon\Carbon::parse($apt->appt_date)->format('d M, Y') }}</div>
                        <div class="text-muted small">{{ \Carbon\Carbon::parse($apt->appt_time)->format('h:i A') }}</div>
                    </td>
                    <td class="align-middle">
                        <div class="text-muted small" style="max-width:220px; word-break:break-word">
                            {{ Str::limit($apt->message ?? '', 70) }}
                        </div>
                    </td>
                    <td class="align-middle">
                        @php
                            $badges = ['pending'=>'badge-gold','confirmed'=>'badge-green','cancelled'=>'badge-red','completed'=>'badge-muted'];
                        @endphp
                        <span class="{{ $badges[$apt->status] ?? 'badge-muted' }} px-2">{{ ucfirst($apt->status) }}</span>
                    </td>
                    <td class="pe-4 text-end align-middle">
                        @if($apt->status === 'pending')
                        <div class="d-flex gap-2 justify-content-end">
                            <form method="POST" action="{{ route('lawyer.appointment.update', $apt->id) }}">
                                @csrf
                                <input type="hidden" name="status" value="confirmed">
                                <button type="submit" class="badge-green border-0 bg-transparent px-2" style="cursor:pointer" title="Confirm">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            <form method="POST" action="{{ route('lawyer.appointment.update', $apt->id) }}">
                                @csrf
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" class="badge-red border-0 bg-transparent px-2" style="cursor:pointer" title="Cancel">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </div>
                        @elseif($apt->status === 'confirmed')
                        <form method="POST" action="{{ route('lawyer.appointment.update', $apt->id) }}">
                            @csrf
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" class="badge-muted border-0 bg-transparent px-3" style="cursor:pointer">
                                <i class="fas fa-check-double me-1"></i>Mark Done
                            </button>
                        </form>
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
