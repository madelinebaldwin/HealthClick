@extends('layouts.app')

@section('content')
<div class="profile-page">
    <div class="profile-header">
        <div class="profile-title">
            <span class="profile-eyebrow">Account settings</span>
            <h1>Profile</h1>
            <p>Manage your account details, password, and access.</p>
        </div>

        <div class="profile-summary">
            <div class="profile-avatar" aria-hidden="true">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>

            <div class="profile-summary-text">
                <strong>{{ $user->name }}</strong>
                <span>{{ $user->email }}</span>
            </div>
        </div>
    </div>

    <div class="profile-grid">
        <div class="profile-card">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="profile-card">
            @include('profile.partials.update-password-form')
        </div>
    </div>
</div>
@endsection
