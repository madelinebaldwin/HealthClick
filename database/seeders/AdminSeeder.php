<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Administrator',
                'email' => 'healthclickph@gmail.com',
                'password' => 'admin12345',
                'role' => User::ROLE_ADMIN,
            ],
            [
                'name' => 'doctor',
                'email' => 'doctor@gmail.com',
                'password' => 'doctor12345',
                'role' => User::ROLE_DOCTOR,
            ],
            [
                'name' => 'patient',
                'email' => 'patient@gmail.com',
                'password' => 'patient12345',
                'role' => User::ROLE_PATIENT,
            ],
            [
                'name' => 'staff',
                'email' => 'staff@gmail.com',
                'password' => 'staff12345',
                'role' => User::ROLE_STAFF,
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::updateOrCreate([
                'email' => $account['email'],
            ], [
                'name' => $account['name'],
                'password' => Hash::make($account['password']),
                'role' => $account['role'],
                'is_active' => true,
                'email_verified_at' => now(),
            ]);

            if ($user->role === User::ROLE_DOCTOR) {
                $doctor = Doctor::where('user_id', $user->id)->first() ?? new Doctor();

                $doctor->fill([
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'specialization' => $doctor->specialization ?: 'Doctor',
                ])->save();
            }
        }
    }
}
