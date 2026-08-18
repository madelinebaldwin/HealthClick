    @php
        $manageableRoles = [\App\Models\User::ROLE_DOCTOR, \App\Models\User::ROLE_STAFF];
    @endphp

    <form method="POST" action="{{ route('admin.users.store') }}" class="account-form admin-account-form"
        enctype="multipart/form-data">
        @csrf

        <label>
            Name
            <input type="text" name="name" value="{{ old('name') }}" required>
        </label>

        <label>
            Email
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>

        <label>
            Role

            <select name="role" required>
                @foreach ($staffAccountRoles as $role)
                    <option value="{{ $role }}" @selected(old('role') === $role)>
                        {{ ucfirst($role) }}
                    </option>
                @endforeach
            </select>
        </label>

        <label>
            Specialization
            <input type="text" name="specialization" value="{{ old('specialization') }}"
                placeholder="Required for doctors">
        </label>

        <div class="password-section">
            <div class="password-input-group">
                <label for="password">Password</label>
                <div class="password-field">
                    <input id="password" type="password" name="password" autocomplete="new-password" minlength="8"
                        aria-describedby="password-rules" required>
                    <x-password-toggle target="password" />
                </div>
            </div>

            <div class="password-input-group">
                <label for="password_confirmation">Confirm Password</label>
                <div class="password-field">
                    <input id="password_confirmation" type="password" name="password_confirmation"
                        autocomplete="new-password" minlength="8" required>
                    <x-password-toggle target="password_confirmation" />
                </div>
            </div>

            <x-password-rules />
        </div>

        <div class="admin-create-footer">
            <label class="admin-photo-field">
                Doctor Photo
                <input type="file" name="doctor_image" accept="image/png,image/jpeg,image/webp">
                <small>Required for doctor accounts. </small>
            </label>

            <button type="submit">Create Account</button>
        </div>
    </form>

    <div class="table-wrap">
        <table class="users-table user-records-table">
            <colgroup>
                <col class="user-name-column">
                <col class="user-email-column">
                <col class="user-role-column">
                <col class="user-profile-column">
                <col class="user-photo-column">
                <col class="user-actions-column">
            </colgroup>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Doctor Profile</th>
                    <th>Doctor Photo</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $user)
                    @php
                        $userFormId = "user-form-{$user->id}";
                        $canDeleteUser = in_array($user->role, $manageableRoles, true) && !$user->is(auth()->user());
                    @endphp

                    <tr>
                        <td>
                            <input type="text" name="name"
                                value="{{ old('users.' . $user->id . '.name', $user->name) }}"
                                form="{{ $userFormId }}" required>
                        </td>

                        <td>
                            <input type="email" name="email"
                                value="{{ old('users.' . $user->id . '.email', $user->email) }}"
                                form="{{ $userFormId }}" required>
                        </td>

                        <td>
                            <select name="role" form="{{ $userFormId }}">
                                @foreach ($staffAccountRoles as $role)
                                    <option value="{{ $role }}" @selected($user->role === $role)>
                                        {{ ucfirst($role) }}
                                    </option>
                                @endforeach
                            </select>
                        </td>

                        <td>
                            <div class="stacked-fields">
                                <input type="text" name="specialization"
                                    value="{{ old('users.' . $user->id . '.specialization', $user->doctor?->specialization) }}"
                                    form="{{ $userFormId }}" placeholder="Specialization for doctors">
                            </div>
                        </td>

                        <td class="doctor-photo-cell">
                            @if ($user->doctor?->image_url)
                                <img class="admin-doctor-thumbnail" src="{{ $user->doctor->image_url }}" alt="{{ $user->name }}">
                            @endif
                            <input type="file" name="doctor_image" accept="image/png,image/jpeg,image/webp"
                                form="{{ $userFormId }}" aria-label="Update doctor photo for {{ $user->name }}">
                        </td>

                        <td class="user-actions-cell">
                            <div class="account-actions">
                                <form method="POST" action="{{ route('admin.users.update', $user) }}" enctype="multipart/form-data"
                                    id="{{ $userFormId }}">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit">Save</button>
                                </form>

                                @if ($canDeleteUser)
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="danger-action">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No doctor or staff records yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
