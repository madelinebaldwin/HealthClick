@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/appointment-booking.css') }}">
@endpush

@section('content')
    <h1>Doctor Dashboard</h1>

    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif

    @if (!$section)
        <div class="summary-grid">
            <div class="summary-card">
                <span>Today's Appointments</span>
                <strong>{{ $todayAppointments }}</strong>
            </div>

            <div class="summary-card">
                <span>Upcoming</span>
                <strong>{{ $upcomingAppointments }}</strong>
            </div>

            <div class="summary-card">
                <span>Completed</span>
                <strong>{{ $completedAppointments }}</strong>
            </div>

            <div class="summary-card">
                <span>Patients</span>
                <strong>{{ $patients }}</strong>
            </div>
        </div>
    @endif

    @if (!$section || $section === 'today')
        <div class="box" id="today-appointments">
            <h3>Today's Appointments</h3>
            <p>{{ $currentDateLabel ?? now()->format('F d, Y') }}</p>

            <div class="table-wrap">
                <table class="users-table">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Email</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($todaysAppointments as $appointment)
                            <tr>
                                <td>{{ $appointment->user?->name ?? 'Unknown patient' }}</td>
                                <td>{{ $appointment->user?->email ?? 'No email recorded' }}</td>
                                <td>{{ $appointment->formatted_time }}</td>
                                <td>
                                    <span class="status-pill status-{{ strtolower($appointment->status) }}">
                                        {{ $appointment->status }}
                                    </span>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <a class="secondary-action"
                                            href="{{ route('doctor.appointment.show', $appointment) }}">
                                            View Patient
                                        </a>

                                        @if ($appointment->status !== 'Completed')
                                            <form method="POST"
                                                action="{{ route('doctor.appointment.complete', $appointment) }}">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit" class="primary-action">Complete</button>
                                            </form>
                                        @else
                                            <span class="muted-text">Completed</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">No appointments scheduled today.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if (!$section || $section === 'schedule' || $section === 'upcoming')
        <div class="box schedule-planner" id="schedule-planner">
            @if ($section !== 'upcoming')
                <h3>Choose a date and time based on your availability</h3>

                <form method="POST" action="{{ route('doctor.schedule-slots.update') }}" class="appointment-date-time-form">
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="date" value="{{ $plannerDate->toDateString() }}">

                    <div class="planner-calendar appointment-calendar schedule-calendar">
                        <div class="planner-month">
                            <strong>{{ $plannerMonth->format('F Y') }}</strong>
                        </div>

                        <div class="planner-weekdays">
                            @foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $weekday)
                                <span>{{ $weekday }}</span>
                            @endforeach
                        </div>

                        <div class="planner-grid">
                            @for ($blank = 0; $blank < $plannerMonth->dayOfWeek; $blank++)
                                <span class="planner-day planner-day-empty"></span>
                            @endfor

                            @foreach ($calendarDates as $calendarDate)
                                @if ($calendarDate->isBefore(today()))
                                    <span class="planner-day planner-day-disabled"
                                        aria-disabled="true">{{ $calendarDate->day }}</span>
                                @else
                                    <a href="{{ route('doctor.schedule', ['planner_date' => $calendarDate->toDateString()]) }}"
                                        class="planner-day @if ($calendarDate->isSameDay($plannerDate)) active @endif @if ($calendarDate->isToday()) today @endif">
                                        {{ $calendarDate->day }}
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="planner-editor appointment-time-panel schedule-time-panel">
                        <h4>{{ $plannerDate->format('F d, Y') }}</h4>

                        <div class="slot-list appointment-slot-list">
                            @foreach ($plannerSlots as $slot)
                                <label class="slot-row appointment-slot-row schedule-slot-row">
                                    <span>
                                        <input type="checkbox" name="enabled_slots[]" value="{{ $slot['time'] }}"
                                            @checked($slot['enabled'])>
                                        {{ $slot['time'] }}
                                    </span>
                                    <small>{{ $slot['enabled'] ? 'Available' : 'Unavailable' }}</small>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="appointment-detail-actions align-right">
                        <a href="{{ route('doctor.schedule') }}" class="secondary-action">Cancel</a>
                        <button type="submit" class="primary-action">Save</button>
                    </div>
                </form>
            @endif

            @if (!$section || $section === 'upcoming')
                <div class="upcoming-appointments" id="upcoming-appointments">
                    <h4>Upcoming Appointments</h4>

                    <div class="activity-list">
                        @forelse ($upcomingAppointmentList as $upcomingAppointment)
                            <div class="activity-item schedule-row">
                                <div>
                                    <strong>{{ $upcomingAppointment->user?->name ?? 'Unknown patient' }}</strong>
                                    <span>{{ $upcomingAppointment->formatted_schedule }}</span>
                                </div>

                                <span class="status-pill status-{{ strtolower($upcomingAppointment->status) }}">
                                    {{ $upcomingAppointment->status }}
                                </span>
                            </div>
                        @empty
                            <p>No upcoming appointments.</p>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>
    @endif

@endsection
