@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>
            Patient Information
        </h2>

        <div class="box">

            <p>
                <strong>Patient:</strong>
                {{ $appointment->user?->name ?? 'Unknown patient' }}
            </p>

            <p>
                <strong>Email:</strong>
                {{ $appointment->user?->email ?? 'No email recorded' }}
            </p>

            <p>
                <strong>Doctor:</strong>
                {{ $appointment->doctor?->name ?? 'Unknown doctor' }}
            </p>

            <p>
                <strong>Date:</strong>
                {{ $appointment->formatted_date }}
            </p>

            <p>
                <strong>Time:</strong>
                {{ $appointment->formatted_time }}
            </p>

            <p>
                <strong>Status:</strong>
                {{ $appointment->status }}
            </p>

            <p>
                <strong>Remarks:</strong>
                {{ $appointment->remarks ?: 'No remarks recorded.' }}
            </p>

            <div class="appointment-detail-actions">
                <a class="secondary-action" href="{{ route('doctor.dashboard') }}">Back</a>

                @if ($appointment->status !== 'Completed')
                    <form method="POST" action="{{ route('doctor.appointment.complete', $appointment) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="primary-action">Mark Consultation Completed</button>
                    </form>
                @else
                    <p class="muted-text">Consultation completed.</p>
                @endif
            </div>

        </div>

    </div>
@endsection
