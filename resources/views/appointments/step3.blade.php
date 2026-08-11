<!DOCTYPE html>

<html>

<head>

    <title>Date & Time</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="stylesheet" href="{{ asset('css/appointment-booking.css') }}">

</head>

<body>

    <div class="wrapper">

        <header>

            <h2>HEALTHCLICK</h2>

        </header>

        <div class="content">

            <!-- LEFT MENU -->

            <div class="sidebar">

                <h3>Book Your Consultation</h3>

                <div class="step">
                    <span>1</span>
                    Pre-Appointment Terms
                </div>

                <div class="step">
                    <span>2</span>
                    Personal Information
                </div>

                <div class="step active">
                    <span>3</span>
                    Date & Time
                </div>

                <div class="step">
                    <span>4</span>
                    Doctor & Consultation
                </div>

                <div class="step">
                    <span>5</span>
                    Confirmation
                </div>

            </div>



            <!-- RIGHT -->

            <div class="main">

                <h1>Date & Time</h1>
                <p class="appointment-current-time">Current time:
                    {{ now()->timezone(config('app.timezone'))->format('F d, Y, h:i A') }}
                    ({{ config('app.timezone') }})</p>

                <form method="POST" action="{{ route('appointments.step3.store') }}">

                    @csrf

                    <div class="schedule">

                        <div class="planner-calendar appointment-calendar">

                            <div class="planner-month">
                                <a href="{{ route('appointments.step3', ['month' => $calendarMonth->copy()->subMonth()->toDateString()]) }}"
                                    class="calendar-nav @if ($calendarMonth->copy()->subMonth()->endOfMonth()->isBefore($today)) disabled @endif"
                                    aria-label="Previous month">
                                    &lsaquo;
                                </a>

                                <strong>{{ $calendarMonth->format('F Y') }}</strong>

                                <a href="{{ route('appointments.step3', ['month' => $calendarMonth->copy()->addMonth()->toDateString()]) }}"
                                    class="calendar-nav" aria-label="Next month">
                                    &rsaquo;
                                </a>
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



                        <div class="times">

                            <div class="planner-editor appointment-time-panel">

                                <h4>
                                    {{ $selectedCalendarDate ? $selectedCalendarDate->format('F d, Y') : 'Select a Date' }}
                                </h4>

                                <input type="hidden" name="date" value="{{ old('date', $selectedDate) }}">

                                <div class="slot-list appointment-slot-list">

                                    @forelse ($availableTimes as $time)
                                        <label class="slot-row appointment-slot-row">
                                            <span>
                                                <input type="radio" name="time" value="{{ $time }}"
                                                    @checked(old('time') === $time)>
                                                {{ $time }}
                                            </span>

                                            <small>Available</small>
                                        </label>
                                    @empty
                                        <p>
                                            Select a date with open doctor availability.
                                        </p>
                                    @endforelse

                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="buttons">

                        <a href="{{ route('appointments.step2') }}">

                            <button type="button">

                                Back

                            </button>

                        </a>

                        <button type="submit">

                            Next

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</body>

</html>
