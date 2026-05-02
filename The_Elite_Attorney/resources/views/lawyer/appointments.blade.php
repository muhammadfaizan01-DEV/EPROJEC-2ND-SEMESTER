@extends('layouts.lawyer')

@section('title', 'My Appointments')

@section('content')
<h4 style="font-family:'Playfair Display',serif; margin-bottom:1.5rem">
    My <span class="gold-text">Appointments</span>
</h4>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    @foreach ($counts as $st => $cnt)
        @php
            $colors = ['pending'=>'#f39c12','confirmed'=>'#27ae60','completed'=>'#888','cancelled'=>'#e74c3c'];
        @endphp
        <div class="col-md-3 col-6">
            <div class="glass-card stat-card text-center">
                <div class="stat-value" style="color:{{ $colors[$st] }}">{{ $cnt }}</div>
                <div class="stat-label">{{ ucfirst($st) }}</div>
            </div>
        </div>
    @endforeach
</div>

<!-- Filter Tabs -->
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('lawyer.appointments') }}" class="btn btn-sm {{ !$status ? 'btn-gold' : 'btn-outline-gold' }}">All</a>
    @foreach ($counts as $st => $cnt)
    <a href="{{ route('lawyer.appointments', ['status' => $st]) }}" class="btn btn-sm {{ $status === $st ? 'btn-gold' : 'btn-outline-gold' }}">
        {{ ucfirst($st) }} ({{ $cnt }})
    </a>
    @endforeach
</div>

<!-- Table -->
<div class="glass-card p-4">
    @if ($appointments->isEmpty())
    <div class="text-center py-4">
        <i class="fas fa-calendar-times fa-3x mb-3 text-muted"></i>
        <p class="text-muted">No appointments found.</p>
    </div>
    @else
    <div class="table-responsive">
        <table class="table dash-table">
            <thead>
                <tr><th>Customer</th><th>Date</th><th>Time</th><th>Message</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                @foreach ($appointments as $apt)
                <tr>
                    <td>
                        <div class="fw-600">{{ $apt->customer->name ?? 'N/A' }}</div>
                        <small class="text-muted">{{ $apt->customer->email ?? '' }}</small>
                    </td>
                    <td style="font-size:0.88rem">{{ \Carbon\Carbon::parse($apt->appt_date)->format('d M Y') }}</td>
                    <td style="font-size:0.88rem" class="text-muted">{{ \Carbon\Carbon::parse($apt->appt_time)->format('h:i A') }}</td>
                    <td style="max-width:180px;font-size:0.82rem" class="text-muted">
                        {{ Str::limit($apt->message ?? '', 70) }}
                    </td>
                    <td>
                        @php
                            $bMap = ['pending'=>'badge-gold','confirmed'=>'badge-green','cancelled'=>'badge-red','completed'=>'badge-muted'];
                        @endphp
                        <span class="{{ $bMap[$apt->status] ?? 'badge-muted' }} px-2">{{ ucfirst($apt->status) }}</span>
                    </td>
                    <td>
                        @if ($apt->status === 'pending')
                        <div class="d-flex gap-1 flex-column">
                            <form method="POST" action="{{ route('lawyer.appointment.update', $apt->id) }}">
                                @csrf
                                <input type="hidden" name="status" value="confirmed">
                                <button type="submit" class="btn btn-sm badge-green border-0 w-100" title="Confirm">
                                    <i class="fas fa-check me-1"></i>Confirm
                                </button>
                            </form>
                            <form method="POST" action="{{ route('lawyer.appointment.update', $apt->id) }}">
                                @csrf
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" class="btn btn-sm badge-red border-0 w-100" title="Cancel">
                                    <i class="fas fa-times me-1"></i>Cancel
                                </button>
                            </form>
                        </div>
                        @elseif ($apt->status === 'confirmed')
                        <form method="POST" action="{{ route('lawyer.appointment.update', $apt->id) }}">
                            @csrf
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" class="btn btn-sm badge-muted border-0 w-100">
                                <i class="fas fa-check-double me-1"></i>Done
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
