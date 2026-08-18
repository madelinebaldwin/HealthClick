@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/appointment-booking.css') }}">
@endpush

@section('content')
    <div class="container">
        <div class="planner-layout">
            <div class="box">
                <h1>Confirmation</h1>
                <p>Please review your appointment details before submitting.</p>

                <div class="summary">
                    <table>
                        <tr><th colspan="2">Patient Information</th></tr>
                        <tr><td>First Name</td><td>{{ $personal['first_name'] }}</td></tr>
                        <tr><td>Middle Name</td><td>{{ $personal['middle_name'] ?? '' }}</td></tr>
                        <tr><td>Last Name</td><td>{{ $personal['last_name'] }}</td></tr>
                        <tr><td>Phone Number</td><td>{{ $personal['phone'] }}</td></tr>
                        <tr><td>Email Address</td><td>{{ $personal['email'] }}</td></tr>
                        <tr><td>Remarks</td><td>{{ $personal['remarks'] ?? '' }}</td></tr>
                    </table>

                    <br>

                    <table>
                        <tr><th colspan="2">Appointment Details</th></tr>
                        <tr><td>Doctor</td><td>{{ $selectedDoctor->name }}</td></tr>
                        <tr><td>Specialization</td><td>{{ $selectedDoctor->specialization }}</td></tr>
                        <tr><td>Date</td><td>{{ \App\Models\Appointment::displayDate($schedule['date']) }}</td></tr>
                        <tr><td>Time</td><td>{{ \App\Models\Appointment::displayTime($schedule['time']) }}</td></tr>
                        <tr><td>Status</td><td>Automatically Approved</td></tr>
                    </table>
                </div>

                <form method="POST" action="{{ route('appointments.confirm') }}">
                    @csrf
                    <div class="appointment-detail-actions align-right">
                        <a class="secondary-action" href="{{ route('appointments.step4') }}">Back</a>
                        <button type="submit" class="primary-action">Confirm Appointment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
