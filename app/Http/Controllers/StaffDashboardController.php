<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StaffDashboardController extends Controller
{
    public function index(?string $section = null)
    {
        $today = Carbon::today();

        return view('dashboard.staff', [
            'appointments' => Appointment::with(['user', 'doctor'])
                ->whereNotIn('status', ['Cancelled', 'Completed'])
                ->latest('date')
                ->latest('time')
                ->get(),
            'currentDateLabel' => $today->format('F d, Y'),
            'pendingAppointments' => Appointment::where('status', 'Pending')->count(),
            'todayAppointments' => Appointment::with(['user', 'doctor'])
                ->whereDate('date', $today)
                ->whereNotIn('status', ['Cancelled', 'Completed'])
                ->orderBy('time')
                ->get(),
            'todayAppointmentsCount' => Appointment::whereDate('date', $today)->count(),
            'checkedInToday' => Appointment::whereDate('date', $today)
                ->where('status', 'Checked-In')
                ->count(),
            'section' => $section,
        ]);
    }

    public function updateAppointmentStatus(Request $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['Rejected', 'Cancelled', 'Checked-In', 'Completed'])],
        ]);

        $appointment->update(['status' => $validated['status']]);

        return back()->with('status', 'Appointment status updated.');
    }
}
