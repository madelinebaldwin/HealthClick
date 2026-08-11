@extends('layouts.app')

@section('content')
    <h1>
        Staff Dashboard
    </h1>

    @if (session('status') || session('success'))
        <p class="status">
            {{ session('status') ?? session('success') }}
        </p>
    @endif

    @if (! $section)
    <div class="summary-grid">

        <div class="summary-card">
            <span>Today's Appointments</span>
            <strong>{{ $todayAppointmentsCount }}</strong>
        </div>

        <div class="summary-card">
            <span>Pending Confirmation</span>
            <strong>{{ $pendingAppointments }}</strong>
        </div>

        <div class="summary-card">
            <span>Checked In Today</span>
            <strong>{{ $checkedInToday }}</strong>
        </div>

    </div>
    @endif

    @if (! $section || $section === 'daily')
    <div class="box" id="daily-appointments">

        <h3>
            Daily Appointment List
        </h3>

        <p>
            {{ $currentDateLabel }}
        </p>

        @include('dashboard.partials.appointment-table', [
            'appointments' => $todayAppointments,
            'showPatient' => true,
            'showDoctor' => true,
            'showStaffActions' => true,
            'emptyMessage' => 'No appointments scheduled today.',
        ])

    </div>
    @endif

    @if (! $section || $section === 'appointments')
    <div class="box" id="manage-appointments">

        <h3>
            Manage Appointments
        </h3>

        <p>
            Check patient requests
        </p>

        @include('dashboard.partials.appointment-table', [
            'appointments' => $appointments,
            'showPatient' => true,
            'showDoctor' => true,
            'showStaffActions' => true,
        ])

    </div>
    @endif
@endsection
