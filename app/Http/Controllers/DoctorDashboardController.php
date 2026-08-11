<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorScheduleSlot;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DoctorDashboardController extends Controller
{
    public function index(Request $request, ?string $section = null)
    {
        $doctor = Doctor::firstOrCreate(['user_id' => auth()->id()], ['name' => auth()->user()->name, 'specialization' => 'Doctor']);
        $today = Carbon::today();
        $plannerDate = Carbon::parse($request->query('planner_date', $today->toDateString()));
        $plannerDate = $plannerDate->isBefore($today) ? $today->copy() : $plannerDate;
        $plannerMonth = $plannerDate->copy()->startOfMonth();
        $appointmentsQuery = fn () => Appointment::with(['user', 'doctor'])
            ->where('doctor_id', $doctor->id);
        $todaysAppointments = $appointmentsQuery()->whereDate('date', $today)->whereNotIn('status', ['Cancelled', 'Completed'])->orderBy('time')->get();
        $plannerSlotRecords = DoctorScheduleSlot::where('doctor_id', $doctor->id)->whereDate('date', $plannerDate)->get()->keyBy(fn ($slot) => Carbon::parse($slot->time)->format('h:i A'));
        $plannerAppointmentCounts = Appointment::where('doctor_id', $doctor->id)->whereDate('date', $plannerDate)->where('status', '!=', 'Cancelled')->get()->groupBy(fn ($appointment) => Carbon::parse($appointment->time)->format('h:i A'))->map->count();
        $plannerSlots = collect(Appointment::AVAILABLE_TIMES)->map(fn ($time) => [
            'time' => $time,
            'enabled' => $plannerSlotRecords->get($time)?->is_available ?? true,
            'maxPatients' => $plannerSlotRecords->get($time)?->max_patients ?? 1,
            'booked' => $plannerAppointmentCounts->get($time, 0),
        ]);

        return view('dashboard.doctor', [
            'calendarDates' => collect(range(1, $plannerMonth->daysInMonth))->map(fn ($day) => $plannerMonth->copy()->day($day)),
            'currentDateLabel' => $today->format('F d, Y'),
            'completedAppointments' => $appointmentsQuery()->where('status', 'Completed')->count(),
            'patients' => $appointmentsQuery()->distinct('user_id')->count('user_id'),
            'plannerDate' => $plannerDate,
            'plannerMonth' => $plannerMonth,
            'plannerSlots' => $plannerSlots,
            'todayAppointments' => $todaysAppointments->count(),
            'todaysAppointments' => $todaysAppointments,
            'upcomingAppointments' => $appointmentsQuery()->whereDate('date', '>=', $today)->whereNotIn('status', ['Cancelled', 'Completed'])->count(),
            'upcomingAppointmentList' => $appointmentsQuery()->whereDate('date', '>=', $today)->whereNotIn('status', ['Cancelled', 'Completed'])->orderBy('date')->orderBy('time')->take(8)->get(),
            'section' => $section,
        ]);
    }

    public function updateAppointmentStatus(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorizeAppointment($appointment);
        $validated = $request->validate(['status' => ['required', Rule::in(['Rejected'])]]);
        $appointment->update(['status' => $validated['status']]);

        return back()->with('status', 'Appointment status updated.');
    }

    public function showAppointment(Appointment $appointment)
    {
        $appointment->load(['user', 'doctor']);
        $this->authorizeAppointment($appointment);

        return view('doctor.appointment-details', compact('appointment'));
    }

    public function completeAppointment(Appointment $appointment): RedirectResponse
    {
        $this->authorizeAppointment($appointment);
        $appointment->update(['status' => 'Completed']);

        return back()->with('status', 'Appointment completed successfully.');
    }

    public function updateScheduleSlots(Request $request): RedirectResponse
    {
        $validated = $request->validate(['date' => ['required', 'date', 'after_or_equal:today'], 'enabled_slots' => ['array'], 'enabled_slots.*' => ['date_format:h:i A', Rule::in(Appointment::AVAILABLE_TIMES)]]);
        $doctor = Doctor::firstOrCreate(['user_id' => auth()->id()], ['name' => auth()->user()->name, 'specialization' => 'Doctor']);
        $date = Carbon::parse($validated['date'])->toDateString();
        $enabledSlots = collect($validated['enabled_slots'] ?? []);

        foreach (Appointment::AVAILABLE_TIMES as $time) {
            $databaseTime = Carbon::createFromFormat('h:i A', $time)->format('H:i:s');
            $existingSlot = DoctorScheduleSlot::where('doctor_id', $doctor->id)->whereDate('date', $date)->whereTime('time', $databaseTime)->first();
            DoctorScheduleSlot::updateOrCreate(['doctor_id' => $doctor->id, 'date' => $date, 'time' => $databaseTime], ['is_available' => $enabledSlots->contains($time), 'max_patients' => $existingSlot?->max_patients ?? 1]);
        }

        return redirect()->route('doctor.dashboard', ['planner_date' => $date])->with('status', 'Schedule planner saved.');
    }

    private function authorizeAppointment(Appointment $appointment): void
    {
        $doctor = Doctor::where('user_id', auth()->id())->first();
        abort_if(! $doctor || $appointment->doctor_id !== $doctor->id, 403);
    }
}
