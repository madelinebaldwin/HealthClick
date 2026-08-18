@php
    $statusLabels = [
        'Rejected' => 'Reschedule',
    ];
@endphp

<div class="table-wrap">
    <table class="users-table appointment-table">
        <thead>
            <tr>
                @if ($showPatient ?? false)
                    <th>Patient</th>
                @endif

                @if ($showPatientEmail ?? false)
                    <th>Email</th>
                @endif

                @if ($showDoctor ?? false)
                    <th>Doctor</th>
                    <th>Doctor Email</th>
                @endif

                <th class="date-cell">Date</th>
                <th class="time-cell">Time</th>
                <th class="status-cell">Status</th>

                @if ($showActions ?? false)
                    <th>Action</th>
                @endif

                @if ($showPatientActions ?? false)
                    <th>Manage</th>
                @endif

                @if ($showStaffActions ?? false)
                    <th>Manage</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse ($appointments as $appointment)
                <tr>
                    @if ($showPatient ?? false)
                        <td>{{ $appointment->user?->name ?? 'Unknown patient' }}</td>
                    @endif

                    @if ($showPatientEmail ?? false)
                        <td>{{ $appointment->user?->email ?? 'No email recorded' }}</td>
                    @endif

                    @if ($showDoctor ?? false)
                        <td>{{ $appointment->doctor?->name ?? 'Unknown doctor' }}</td>
                        <td>{{ $appointment->doctor?->user?->email ?? 'No email recorded' }}</td>
                    @endif

                    <td class="date-cell">{{ $appointment->formatted_date }}</td>
                    <td class="time-cell">{{ $appointment->formatted_time }}</td>
                    <td class="status-cell">
                        <span class="status-pill status-{{ strtolower($appointment->status) }}">
                            {{ $statusLabels[$appointment->status] ?? $appointment->status }}
                        </span>
                    </td>

                    @if ($showActions ?? false)
                        <td class="action-cell">
                            <form method="POST" action="{{ route('doctor.appointments.status.update', $appointment) }}" class="table-status-form">
                                @csrf
                                @method('PATCH')

                                <select name="status" aria-label="Appointment status">
                                    @foreach (['Rejected'] as $status)
                                        <option value="{{ $status }}" @selected($appointment->status === $status)>
                                            {{ $statusLabels[$status] ?? $status }}
                                        </option>
                                    @endforeach
                                </select>

                                <button type="submit">Save</button>
                            </form>
                        </td>
                    @endif

                    @if ($showPatientActions ?? false)
                        <td class="action-cell">
                            @if ($appointment->status === 'Cancelled')
                                <span class="muted-text">Cancelled</span>
                            @else
                                <div class="patient-actions">
                                    <form method="POST" action="{{ route('appointments.reschedule', $appointment) }}" class="reschedule-form"
                                        data-times-url="{{ route('appointments.reschedule-times', $appointment) }}">
                                        @csrf
                                        @method('PATCH')

                                        <input type="date" name="date" value="{{ $appointment->date }}" min="{{ now()->toDateString() }}" required>

                                        <select name="time" aria-label="Available appointment time" required disabled>
                                            <option value="">Loading available times…</option>
                                        </select>

                                        <button type="submit">Reschedule</button>
                                    </form>

                                    <form method="POST" action="{{ route('appointments.cancel', $appointment) }}" onsubmit="return confirm('Are you sure you want to cancel this appointment?');">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="danger-button">Cancel</button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    @endif

                    @if ($showStaffActions ?? false)
                        <td class="action-cell">
                            <div class="patient-actions">
                                <form method="POST" action="{{ route('staff.appointments.status.update', $appointment) }}" class="table-status-form">
                                    @csrf
                                    @method('PATCH')

                                    <select name="status" aria-label="Appointment status">
                                        @foreach (['Rejected', 'Cancelled', 'Checked-In', 'Completed'] as $status)
                                            <option value="{{ $status }}" @selected($appointment->status === $status)>
                                                {{ $statusLabels[$status] ?? $status }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <button type="submit">Save</button>
                                </form>

                            </div>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
            <td colspan="{{ (($showPatient ?? false) ? 1 : 0) + (($showPatientEmail ?? false) ? 1 : 0) + (($showDoctor ?? false) ? 2 : 0) + (($showActions ?? false) ? 1 : 0) + (($showPatientActions ?? false) ? 1 : 0) + (($showStaffActions ?? false) ? 1 : 0) + 3 }}">
                        {{ $emptyMessage ?? 'No appointment records yet.' }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
