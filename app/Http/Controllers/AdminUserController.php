<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class AdminUserController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', Rule::in([User::ROLE_DOCTOR, User::ROLE_STAFF])],
            'specialization' => ['nullable', 'required_if:role,' . User::ROLE_DOCTOR, 'string', 'max:255'],
            'doctor_image' => ['nullable', 'required_if:role,' . User::ROLE_DOCTOR, 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => true,
        ]);

        $image = $request->hasFile('doctor_image')
            ? $request->file('doctor_image')->store('doctor-images', 'public')
            : null;

        $this->syncDoctorProfile($user, $validated['specialization'] ?? null, $image);

        return back()->with('status', ucfirst($user->role) . ' account created successfully.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', Rule::in(User::ROLES)],
            'specialization' => ['nullable', 'required_if:role,' . User::ROLE_DOCTOR, 'string', 'max:255'],
            'doctor_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($validated['role'] === User::ROLE_ADMIN && $validated['email'] !== User::ADMIN_EMAIL) {
            return back()->with('status', 'Only ' . User::ADMIN_EMAIL . ' can be assigned the administrator role.');
        }

        if ($user->email === User::ADMIN_EMAIL && ($validated['email'] !== User::ADMIN_EMAIL || $validated['role'] !== User::ROLE_ADMIN)) {
            return back()->with('status', 'The administrator account email and role cannot be changed.');
        }

        $updates = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if (! empty($validated['password'])) {
            $updates['password'] = Hash::make($validated['password']);
        }

        $user->update($updates);
        $image = $request->hasFile('doctor_image')
            ? $request->file('doctor_image')->store('doctor-images', 'public')
            : null;

        $this->syncDoctorProfile($user, $validated['specialization'] ?? null, $image);

        return back()->with('status', 'User account updated.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->is(auth()->user())) {
            return back()->with('status', 'You cannot delete your own account.');
        }

        if (! in_array($user->role, [User::ROLE_DOCTOR, User::ROLE_STAFF], true)) {
            return back()->with('status', 'Only doctor and staff accounts can be deleted here.');
        }

        DB::transaction(function () use ($user) {
            $doctor = $user->doctor;
            $appointments = Appointment::where('user_id', $user->id);

            if ($doctor) {
                $appointments->orWhere('doctor_id', $doctor->id);
            }

            $appointments->delete();

            if ($doctor?->image && ! str_starts_with($doctor->image, 'http')) {
                Storage::disk('public')->delete($doctor->image);
            }

            $doctor?->delete();
            $user->delete();
        });

        return back()->with('status', 'User account deleted successfully.');
    }

    private function syncDoctorProfile(User $user, ?string $specialization, ?string $image): void
    {
        if ($user->role !== User::ROLE_DOCTOR) {
            return;
        }

        $doctor = Doctor::where('user_id', $user->id)->first() ?? new Doctor;

        $doctor->fill([
            'user_id' => $user->id,
            'name' => $user->name,
            'specialization' => $specialization ?: $doctor->specialization ?: 'Doctor',
            'image' => $image ?? $doctor->image,
        ])->save();
    }
}
