@extends('layouts.app')


@section('content')
    <h1>System Activity Logs</h1>

    <div class="box">
        <h3>Recent Activity</h3>
        <p>
            Recent account and appointment activity.
        </p>

        <div class="activity-list">
            @forelse ($systemActivities as $activity)
                <div class="activity-item">
                    <strong>{{ $activity['type'] }}</strong>
                    <span>{{ $activity['details'] }}</span>
                    <small>{{ $activity['date']?->format('M d, Y h:i A') ?? 'No date recorded' }}</small>
                </div>
            @empty
                <p>No system activity recorded yet.</p>
            @endforelse
        </div>
    </div>

    <script>
        setTimeout(() => {
            window.location.reload();
        }, 30000);
    </script>
@endsection
