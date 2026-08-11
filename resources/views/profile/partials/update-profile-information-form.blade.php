<section class="profile-section">
    <div class="profile-section-header">
        <h2>Profile Information</h2>
        <p>Update your name and email address.</p>
    </div>

    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="POST" action="{{ route('profile.update') }}" class="profile-form">
        @csrf
        @method('patch')

        <div class="form-group">
            <label for="name">Name</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                autocomplete="name"
                required
            >
            @error('name')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                autocomplete="username"
                required
            >
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="profile-note">
                    <span>Your email address is unverified.</span>
                    <button form="send-verification" type="submit" class="link-button">
                        Resend verification email
                    </button>
                </div>

                @if (session('status') === 'verification-link-sent')
                    <p class="form-success">A new verification link has been sent to your email address.</p>
                @endif
            @endif
        </div>

        <div class="form-actions">
            <button type="submit" class="primary-action">Save Profile</button>

            @if (session('status') === 'profile-updated')
                <p class="form-success">Profile saved.</p>
            @endif
        </div>
    </form>
</section>
