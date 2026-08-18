@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/appointment-booking.css') }}">
@endpush

@section('content')
    <div class="container">
        <div class="planner-layout">
            <div class="box">
                <h1>Date & Time</h1>
                <p class="appointment-current-time">Current time: {{ now()->timezone(config('app.timezone'))->format('F d, Y, h:i A') }} ({{ config('app.timezone') }})</p>

                <form method="POST" action="{{ route('appointments.step3.store') }}">
                    @csrf

                    <div class="planner-calendar appointment-calendar">
                        <div class="planner-month">
                            <a href="{{ route('appointments.step3', ['month' => $calendarMonth->copy()->subMonth()->toDateString()]) }}"
                                class="calendar-nav @if ($calendarMonth->copy()->subMonth()->endOfMonth()->isBefore($today)) disabled @endif" aria-label="Previous month">&lsaquo;</a>
                            <strong>{{ $calendarMonth->format('F Y') }}</strong>
                            <a href="{{ route('appointments.step3', ['month' => $calendarMonth->copy()->addMonth()->toDateString()]) }}" class="calendar-nav" aria-label="Next month">&rsaquo;</a>
                        </div>

                        <div class="planner-weekdays">
                            @foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $weekday)
                                <span>{{ $weekday }}</span>
                            @endforeach
                        </div>

                        <div class="planner-grid">
                            @for ($blank = 0; $blank < $calendarMonth->dayOfWeek; $blank++)
                                <span class="planner-day planner-day-empty"></span>
                            @endfor

                            @foreach ($calendarDates as $calendarDate)
                                @if ($calendarDate->isBefore($today))
                                    <span class="planner-day disabled">{{ $calendarDate->day }}</span>
                                @else
                                    <a href="{{ route('appointments.step3', ['date' => $calendarDate->toDateString(), 'month' => $calendarMonth->toDateString()]) }}"
                                        class="planner-day @if ($selectedCalendarDate && $calendarDate->isSameDay($selectedCalendarDate)) active @endif @if ($calendarDate->isToday()) today @endif">
                                        {{ $calendarDate->day }}
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="planner-editor appointment-time-panel">
                        <h4>{{ $selectedCalendarDate ? $selectedCalendarDate->format('F d, Y') : 'Select a Date' }}</h4>
                        <input type="hidden" name="date" value="{{ old('date', $selectedDate) }}">

                        <div class="slot-list appointment-slot-list">
                            @forelse ($availableTimes as $time)
                                <label class="slot-row appointment-slot-row">
                                    <span>
                                        <input type="radio" name="time" value="{{ $time }}" @checked(old('time') === $time)>
                                        {{ $time }}
                                    </span>
                                    <small>Available</small>
                                </label>
                            @empty
                                <p>Select a date with open doctor availability.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="appointment-detail-actions align-right">
                        <a class="secondary-action" href="{{ route('appointments.step2') }}">Back</a>
                        <button type="submit" class="primary-action">Next</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
