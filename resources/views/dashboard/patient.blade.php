@extends('layouts.app')

@section('content')
    <div class="dashboard">

        <h1>
            Patient Dashboard
        </h1>

        @if (session('status'))
            <p class="status">
                {{ session('status') }}
            </p>
        @endif

        @if (! $section)
        <div class="box book-appointment-card" id="book-appointment">

            <h3>
                Book Appointment
            </h3>

            <p>
                Create and manage your appointments
            </p>

            <a class="book-now-button" href="{{ route('appointments.create') }}">
                Book Now
            </a>
       </div>
        @endif

        @if (! $section || $section === 'reminders')
        <div class="box" id="appointment-reminders">
            <h3>
                Appointment Reminders and Confirmations
            </h3>

            <p>
                Receive updates for upcoming appointments and confirmation status.
            </p>

            <div class="reminder-list">
                @forelse ($appointmentReminders as $appointment)
                    <div class="reminder-item">
                        <strong>
                            {{ $appointment->doctor?->name ?? 'Doctor' }}
                        </strong>

                        <span>
                            {{ $appointment->formatted_schedule }}
                        </span>

                        <small>
                            @if ($appointment->status === 'Approved')
                                Confirmed appointment. Please arrive 15 minutes early.
                            @elseif ($appointment->status === 'Pending')
                                Pending confirmation. Please check this dashboard for updates.
                            @elseif ($appointment->status === 'Rejected')
                                Appointment was rejected. Please reschedule when needed.
                            @else
                                Status: {{ $appointment->status }}
                            @endif
                        </small>
                    </div>
                @empty
                    <p>No upcoming appointment reminders.</p>
                @endforelse
            </div>
        </div>
        @endif

        @if (! $section || $section === 'appointments')
        <div class="box" id="my-appointments">
            <h3>
                My Appointment
            </h3>

            <p>
                View appointment status
            </p>

            @include('dashboard.partials.appointment-table', [
                'appointments' => $appointments,
                'showDoctor' => true,
                'showPatientActions' => true,
            ])
        </div>
        @endif
    </div>
@endsection
