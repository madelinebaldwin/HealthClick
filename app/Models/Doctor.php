<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{

    protected $fillable = [

        'user_id',

        'name',

        'specialization',

        'image',

    ];



    public function user()
    {
        return $this->belongsTo(User::class);
    }



    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function scheduleSlots()
    {
        return $this->hasMany(DoctorScheduleSlot::class);
    }

    public function scopeRegisteredDoctorUser($query)
    {
        return $query->whereHas('user', fn($userQuery) => $userQuery->where('role', User::ROLE_DOCTOR));
    }

    public function scopeActiveRegisteredDoctorUser($query)
    {
        return $query->registeredDoctorUser()
            ->whereHas('user', fn($userQuery) => $userQuery->where('is_active', true));
    }

    public function getImageUrlAttribute(): ?string
    {
        if ($this->image) {
            return str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')
                ? $this->image
                : asset('storage/' . $this->image);
        }

        $name = strtolower(trim(preg_replace('/^dr\.?\s+/i', '', $this->name)));

        return [
            'maria pardo' => 'https://as2.ftcdn.net/v2/jpg/11/64/08/77/1000_F_1164087720_GAEjgFFF4MD3T1SwtcZVHdLZV2A9Cldb.webp',
            'leonora sacdalan' => 'https://t3.ftcdn.net/jpg/11/64/08/74/240_F_1164087499_TATOd1mldEH66BGVrdvBASb9crLXReQc.jpg',
            'teresa de castro' => 'https://as2.ftcdn.net/v2/jpg/11/64/08/75/1000_F_1164087522_jmaVqp81zWzUc2K88ZjaPNtRLr9PAo2k.webp',
        ][$name] ?? null;
    }
}
