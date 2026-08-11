<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Carbon\Carbon;

class PatientDashboardController extends Controller
{
    public function index(?string $section = null)
    {
        $appointments = Appointment::with('doctor')
            ->where('user_id', auth()->id())
            ->whereNotIn('status', ['Cancelled', 'Completed'])
            ->latest('date')
            ->latest('time')
            ->get();

        return view('dashboard.patient', [
            'appointments' => $appointments,
            'appointmentReminders' => Appointment::with('doctor')
                ->where('user_id', auth()->id())
                ->whereDate('date', '>=', Carbon::today())
                ->whereNotIn('status', ['Cancelled', 'Completed'])
                ->orderBy('date')
                ->orderBy('time')
                ->take(3)
                ->get(),
            'section' => $section,
        ]);
    }
}
