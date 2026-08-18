@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/appointment-booking.css') }}">
@endpush

@section('content')
    <div class="container">
        <div class="planner-layout">
            <div class="box">
                <h1>Pre-Appointment Terms</h1>
                <p>Please read before booking your appointment.</p>

                <form method="POST" data-autosave="appointment-step1" action="{{ route('appointments.step1.store') }}">
                    @csrf

                    <ul>
                        <li>Provide correct and updated information.</li>
                        <li>Choose your preferred schedule.</li>
                        <li>Your appointment is confirmed only after notification.</li>
                        <li>Reschedule early if you cannot attend.</li>
                        <li>Please arrive 15 minutes before your appointment.</li>
                        <li>Late arrivals may require rescheduling.</li>
                        <li>Doctor schedules may change.</li>
                        <li>Your information is kept private.</li>
                    </ul>

                    <label class="check">
                        <input type="checkbox" name="agree" value="1">
                        I have read and accept the pre-appointment terms
                    </label>

                    <div class="appointment-detail-actions align-right">
                        <a class="secondary-action" href="{{ route('patient.dashboard') }}">Back</a>
                        <button type="submit" class="primary-action">Next</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('styles')
    <script src="{{ asset('js/form-autosave.js') }}"></script>
    @endpush
@endsection
