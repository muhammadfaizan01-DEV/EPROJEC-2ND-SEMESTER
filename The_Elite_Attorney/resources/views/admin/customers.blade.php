@extends('layouts.admin')

@section('title', 'Manage Customers')
@section('page-title', 'Manage')
@section('page-title-gold', 'Customers')

@section('content')
<div class="glass-card p-0">
    <div class="table-responsive">
        <table class="table dash-table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Customer</th>
                    <th>Email</th>
                    <th>Joined</th>
                    <th class="text-end pe-4">Appointments</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $cust)
                <tr>
                    <td class="ps-4 py-3">
                        <div class="fw-600">{{ $cust->name }}</div>
                    </td>
                    <td class="align-middle small text-muted">{{ $cust->email }}</td>
                    <td class="align-middle small text-muted">{{ $cust->created_at->format('d M, Y') }}</td>
                    <td class="align-middle text-end pe-4">
                        <span class="badge-gold">{{ $cust->appointments->count() }}</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-5">No customers registered yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
