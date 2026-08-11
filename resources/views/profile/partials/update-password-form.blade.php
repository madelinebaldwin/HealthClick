<section class="profile-section">
    <div class="profile-section-header">
        <h2>Update Password</h2>
        <p>Use a strong password to keep your account secure.</p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="profile-form">
        @csrf
        @method('put')

        <div class="form-group">
            <label for="update_password_current_password">Current Password</label>
            <div class="password-field">
                <input
                    id="update_password_current_password"
                    name="current_password"
                    type="password"
                    autocomplete="current-password"
                    required
                >
                <x-password-toggle target="update_password_current_password" />
            </div>
            @foreach ($errors->updatePassword->get('current_password') as $message)
                <p class="form-error">{{ $message }}</p>
            @endforeach
        </div>

        <div class="form-group">
            <label for="update_password_password">New Password</label>
            <div class="password-field">
                <input
                    id="update_password_password"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                    minlength="8"
                    aria-describedby="update-password-rules"
                    required
                >
                <x-password-toggle target="update_password_password" />
            </div>
            <x-password-rules id="update-password-rules" />
            @foreach ($errors->updatePassword->get('password') as $message)
                <p class="form-error">{{ $message }}</p>
            @endforeach
        </div>

        <div class="form-group">
            <label for="update_password_password_confirmation">Confirm Password</label>
            <div class="password-field">
                <input
                    id="update_password_password_confirmation"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >
                <x-password-toggle target="update_password_password_confirmation" />
            </div>
            @foreach ($errors->updatePassword->get('password_confirmation') as $message)
                <p class="form-error">{{ $message }}</p>
            @endforeach
        </div>

        <div class="form-actions">
            <button type="submit" class="primary-action">Save Password</button>

            @if (session('status') === 'password-updated')
                <p class="form-success">Password saved.</p>
            @endif
        </div>
    </form>
</section>
