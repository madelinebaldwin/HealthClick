<section class="profile-section">
    <div class="profile-section-header">
        <h2>Delete Account</h2>
        <p>Once your account is deleted, your account data will be permanently removed.</p>
    </div>

    <details class="delete-confirmation" @if ($errors->userDeletion->isNotEmpty()) open @endif>
        <summary class="danger-action">Delete Account</summary>

        <form method="POST" action="{{ route('profile.destroy') }}" class="profile-form delete-form">
            @csrf
            @method('delete')

            <p class="warning-text">
                Enter your password to confirm you want to permanently delete your account.
            </p>

            <div class="form-group">
                <label for="delete_password">Password</label>
                <div class="password-field">
                    <input
                        id="delete_password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                    >
                    <x-password-toggle target="delete_password" />
                </div>
                @foreach ($errors->userDeletion->get('password') as $message)
                    <p class="form-error">{{ $message }}</p>
                @endforeach
            </div>

            <button type="submit" class="danger-submit">Permanently Delete Account</button>
        </form>
    </details>
</section>
