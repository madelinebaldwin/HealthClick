<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{

    public function admin(?string $section = null)
    {
        return view('dashboard.admin', [
            ...$this->adminUserData(),
            'section' => $section,
        ]);
    }

    public function activityLogs()
    {
        $appointmentRecords = Appointment::with(['user', 'doctor'])
            ->latest('updated_at')
            ->take(20)
            ->get();

        $userRecords = User::latest('updated_at')
            ->take(20)
            ->get();

        return view('admin.activity-logs', [
            'systemActivities' => $this->systemActivities($appointmentRecords, $userRecords),
            'lastRefreshedAt' => now(),
        ]);
    }

    private function adminUserData(): array
    {
        $today = Carbon::today();
        $selectedAppointmentMonth = request('appointment_month');

        $selectedAppointmentMonth = is_string($selectedAppointmentMonth) && preg_match('/^\d{4}-\d{2}$/', $selectedAppointmentMonth)
            ? $selectedAppointmentMonth
            : null;

        $appointmentRecords = $this->adminAppointmentRecords();
        $userRecords = User::orderBy('name')->get();
        $doctorRecords = Doctor::registeredDoctorUser()->orderBy('name')->get();

        return [
            'analytics' => $this->adminAnalytics($appointmentRecords, $userRecords, $doctorRecords),
            'appointments' => Appointment::with(['user', 'doctor'])
                ->whereHas('doctor.user', fn($query) => $query->where('role', User::ROLE_DOCTOR))
                ->when(
                    $selectedAppointmentMonth,
                    fn($query) => $query
                        ->whereYear('date', Carbon::parse($selectedAppointmentMonth)->year)
                        ->whereMonth('date', Carbon::parse($selectedAppointmentMonth)->month),
                    fn($query) => $query->whereDate('date', $today)
                )
                ->latest('date')
                ->latest('time')
                ->get(),
            'appointmentDataLabel' => $selectedAppointmentMonth
                ? Carbon::parse($selectedAppointmentMonth)->format('F Y')
                : $today->format('F d, Y'),
            'appointmentMonthOptions' => $appointmentRecords
                ->filter(fn($appointment) => $appointment->date)
                ->map(fn($appointment) => Carbon::parse($appointment->date)->format('Y-m'))
                ->unique()
                ->sortDesc()
                ->values(),
            'selectedAppointmentMonth' => $selectedAppointmentMonth,
            'doctors' => Doctor::registeredDoctorUser()
                ->withCount('appointments')
                ->orderBy('name')
                ->get(),
            'doctorAvailability' => $this->doctorAvailability(),
            'operationalSummary' => $this->operationalSummary($appointmentRecords, $userRecords, $doctorRecords),
            'roles' => User::ROLES,
            'staffAccountRoles' => [User::ROLE_DOCTOR, User::ROLE_STAFF],
            'users' => User::with('doctor')
                ->whereIn('role', [User::ROLE_DOCTOR, User::ROLE_STAFF])
                ->orderBy('name')
                ->get(),
        ];
    }

    private function adminAppointmentRecords(): Collection
    {
        return Appointment::with(['user', 'doctor'])
            ->whereHas('doctor.user', fn($query) => $query->where('role', User::ROLE_DOCTOR))
            ->latest('date')
            ->latest('time')
            ->get();
    }

    private function doctorAvailability(): Collection
    {
        $today = Carbon::today();

        return Doctor::registeredDoctorUser()
            ->with([
                'user',
                'scheduleSlots' => fn($query) => $query->whereDate('date', $today),
            ])
            ->withCount([
                'appointments as appointments_today_count' => fn($query) => $query
                    ->whereDate('date', $today)
                    ->where('status', '!=', 'Cancelled'),
            ])
            ->orderBy('name')
            ->get()
            ->map(function ($doctor) {
                $hasScheduleForToday = $doctor->scheduleSlots->isNotEmpty();
                $hasAvailableSlot = $doctor->scheduleSlots->contains('is_available', true);

                $status = match (true) {
                    $doctor->user && ! $doctor->user->is_active => 'On Leave',
                    $hasScheduleForToday && ! $hasAvailableSlot => 'On Leave',
                    $doctor->appointments_today_count > 0 => 'Busy',
                    default => 'Available',
                };

                return [
                    'doctor' => $doctor,
                    'status' => $status,
                    'appointmentsToday' => $doctor->appointments_today_count,
                ];
            });
    }

    private function adminAnalytics(Collection $appointments, Collection $users, Collection $doctors): array
    {
        $today = Carbon::today();
        $totalAppointments = max($appointments->count(), 1);
        $completedAppointments = $appointments->where('status', 'Completed')->count();

        $statusBreakdown = collect(['Pending', 'Approved', 'Rejected', 'Completed', 'Cancelled', 'Checked-In'])
            ->map(fn($status) => [
                'label' => $status,
                'count' => $appointments->where('status', $status)->count(),
                'percent' => round(($appointments->where('status', $status)->count() / $totalAppointments) * 100),
            ])
            ->filter(fn($item) => $item['count'] > 0)
            ->values();

        $monthlyTrend = collect(range(5, 0))
            ->map(function ($monthsAgo) use ($appointments, $today) {
                $month = $today->copy()->subMonths($monthsAgo);

                return [
                    'label' => $month->format('M'),
                    'count' => $appointments
                        ->filter(fn($appointment) => Carbon::parse($appointment->date)->isSameMonth($month))
                        ->count(),
                ];
            });

        $maxMonthlyAppointments = max($monthlyTrend->max('count') ?? 0, 1);

        $doctorWorkload = $doctors
            ->map(fn($doctor) => [
                'label' => $doctor->name,
                'count' => $appointments->where('doctor_id', $doctor->id)->count(),
            ])
            ->sortByDesc('count')
            ->take(5)
            ->values();

        $maxDoctorAppointments = max($doctorWorkload->max('count') ?? 0, 1);

        return [
            'completionRate' => round(($completedAppointments / $totalAppointments) * 100),
            'monthlyTrend' => $monthlyTrend->map(fn($item) => [
                ...$item,
                'percent' => round(($item['count'] / $maxMonthlyAppointments) * 100),
            ]),
            'newUsersThisMonth' => $users
                ->filter(fn($user) => $user->created_at && $user->created_at->isSameMonth($today))
                ->count(),
            'roleBreakdown' => collect(User::ROLES)
                ->map(fn($role) => [
                    'label' => ucfirst($role),
                    'count' => $users->where('role', $role)->count(),
                ])
                ->values(),
            'statusBreakdown' => $statusBreakdown,
            'topDoctors' => $doctorWorkload->map(fn($item) => [
                ...$item,
                'percent' => round(($item['count'] / $maxDoctorAppointments) * 100),
            ]),
        ];
    }

    private function operationalSummary(Collection $appointments, Collection $users, Collection $doctors): array
    {
        return [
            'totalAppointments' => $appointments->count(),
            'pendingAppointments' => $appointments->where('status', 'Pending')->count(),
            'totalUsers' => $users->count(),
            'totalDoctors' => $doctors->count(),
        ];
    }

    private function systemActivities(Collection $appointments, Collection $users): Collection
    {
        $appointmentActivities = $appointments
            ->map(fn($appointment) => [
                'type' => 'Appointment',
                'details' => sprintf(
                    '%s appointment with %s was updated to %s.',
                    $appointment->user?->name ?? 'Patient',
                    $appointment->doctor?->name ?? 'doctor',
                    strtolower($appointment->status)
                ),
                'date' => $appointment->updated_at,
            ]);

        $userActivities = $users
            ->map(function ($user) {
                $wasUpdated = $user->updated_at && $user->created_at && ! $user->updated_at->equalTo($user->created_at);

                return [
                    'type' => 'Account',
                    'details' => $wasUpdated
                        ? sprintf('%s account was updated as %s.', $user->name, $user->role)
                        : sprintf('%s account registered as %s.', $user->name, $user->role),
                    'date' => $wasUpdated ? $user->updated_at : $user->created_at,
                ];
            });

        return $appointmentActivities
            ->concat($userActivities)
            ->sortByDesc('date')
            ->take(12)
            ->values();
    }

}
