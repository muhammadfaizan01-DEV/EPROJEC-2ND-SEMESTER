@extends('layouts.admin')

@section('title', 'All Appointments')
@section('page-title', 'All')
@section('page-title-gold', 'Appointments')

@section('content')
<div class="glass-card p-0">
    <div class="table-responsive">
        <table class="table dash-table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Customer</th>
                    <th>Lawyer</th>
                    <th>Date / Time</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Update</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $appt)
                <tr>
                    <td class="ps-4 py-3">
                        <div class="fw-600">{{ $appt->customer->name ?? 'N/A' }}</div>
                        <div class="text-muted small">{{ $appt->customer->email ?? '' }}</div>
                    </td>
                    <td class="align-middle">
                        <div class="fw-600 small">{{ $appt->lawyer->name ?? 'N/A' }}</div>
                        <div class="text-muted small" style="font-size:0.75rem">{{ $appt->lawyer->specialization ?? '' }}</div>
                    </td>
                    <td class="align-middle small">
                        <div>{{ \Carbon\Carbon::parse($appt->appt_date)->format('d M, Y') }}</div>
                        <div class="text-muted">{{ \Carbon\Carbon::parse($appt->appt_time)->format('h:i A') }}</div>
                    </td>
                    <td class="align-middle">
                        @php
                            $badges = ['pending'=>'badge-gold','confirmed'=>'badge-green','cancelled'=>'badge-red','completed'=>'badge-muted'];
                        @endphp
                        <span class="{{ $badges[$appt->status] ?? 'badge-muted' }}">{{ ucfirst($appt->status) }}</span>
                    </td>
                    <td class="align-middle text-end pe-4">
                        <form method="POST" action="{{ route('admin.appointments.status', $appt->id) }}" class="d-flex gap-1 justify-content-end flex-wrap">
                            @csrf
                            <select name="status" class="form-select form-select-sm shadow-none" style="width:130px;background:var(--dark-bg);color:white;border-color:rgba(255,255,255,0.1)">
                                <option value="pending"   {{ $appt->status === 'pending'   ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ $appt->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="completed" {{ $appt->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $appt->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            <button type="submit" class="btn-gold btn btn-sm px-3">Save</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-5">No appointments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
