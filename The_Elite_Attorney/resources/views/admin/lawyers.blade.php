@extends('layouts.admin')

@section('title', 'Manage Lawyers')
@section('page-title', 'Manage')
@section('page-title-gold', 'Lawyers')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div class="d-flex gap-2">
        <a href="{{ route('admin.lawyers.index') }}" class="btn btn-sm {{ !request('filter') ? 'btn-gold' : 'btn-outline-secondary' }} px-3">All</a>
        <a href="{{ route('admin.lawyers.index', ['filter' => 'pending']) }}" class="btn btn-sm {{ request('filter') === 'pending' ? 'btn-warning text-dark' : 'btn-outline-secondary' }} px-3">Pending</a>
        <a href="{{ route('admin.lawyers.index', ['filter' => 'approved']) }}" class="btn btn-sm {{ request('filter') === 'approved' ? 'btn-success' : 'btn-outline-secondary' }} px-3">Approved</a>
    </div>
    <span class="text-muted small">{{ $lawyers->count() }} lawyer{{ $lawyers->count() !== 1 ? 's' : '' }} found</span>
</div>

<div class="glass-card p-0">
    <div class="table-responsive">
        <table class="table dash-table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Lawyer</th>
                    <th>Specialization</th>
                    <th>City</th>
                    <th>Fee</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lawyers as $lw)
                <tr>
                    <td class="ps-4 py-3">
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ asset('uploads/photos/' . $lw->photo) }}"
                                 onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($lw->name) }}&background=C9A84C&color=000&size=60'"
                                 class="rounded-circle" width="42" height="42" style="object-fit:cover;border:2px solid var(--gold);">
                            <div>
                                <div class="fw-600">{{ $lw->name }}</div>
                                <div class="text-muted small">{{ $lw->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="align-middle small">{{ $lw->specialization ?? '—' }}</td>
                    <td class="align-middle small text-muted">{{ $lw->city ?? '—' }}</td>
                    <td class="align-middle small">Rs. {{ number_format($lw->fee, 0) }}</td>
                    <td class="align-middle">
                        @if(!$lw->is_approved)
                            <span class="badge-gold">Pending</span>
                        @elseif($lw->is_active)
                            <span class="badge-green">Approved</span>
                        @else
                            <span class="badge-red">Inactive</span>
                        @endif
                    </td>
                    <td class="align-middle text-end pe-4">
                        <div class="d-flex gap-2 justify-content-end flex-wrap">
                            @if(!$lw->is_approved)
                            <form method="POST" action="{{ route('admin.lawyers.approve', $lw->id) }}">
                                @csrf
                                <button class="badge-green border-0 bg-transparent" style="cursor:pointer"><i class="fas fa-check me-1"></i>Approve</button>
                            </form>
                            @else
                            <form method="POST" action="{{ route('admin.lawyers.reject', $lw->id) }}">
                                @csrf
                                <button class="badge-red border-0 bg-transparent" style="cursor:pointer"><i class="fas fa-ban me-1"></i>Suspend</button>
                            </form>
                            @endif
                            <form method="POST" action="{{ route('admin.lawyers.delete', $lw->id) }}" onsubmit="return confirm('Delete this lawyer?')">
                                @csrf
                                @method('DELETE')
                                <button class="badge-muted border-0 bg-transparent text-danger" style="cursor:pointer"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-5">No lawyers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
