<?php

namespace App\Models;

use App\Notifications\EmailVerificationOtpNotification;
use App\Notifications\ResetPasswordNotification;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'is_active', 'email_verification_otp', 'email_verification_otp_expires_at'])]
#[Hidden(['password', 'remember_token', 'email_verification_otp'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_PATIENT = 'patient';
    public const ROLE_DOCTOR = 'doctor';
    public const ROLE_STAFF = 'staff';
    public const ROLE_ADMIN = 'admin';

    public const ADMIN_EMAIL = 'healthclickph@gmail.com';

    public const ROLES = [
        self::ROLE_PATIENT,
        self::ROLE_DOCTOR,
        self::ROLE_STAFF,
        self::ROLE_ADMIN,
    ];

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'admin.dashboard',
            self::ROLE_DOCTOR => 'doctor.dashboard',
            self::ROLE_STAFF => 'staff.dashboard',
            default => 'patient.dashboard',
        };
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'email_verification_otp_expires_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function doctor()
    {
        return $this->hasOne(Doctor::class);
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    public function sendEmailVerificationNotification(): void
    {
        $code = (string) random_int(100000, 999999);

        $this->forceFill([
            'email_verification_otp' => Hash::make($code),
            'email_verification_otp_expires_at' => now()->addMinutes(10),
        ])->save();

        $this->notify(new EmailVerificationOtpNotification($code));
    }
}
