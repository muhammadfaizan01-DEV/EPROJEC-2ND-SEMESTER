@extends('layouts.admin')

@section('title', 'Contact Messages')
@section('page-title', 'Contact')
@section('page-title-gold', 'Messages')

@section('content')
<div class="glass-card p-0">
    <div class="table-responsive">
        <table class="table dash-table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">From</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th class="text-end pe-4">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $msg)
                <tr style="{{ !$msg->is_read ? 'background: rgba(201,168,76,0.04);' : '' }}">
                    <td class="ps-4 py-3">
                        <div class="fw-600">{{ $msg->name }}</div>
                        <div class="text-muted small">{{ $msg->email }}</div>
                    </td>
                    <td class="align-middle small">{{ $msg->subject ?: '—' }}</td>
                    <td class="align-middle small text-muted" style="max-width:320px;">
                        {{ Str::limit($msg->message, 100) }}
                    </td>
                    <td class="align-middle text-end pe-4 small text-muted text-nowrap">
                        {{ $msg->created_at->format('d M, Y') }}
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-5">No messages found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
