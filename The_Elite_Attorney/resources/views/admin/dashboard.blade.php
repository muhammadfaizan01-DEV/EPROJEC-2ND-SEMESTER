@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Admin')
@section('page-title-gold', 'Dashboard')

@section('content')
<!-- Stat Cards -->
<div class="row g-3 mb-5">
    <div class="col-lg-2 col-md-4 col-6">
        <div class="glass-card stat-card text-center h-100">
            <div class="stat-value">{{ $stats['totalLawyers'] }}</div>
            <div class="stat-label">Total Lawyers</div>
        </div>
    </div>
    <div class="col-lg-2 col-md-4 col-6">
        <div class="glass-card stat-card text-center h-100">
            <div class="stat-value" style="color:#f39c12">{{ $stats['pendingLawyers'] }}</div>
            <div class="stat-label">Pending Approval</div>
        </div>
    </div>
    <div class="col-lg-2 col-md-4 col-6">
        <div class="glass-card stat-card text-center h-100">
            <div class="stat-value" style="color:#27ae60">{{ $stats['totalCustomers'] }}</div>
            <div class="stat-label">Customers</div>
        </div>
    </div>
    <div class="col-lg-2 col-md-4 col-6">
        <div class="glass-card stat-card text-center h-100">
            <div class="stat-value">{{ $stats['totalAppts'] }}</div>
            <div class="stat-label">Appointments</div>
        </div>
    </div>
    <div class="col-lg-2 col-md-4 col-6">
        <div class="glass-card stat-card text-center h-100">
            <div class="stat-value" style="color:#e74c3c">{{ $stats['unreadMsgs'] }}</div>
            <div class="stat-label">Unread Messages</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Pending Lawyers -->
    <div class="col-lg-6">
        <div class="glass-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="brand-name mb-0">Pending <span class="gold-text">Approvals</span></h5>
                <a href="{{ route('admin.lawyers.index', ['filter' => 'pending']) }}" class="gold-text text-decoration-none small">View All →</a>
            </div>
            @if($pendingList->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-check-circle fa-2x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No pending lawyer approvals.</p>
                </div>
            @else
            <div class="table-responsive">
                <table class="table dash-table">
                    <thead><tr><th>Name</th><th>Specialization</th><th>Action</th></tr></thead>
                    <tbody>
                        @foreach($pendingList as $pl)
                        <tr>
                            <td>
                                <div class="fw-500 mb-1">{{ $pl->name }}</div>
                                <div class="text-muted small">{{ $pl->email }}</div>
                            </td>
                            <td><span class="text-muted small">{{ $pl->specialization ?? '—' }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('admin.lawyers.approve', $pl->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="badge-green border-0 bg-transparent text-decoration-none" style="cursor:pointer">
                                        <i class="fas fa-check me-1"></i>Approve
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    <!-- Recent Appointments -->
    <div class="col-lg-6">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 style="font-family:'Playfair Display',serif; margin:0">Recent <span class="gold-text">Appointments</span></h5>
                <a href="{{ route('admin.appointments.index') }}" class="gold-text" style="font-size:0.85rem">View All →</a>
            </div>
            <div class="table-responsive">
                <table class="table dash-table">
                    <thead><tr><th>Customer</th><th>Lawyer</th><th>Date</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($recentAppts as $apt)
                        <tr>
                            <td style="font-size:0.85rem">{{ $apt->customer->name ?? 'N/A' }}</td>
                            <td style="font-size:0.85rem">{{ $apt->lawyer->name ?? 'N/A' }}</td>
                            <td style="font-size:0.82rem; color:var(--text-muted)">{{ \Carbon\Carbon::parse($apt->appt_date)->format('d M') }}</td>
                            <td>
                                @php
                                    $badges = ['pending'=>'badge-gold','confirmed'=>'badge-green','cancelled'=>'badge-red','completed'=>'badge-muted'];
                                    $cls = $badges[$apt->status] ?? 'badge-muted';
                                @endphp
                                <span class="{{ $cls }}">{{ ucfirst($apt->status) }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" style="color:var(--text-muted)">No appointments yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
