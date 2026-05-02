@extends('layouts.lawyer')

@section('title', 'Manage Availability')

@section('content')
<div class="container-fluid">
    <div class="glass-card p-4 shadow-sm animate-fade-in">
        <div class="mb-4">
            <h4 class="gold-text mb-1"><i class="fas fa-clock me-2"></i>Working Hours</h4>
            <p class="text-muted small">Set your weekly routine to let clients know when you are available for consultations.</p>
        </div>

        <form action="{{ route('lawyer.availability.update') }}" method="POST">
            @csrf
            <div class="table-responsive">
                <table class="table dash-table">
                    <thead>
                        <tr>
                            <th>Day</th>
                            <th>Status</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($days as $day)
                        @php $avail = $availabilities[$day]; @endphp
                        <tr>
                            <td class="text-capitalize fw-600">{{ $day }}</td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="available[{{ $day }}]" id="switch-{{ $day }}" {{ $avail->is_available ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="switch-{{ $day }}">
                                        {{ $avail->is_available ? 'Available' : 'Closed' }}
                                    </label>
                                </div>
                            </td>
                            <td>
                                <input type="time" name="start[{{ $day }}]" class="form-control form-control-sm bg-dark text-white border-secondary" value="{{ \Carbon\Carbon::parse($avail->start_time)->format('H:i') }}">
                            </td>
                            <td>
                                <input type="time" name="end[{{ $day }}]" class="form-control form-control-sm bg-dark text-white border-secondary" value="{{ \Carbon\Carbon::parse($avail->end_time)->format('H:i') }}">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-gold px-4">
                    <i class="fas fa-save me-2"></i>Save Working Hours
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .form-check-input:checked {
        background-color: var(--gold-primary);
        border-color: var(--gold-primary);
    }
    .dash-table td {
        vertical-align: middle;
    }
</style>
@endsection
