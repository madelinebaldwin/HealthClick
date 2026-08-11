<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    public const DATE_DISPLAY_FORMAT = 'F d, Y';
    public const TIME_DISPLAY_FORMAT = 'h:i A';

    public const AVAILABLE_TIMES = [
        '08:00 AM',
        '08:30 AM',
        '09:00 AM',
        '09:30 AM',
        '10:00 AM',
        '10:30 AM',
        '11:00 AM',
        '11:30 AM',
        '01:00 PM',
        '01:30 PM',
        '02:00 PM',
        '02:30 PM',
        '03:00 PM',
        '03:30 PM',
        '04:00 PM',
        '04:30 PM',
        '05:00 PM',
    ];

    protected $fillable = [
        'user_id',
        'doctor_id',
        'first_name',
        'middle_name',
        'last_name',
        'phone',
        'email',
        'date',
        'time',
        'remarks',
        'status',
    ];

    protected $appends = [
        'formatted_date',
        'formatted_time',
        'formatted_schedule',
    ];

    public static function displayDate(mixed $date): string
    {
        return Carbon::parse($date)->format(self::DATE_DISPLAY_FORMAT);
    }

    public static function displayTime(mixed $time): string
    {
        return Carbon::parse($time)->format(self::TIME_DISPLAY_FORMAT);
    }

    public function getFormattedDateAttribute(): string
    {
        return self::displayDate($this->date);
    }

    public function getFormattedTimeAttribute(): string
    {
        return self::displayTime($this->time);
    }

    public function getFormattedScheduleAttribute(): string
    {
        return "{$this->formatted_date} at {$this->formatted_time}";
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
    
}
