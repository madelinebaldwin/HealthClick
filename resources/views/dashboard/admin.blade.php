@extends('layouts.app')

@section('content')
    <h1>Admin Dashboard</h1>

    @if (! $section)
    <div class="summary-grid">
        <div class="summary-card">
            <span>Total Appointments</span>
            <strong>{{ $operationalSummary['totalAppointments'] }}</strong>
        </div>

        <div class="summary-card">
            <span>Pending Appointments</span>
            <strong>{{ $operationalSummary['pendingAppointments'] }}</strong>
        </div>

        <div class="summary-card">
            <span>User Accounts</span>
            <strong>{{ $operationalSummary['totalUsers'] }}</strong>
        </div>

        <div class="summary-card">
            <span>Doctors</span>
            <strong>{{ $operationalSummary['totalDoctors'] }}</strong>
        </div>
    </div>
    @endif

    @if (! $section || $section === 'analytics')
    <div class="box" id="analytics">
        <h3>Data Analytics</h3>
        <p>Overview of appointment performance, patient activity, and doctor workload.</p>

        <div class="analytics-kpis">
            <div>
                <span>Completion Rate</span>
                <strong>{{ $analytics['completionRate'] }}%</strong>
            </div>

            <div>
                <span>New Users This Month</span>
                <strong>{{ $analytics['newUsersThisMonth'] }}</strong>
            </div>

            <div>
                <span>Active Status Types</span>
                <strong>{{ $analytics['statusBreakdown']->count() }}</strong>
            </div>
        </div>

        <div class="analytics-grid">
            <div class="analytics-panel">
                <h4>Appointment Status</h4>

                <div class="analytics-list">
                    @forelse ($analytics['statusBreakdown'] as $status)
                        <div class="analytics-row">
                            <div>
                                <span>{{ $status['label'] }}</span>
                                <strong>{{ $status['count'] }}</strong>
                            </div>
                            <div class="bar-track">
                                <span style="width: {{ $status['percent'] }}%;"></span>
                            </div>
                        </div>
                    @empty
                        <p>No appointment status data yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="analytics-panel">
                <h4>Last 6 Months</h4>

                <div class="trend-chart">
                    @foreach ($analytics['monthlyTrend'] as $month)
                        <div class="trend-item">
                            <div class="trend-bar">
                                <span style="height: {{ $month['count'] > 0 ? max($month['percent'], 4) : 0 }}%;"></span>
                            </div>
                            <strong>{{ $month['count'] }}</strong>
                            <small>{{ $month['label'] }}</small>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="analytics-panel">
                <h4>Top Doctor Workload</h4>

                <div class="analytics-list">
                    @forelse ($analytics['topDoctors'] as $doctor)
                        <div class="analytics-row">
                            <div>
                                <span>{{ $doctor['label'] }}</span>
                                <strong>{{ $doctor['count'] }}</strong>
                            </div>
                            <div class="bar-track">
                                <span style="width: {{ $doctor['percent'] }}%;"></span>
                            </div>
                        </div>
                    @empty
                        <p>No doctor workload data yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="analytics-panel">
                <h4>User Roles</h4>

                <div class="role-analytics">
                    @foreach ($analytics['roleBreakdown'] as $role)
                        <div>
                            <span>{{ $role['label'] }}</span>
                            <strong>{{ $role['count'] }}</strong>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    @if (! $section || $section === 'doctor-availability')
    <div class="box" id="doctor-availability">
        <h3>Doctor Availability</h3>
        <p>Current doctor coverage, daily load, and availability status.</p>

        <div class="doctor-availability-grid">
            @forelse ($doctorAvailability as $availability)
                @php
                    $doctor = $availability['doctor'];
                    $statusClass = strtolower(str_replace(' ', '-', $availability['status']));
                @endphp

                <div class="doctor-availability-card">
                    <div class="doctor-availability-photo">
                        @if ($doctor->image_url)
                            <img src="{{ $doctor->image_url }}" alt="{{ $doctor->name }}">
                        @else
                            <span>{{ strtoupper(substr($doctor->name, 0, 1)) }}</span>
                        @endif
                    </div>

                    <div class="doctor-availability-info">
                        <div class="doctor-availability-heading">
                            <div>
                                <strong>{{ $doctor->name }}</strong>
                                <span>{{ $doctor->specialization }}</span>
                            </div>

                            <span class="availability-pill availability-{{ $statusClass }}">
                                {{ $availability['status'] }}
                            </span>
                        </div>

                        <div class="doctor-availability-count">
                            <span>Appointments today</span>
                            <strong>{{ $availability['appointmentsToday'] }}</strong>
                        </div>
                    </div>
                </div>
            @empty
                <p>No doctors available yet.</p>
            @endforelse
        </div>
    </div>
    @endif

    @if (! $section || $section === 'appointments')
    <div class="box" id="appointment-data">
        <h3>Appointment Data</h3>
        <p>Monitor patient appointments and schedule status for {{ $appointmentDataLabel }}.</p>

        <form method="GET" action="{{ route('admin.appointments') }}" class="doctor-filter-form appointment-month-filter">
            <label>
                Select month
                <select name="appointment_month">
                    <option value="">Current date</option>
                    @foreach ($appointmentMonthOptions as $month)
                        <option value="{{ $month }}" @selected($selectedAppointmentMonth === $month)>
                            {{ \Carbon\Carbon::parse($month)->format('F Y') }}
                        </option>
                    @endforeach
                </select>
            </label>

            <button type="submit">View Data</button>
        </form>

        @include('dashboard.partials.appointment-table', [
            'appointments' => $appointments,
            'showPatient' => true,
            'showDoctor' => true,
        ])
    </div>
    @endif

    @if (! $section || $section === 'users')
    <div class="box" id="user-records">
        <h3>User Records</h3>
        <p>Check user accounts and update portal roles.</p>

        @if (session('status'))
            <p class="status">{{ session('status') }}</p>
        @endif

        @include('admin.partials.user-role-table')
    </div>
    @endif
@endsection
