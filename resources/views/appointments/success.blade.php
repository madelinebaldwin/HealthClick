@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/appointment-booking.css') }}">
@endpush

@section('content')
    <div class="container">
        <div class="box success-box">
            <h1>Appointment Submitted Successfully!</h1>
            <p>Thank you for booking your appointment with HealthClick.</p>
            <p>Your appointment is approved and confirmed automatically. You can view the confirmed schedule from your dashboard.</p>
        </div>
    </div>
@endsection
