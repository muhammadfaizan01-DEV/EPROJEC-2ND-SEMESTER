@extends('layouts.lawyer')

@section('title', 'Appointment Schedule')

@section('content')
<div class="container-fluid">
    <div class="glass-card p-4 shadow-sm animate-fade-in">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="gold-text mb-0"><i class="fas fa-calendar-alt me-2"></i>Appointment Schedule</h4>
                <p class="text-muted small">Visual overview of your upcoming legal consultations.</p>
            </div>
            <div class="d-flex gap-2">
                <span class="badge" style="background:#28a745">Confirmed</span>
                <span class="badge" style="background:#C9A84C">Pending</span>
            </div>
        </div>

        <div id="calendar" style="min-height: 600px;"></div>
    </div>
</div>
@endsection

@push('scripts')
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            themeSystem: 'bootstrap5',
            events: @json($events),
            eventClick: function(info) {
                const apptId = info.event.id || info.event.extendedProps.id;
                const status = info.event.extendedProps.status;
                
                let actionButtons = '';
                if (status === 'pending') {
                    actionButtons = `
                        <div class="mt-3 d-flex gap-2">
                            <button onclick="updateStatus(${apptId}, 'confirmed')" class="btn btn-sm btn-success flex-grow-1">Confirm</button>
                            <button onclick="updateStatus(${apptId}, 'cancelled')" class="btn btn-sm btn-danger flex-grow-1">Cancel</button>
                        </div>
                    `;
                } else if (status === 'confirmed') {
                    actionButtons = `
                        <div class="mt-4">
                            <button onclick="updateStatus(${apptId}, 'completed')" class="btn btn-sm btn-outline-light w-100">Mark as Done</button>
                        </div>
                    `;
                }

                Swal.fire({
                    title: info.event.title,
                    html: `
                        <div class="text-start">
                            <p><strong>Time:</strong> ${info.event.start.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</p>
                            <p><strong>Status:</strong> <span class="badge" style="background:${info.event.backgroundColor}">${status}</span></p>
                            <p><strong>Notes:</strong> ${info.event.extendedProps.message || 'No notes provided.'}</p>
                            ${actionButtons}
                        </div>
                    `,
                    background: '#1a1a1a',
                    color: '#fff',
                    showConfirmButton: false,
                    showCloseButton: true
                });
            },
            eventDidMount: function(info) {
                // Add tooltip or other enhancements if needed
            },
            height: 'auto',
            dayMaxEvents: true, // allow "more" link when too many events
        });
        calendar.render();

        window.updateStatus = function(id, status) {
            Swal.fire({
                title: 'Updating status...',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            fetch(`/lawyer/appointment/${id}/status-ajax`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ status: status })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false,
                        background: '#1a1a1a',
                        color: '#fff'
                    }).then(() => {
                        window.location.reload(); // Refresh to update calendar events
                    });
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            })
            .catch(error => {
                Swal.fire('Error', 'Something went wrong!', 'error');
            });
        };
    });
</script>

<style>
    :root {
        --fc-border-color: rgba(255, 255, 255, 0.1);
        --fc-daygrid-dot-event-text-color: #fff;
        --fc-page-bg-color: transparent;
        --fc-neutral-bg-color: rgba(255, 255, 255, 0.05);
        --fc-list-event-hover-bg-color: rgba(201, 168, 76, 0.1);
        --fc-today-bg-color: rgba(201, 168, 76, 0.05);
    }
    .fc {
        color: #fff;
    }
    .fc .fc-toolbar-title {
        color: var(--gold-primary);
        font-weight: 600;
    }
    .fc .fc-button-primary {
        background-color: var(--dark-card);
        border-color: var(--dark-border);
        color: #fff;
    }
    .fc .fc-button-primary:hover {
        background-color: var(--gold-primary);
        border-color: var(--gold-primary);
        color: #000;
    }
    .fc .fc-button-active {
        background-color: var(--gold-primary) !important;
        border-color: var(--gold-primary) !important;
        color: #000 !important;
    }
    .fc-theme-bootstrap5 a {
        color: #fff;
        text-decoration: none;
    }
    .fc-day-today {
        background: rgba(201, 168, 76, 0.1) !important;
    }
    .fc-v-event {
        border: none;
    }
</style>
@endpush
