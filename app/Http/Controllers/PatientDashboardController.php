<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class PatientDashboardController extends Controller
{
    public function index(?string $section = null)
    {
        $appointments = $this->appointments()
            ->latest('date')
            ->latest('time')
            ->get();

        return view('dashboard.patient', [
            'appointments' => $appointments,
            'appointmentReminders' => $this->appointments()
                ->whereDate('date', '>=', Carbon::today())
                ->whereNotIn('status', ['Cancelled', 'Completed'])
                ->orderBy('date')
                ->orderBy('time')
                ->take(3)
                ->get(),
            'section' => $section,
        ]);
    }

    private function appointments(): Builder
    {
        return Appointment::with('doctor')
            ->where('user_id', auth()->id())
            ->whereNotIn('status', ['Cancelled', 'Completed']);
    }
}
