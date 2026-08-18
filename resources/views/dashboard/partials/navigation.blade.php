@php
    $user = auth()->user();
    $items = [];

    if ($user?->role === \App\Models\User::ROLE_ADMIN) {
        $items = [
            ['label' => 'Dashboard', 'href' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard')],
            ['label' => 'Data Analytics', 'href' => route('admin.analytics'), 'active' => request()->routeIs('admin.analytics')],
            ['label' => 'Doctor Availability', 'href' => route('admin.doctor-availability'), 'active' => request()->routeIs('admin.doctor-availability')],
            ['label' => 'Appointment Data', 'href' => route('admin.appointments'), 'active' => request()->routeIs('admin.appointments')],
            ['label' => 'User Management', 'href' => route('admin.user-records'), 'active' => request()->routeIs('admin.user-records')],
            ['label' => 'System Activity Log', 'href' => route('admin.activity-logs'), 'active' => request()->routeIs('admin.activity-logs')],
        ];
    } elseif ($user?->role === \App\Models\User::ROLE_DOCTOR) {
        $items = [
            ['label' => 'Dashboard', 'href' => route('doctor.dashboard'), 'active' => request()->routeIs('doctor.dashboard')],
            ['label' => 'Today', 'href' => route('doctor.today'), 'active' => request()->routeIs('doctor.today')],
            ['label' => 'Schedule Planner', 'href' => route('doctor.schedule'), 'active' => request()->routeIs('doctor.schedule')],
            ['label' => 'Upcoming', 'href' => route('doctor.upcoming'), 'active' => request()->routeIs('doctor.upcoming')],
        ];
    } elseif ($user?->role === \App\Models\User::ROLE_STAFF) {
        $items = [
            ['label' => 'Dashboard', 'href' => route('staff.dashboard'), 'active' => request()->routeIs('staff.dashboard')],
            ['label' => 'Daily List', 'href' => route('staff.daily'), 'active' => request()->routeIs('staff.daily')],
            ['label' => 'Manage Appointments', 'href' => route('staff.appointments'), 'active' => request()->routeIs('staff.appointments')],
        ];
    } elseif ($user?->role === \App\Models\User::ROLE_PATIENT) {
        $items = [
            ['label' => 'Dashboard', 'href' => route('patient.dashboard'), 'active' => request()->routeIs('patient.dashboard')],
            ['label' => 'Appointment Updates', 'href' => route('patient.reminders'), 'active' => request()->routeIs('patient.reminders')],
            ['label' => 'My Appointments', 'href' => route('patient.appointments'), 'active' => request()->routeIs('patient.appointments')],
        ];
    }
@endphp

@if ($items)
    <nav class="dashboard-nav" aria-label="Dashboard navigation">
        <div class="dashboard-nav-inner">
            <a class="dashboard-brand" href="{{ route('dashboard') }}">HealthClick</a>

            <div class="dashboard-nav-links">
                @foreach ($items as $item)
                    <a href="{{ $item['href'] }}" @class(['active' => $item['active']])>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </nav>
@endif
