@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/appointment-booking.css') }}">
@endpush

@section('content')
    @php
        $registeredName = trim(auth()->user()->name ?? '');
        $nameParts = $registeredName === '' ? [] : preg_split('/\s+/', $registeredName);
        $firstName = $nameParts[0] ?? '';
        $lastName = count($nameParts) > 1 ? array_pop($nameParts) : '';
        $middleName = count($nameParts) > 1 ? implode(' ', array_slice($nameParts, 1)) : '';
        $savedPersonal = session('appointment.personal', []);
    @endphp

    <div class="container">
        <div class="planner-layout">
            <div class="box">
                <h1>Personal Information</h1>
                <p>Your registered name and email have been filled in from your signed-in HealthClick account.</p>

                @if ($errors->any())
                    <div class="form-errors">
                        <p>Please check the information below and try again.</p>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('appointments.step2.store') }}" data-autosave="appointment-step2">
                    @csrf

                    <label>First Name</label>
                    <input type="text" name="first_name" value="{{ old('first_name', $savedPersonal['first_name'] ?? $firstName) }}" autocomplete="given-name"
                        class="@error('first_name') is-invalid @enderror" required>

                    <label>Middle Name</label>
                    <input type="text" name="middle_name" value="{{ old('middle_name', $savedPersonal['middle_name'] ?? $middleName) }}"
                        autocomplete="additional-name" class="@error('middle_name') is-invalid @enderror">

                    <label>Last Name</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $savedPersonal['last_name'] ?? $lastName) }}"
                        autocomplete="family-name" class="@error('last_name') is-invalid @enderror" required>

                    <label>Phone Number</label>
                    <input type="tel" name="phone" inputmode="numeric" autocomplete="tel" pattern="09[0-9]{9}"
                        title="Enter an 11-digit Philippine mobile number beginning with 09"
                        class="@error('phone') is-invalid @enderror" value="{{ old('phone', $savedPersonal['phone'] ?? '') }}"
                        placeholder="09123456789" maxlength="11" required>

                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $savedPersonal['email'] ?? auth()->user()->email) }}"
                        autocomplete="email" class="@error('email') is-invalid @enderror" required>

                    <label>Remarks</label>
                    <textarea name="remarks" class="@error('remarks') is-invalid @enderror" rows="4">{{ old('remarks', $savedPersonal['remarks'] ?? '') }}</textarea>

                    <div class="appointment-detail-actions align-right">
                        <a class="secondary-action" href="{{ route('appointments.step1') }}">Back</a>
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
