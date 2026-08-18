@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/appointment-booking.css') }}">
@endpush

@section('content')
    <div class="container">
        <div class="planner-layout">
            <div class="box">
                <h1>Doctor & Consultation</h1>
                <p>Select a doctor available for your chosen schedule.</p>

                <form method="POST" action="{{ route('appointments.step4.store') }}">
                    @csrf

                    <div class="doctor-grid">
                        @forelse($doctors as $doctor)
                            <label class="doctor-card">
                                <input type="radio" name="doctor_id" value="{{ $doctor->id }}" @checked(old('doctor_id', session('appointment.doctor.doctor_id')) == $doctor->id)>

                                @if ($doctor->image_url)
                                    <img class="doctor-photo" src="{{ $doctor->image_url }}" alt="{{ $doctor->name }}">
                                @endif

                                <h3>{{ $doctor->name }}</h3>
                                <p>{{ $doctor->specialization }}</p>
                                <p class="doctor-email">{{ $doctor->user?->email ?? 'Email unavailable' }}</p>
                            </label>
                        @empty
                            <p>No doctors are available for the selected date and time. Please go back and choose another slot.</p>
                        @endforelse
                    </div>

                    <div class="appointment-detail-actions align-right">
                        <a class="secondary-action" href="{{ route('appointments.step3') }}">Back</a>
                        <button type="submit" class="primary-action">Next</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
