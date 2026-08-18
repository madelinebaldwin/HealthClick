<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorScheduleSlot;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function step1(): View
    {
        return view('appointments.step1');
    }

    public function storeStep1(Request $request): RedirectResponse
    {
        $request->validate([
            'agree' => ['required'],
        ]);

        return redirect()->route('appointments.step2');
    }

    public function step2(): View
    {
        return view('appointments.step2');
    }

    public function storeStep2(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^09[0-9]{9}$/'],
            'email' => ['required', 'email', 'max:255'],
            'remarks' => ['nullable', 'string'],
        ]);

        session(['appointment.personal' => $validated]);

        return redirect()->route('appointments.step3');
    }

    public function step3(Request $request): View
    {
        $selectedDate = $request->query('date', session('appointment.schedule.date'));
        $today = Carbon::today();

        try {
            $selectedCalendarDate = $selectedDate ? Carbon::parse($selectedDate) : null;
        } catch (\Exception) {
            $selectedDate = null;
            $selectedCalendarDate = null;
        }

        try {
            $calendarMonth = Carbon::parse($request->query('month', $selectedCalendarDate?->toDateString() ?? $today->toDateString()))
                ->startOfMonth();
        } catch (\Exception) {
            $calendarMonth = $today->copy()->startOfMonth();
        }

        $calendarDates = collect(range(1, $calendarMonth->daysInMonth))
            ->map(fn (int $day) => $calendarMonth->copy()->day($day));

        return view('appointments.step3', [
            'availableTimes' => $selectedDate ? $this->availableTimesForDate($selectedDate) : collect(),
            'calendarDates' => $calendarDates,
            'calendarMonth' => $calendarMonth,
            'selectedDate' => $selectedDate,
            'selectedCalendarDate' => $selectedCalendarDate,
            'today' => $today,
        ]);
    }

    public function storeStep3(Request $request): RedirectResponse
    {
        $availableTimes = $this->availableTimesForDate($request->input('date'));

        $validated = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required', 'date_format:h:i A', Rule::in($availableTimes->all())],
        ]);

        session(['appointment.schedule' => $validated]);

        return redirect()->route('appointments.step4');
    }

    public function step4(): View
    {
        $schedule = session('appointment.schedule');

        return view('appointments.step4', [
            'doctors' => $schedule
                ? $this->availableDoctorsForSlot($schedule['date'], $schedule['time'])
                : collect(),
        ]);
    }

    public function storeStep4(Request $request): RedirectResponse
    {
        $schedule = session('appointment.schedule');
        $availableDoctorIds = $schedule
            ? $this->availableDoctorsForSlot($schedule['date'], $schedule['time'])->pluck('id')->all()
            : [];

        $validated = $request->validate([
            'doctor_id' => ['required', 'exists:doctors,id', Rule::in($availableDoctorIds)],
        ]);

        session(['appointment.doctor' => $validated]);

        return redirect()->route('appointments.step5');
    }

    public function step5(): View|RedirectResponse
    {
        $booking = $this->bookingData();

        if (! $booking) {
            return redirect()->route('appointments.step1');
        }

        ['personal' => $personal, 'schedule' => $schedule, 'doctor' => $doctor] = $booking;

        if (! $this->doctorHasCapacity($doctor['doctor_id'], $schedule['date'], $schedule['time'])) {
            return $this->unavailableTime($schedule['date'], 'This time slot is no longer available. Please choose another slot.');
        }

        $selectedDoctor = Doctor::activeRegisteredDoctorUser()->findOrFail($doctor['doctor_id']);

        return view('appointments.step5', compact('personal', 'schedule', 'selectedDoctor'));
    }

    public function confirm(): RedirectResponse
    {
        $booking = $this->bookingData();

        if (! $booking) {
            return redirect()->route('appointments.step1');
        }

        ['personal' => $personal, 'schedule' => $schedule, 'doctor' => $doctor] = $booking;

        if (! $this->doctorHasCapacity($doctor['doctor_id'], $schedule['date'], $schedule['time'])) {
            return $this->unavailableTime($schedule['date'], 'This time slot was just booked. Please choose another slot.');
        }

        $appointment = Appointment::create([
            'user_id' => auth()->id(),
            'doctor_id' => $doctor['doctor_id'],
            'first_name' => $personal['first_name'],
            'middle_name' => $personal['middle_name'] ?? null,
            'last_name' => $personal['last_name'],
            'phone' => $personal['phone'],
            'email' => $personal['email'],
            'date' => $schedule['date'],
            'time' => $this->databaseTime($schedule['time']),
            'remarks' => $personal['remarks'] ?? null,
            'status' => 'Approved',
        ]);

        session()->forget('appointment');

        return redirect()->route('appointments.success', $appointment);
    }

    public function success(Appointment $appointment): View
    {
        $this->authorizePatientAppointment($appointment);

        $appointment->load('doctor');

        return view('appointments.success', compact('appointment'));
    }

    public function cancel(Appointment $appointment): RedirectResponse
    {
        $this->authorizePatientAppointment($appointment);

        $appointment->update([
            'status' => 'Cancelled',
        ]);

        return redirect()
            ->route('patient.dashboard')
            ->with('status', 'Appointment cancelled successfully.');
    }

    public function rescheduleTimes(Request $request, Appointment $appointment): JsonResponse
    {
        $this->authorizePatientAppointment($appointment);

        $validated = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $times = $this->availableTimesForDoctor(
            $appointment->doctor_id,
            $validated['date'],
            $appointment->id,
        );

        return response()->json(['times' => $times]);
    }

    public function reschedule(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorizePatientAppointment($appointment);

        $availableTimes = $this->availableTimesForDoctor(
            $appointment->doctor_id,
            (string) $request->input('date'),
            $appointment->id,
        );

        $validated = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required', 'date_format:h:i A', Rule::in($availableTimes->all())],
        ]);

        if (! $this->doctorHasCapacity($appointment->doctor_id, $validated['date'], $validated['time'], $appointment->id)) {
            return redirect()
                ->back()
                ->withErrors(['time' => 'This time slot is not available for the selected doctor.']);
        }

        $appointment->update([
            'date' => $validated['date'],
            'time' => $this->databaseTime($validated['time']),
            'status' => 'Approved',
        ]);

        return redirect()
            ->route('patient.dashboard')
            ->with('status', 'Appointment rescheduled and approved successfully.');
    }

    private function authorizePatientAppointment(Appointment $appointment): void
    {
        abort_if($appointment->user_id !== auth()->id(), 403);
    }

    private function bookingData(): ?array
    {
        $personal = session('appointment.personal');
        $schedule = session('appointment.schedule');
        $doctor = session('appointment.doctor');

        return $personal && $schedule && $doctor ? compact('personal', 'schedule', 'doctor') : null;
    }

    private function unavailableTime(string $date, string $message): RedirectResponse
    {
        return redirect()->route('appointments.step3', ['date' => $date])
            ->withErrors(['time' => $message]);
    }

    private function availableTimesForDate(?string $date)
    {
        try {
            $parsedDate = $date ? Carbon::parse($date) : null;
        } catch (\Exception) {
            return collect();
        }

        if (! $parsedDate || $parsedDate->isBefore(Carbon::today())) {
            return collect();
        }

        return collect(Appointment::AVAILABLE_TIMES)
            ->filter(fn (string $time) => $this->isFutureAppointmentTime($date, $time))
            ->filter(fn (string $time) => Doctor::query()
                ->activeRegisteredDoctorUser()
                ->get()
                ->contains(fn (Doctor $doctor) => $this->doctorHasCapacity($doctor->id, $date, $time)))
            ->values();
    }

    private function availableDoctorsForSlot(string $date, string $time)
    {
        return Doctor::query()
            ->activeRegisteredDoctorUser()
            ->orderBy('name')
            ->get()
            ->filter(fn (Doctor $doctor) => $this->doctorHasCapacity($doctor->id, $date, $time))
            ->values();
    }

    private function availableTimesForDoctor(int $doctorId, string $date, ?int $ignoredAppointmentId = null)
    {
        return collect(Appointment::AVAILABLE_TIMES)
            ->filter(fn (string $time) => $this->doctorHasCapacity($doctorId, $date, $time, $ignoredAppointmentId))
            ->values();
    }

    private function doctorHasCapacity(int $doctorId, string $date, string $time, ?int $ignoredAppointmentId = null): bool
    {
        if (! $this->isFutureAppointmentTime($date, $time)) {
            return false;
        }

        if (! Doctor::activeRegisteredDoctorUser()->whereKey($doctorId)->exists()) {
            return false;
        }

        $databaseTime = $this->databaseTime($time);

        $slot = DoctorScheduleSlot::where('doctor_id', $doctorId)
            ->whereDate('date', $date)
            ->whereTime('time', $databaseTime)
            ->first();

        if ($slot && ! $slot->is_available) {
            return false;
        }

        $bookedAppointments = Appointment::where('doctor_id', $doctorId)
            ->whereDate('date', $date)
            ->whereTime('time', $databaseTime)
            ->where('status', '!=', 'Cancelled')
            ->when($ignoredAppointmentId, fn ($query) => $query->where('id', '!=', $ignoredAppointmentId))
            ->count();

        return $bookedAppointments < ($slot?->max_patients ?? 1);
    }

    private function databaseTime(string $time): string
    {
        return Carbon::createFromFormat('h:i A', $time)->format('H:i:s');
    }

    private function isFutureAppointmentTime(?string $date, ?string $time): bool
    {
        try {
            $appointmentTime = Carbon::createFromFormat(
                'Y-m-d h:i A',
                $date.' '.$time,
                config('app.timezone'),
            );
        } catch (\Throwable) {
            return false;
        }

        return $appointmentTime->isAfter(now());
    }
}
