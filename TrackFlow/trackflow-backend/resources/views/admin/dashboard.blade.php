@extends('admin.layouts.app')

@section('title', 'Dashboard - TrackFlow Admin')
@section('page-title', 'Dashboard')

@section('content')
    <!-- Stats Cards -->
    <div class="row">
        <div class="col-md-3">
            <div class="card" style="
                border: 1px solid #E5E7EB;
                border-radius: 2px;
                background: #FFFFFF;
            ">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label" style="color: #6B7280; font-size: 0.875rem;">Total Users</div>
                            <div class="stat-value" style="color: #1F2937; font-size: 1.5rem; font-weight: 600;">{{ $totalUsers }}</div>
                        </div>
                        <div style="font-size: 48px; color: #2F6FED;">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card" style="
                border: 1px solid #E5E7EB;
                border-radius: 2px;
                background: #FFFFFF;
            ">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label" style="color: #6B7280; font-size: 0.875rem;">Active Today</div>
                            <div class="stat-value" style="color: #1F2937; font-size: 1.5rem; font-weight: 600;">{{ $activeUsersToday }}</div>
                        </div>
                        <div style="font-size: 48px; color: #2F6FED;">
                            <i class="bi bi-activity"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card" style="
                border: 1px solid #E5E7EB;
                border-radius: 2px;
                background: #FFFFFF;
            ">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label" style="color: #6B7280; font-size: 0.875rem;">Total Pages</div>
                            <div class="stat-value" style="color: #1F2937; font-size: 1.5rem; font-weight: 600;">{{ number_format($totalPages) }}</div>
                        </div>
                        <div style="font-size: 48px; color: #2F6FED;">
                            <i class="bi bi-file-text"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card" style="
                border: 1px solid #E5E7EB;
                border-radius: 2px;
                background: #FFFFFF;
            ">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label" style="color: #6B7280; font-size: 0.875rem;">Total Time</div>
                            <div class="stat-value" style="color: #1F2937; font-size: 1.5rem; font-weight: 600;">{{ gmdate('H:i', $totalTimeSpent) }}</div>
                        </div>
                        <div style="font-size: 48px; color: #2F6FED;">
                            <i class="bi bi-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Chart and Top Users -->
    <div class="row mt-4">
        {{-- <div class="col-md-8">
            <div class="card" style="
                border: 1px solid #E5E7EB;
                border-radius: 2px;
                background: #FFFFFF;
            ">
                <div class="card-header" style="
                    border-bottom: 1px solid #E5E7EB;
                    border-radius: 2px 2px 0 0;
                    background: #FFFFFF;
                    padding: 1rem 1.25rem;
                ">
                    <h5 class="mb-0 fw-semibold" style="color: #1F2937;">
                        <i class="bi bi-graph-up me-2"></i>Activity Last 7 Days
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="activityChart" height="100"></canvas>
                </div>
            </div>
        </div> --}}
        
        <div class="col-lg-12">
            <div class="card" style="
                border: 1px solid #E5E7EB;
                border-radius: 2px;
                background: #FFFFFF;
            ">
                <div class="card-header" style="
                    border-bottom: 1px solid #E5E7EB;
                    border-radius: 2px 2px 0 0;
                    background: #FFFFFF;
                    padding: 1rem 1.25rem;
                ">
                    <h5 class="mb-0 fw-semibold" style="color: #1F2937;">
                        <i class="bi bi-trophy me-2"></i>Top Users
                    </h5>
                </div>
                <div class="card-body">
                    @foreach($topUsers as $user)
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3" style="
                            border-bottom: 1px solid #E5E7EB;
                        ">
                            <div>
                                <div class="fw-semibold" style="color: #1F2937;">{{ $user->name }}</div>
                                <small style="color: #6B7280;">{{ $user->email }}</small>
                            </div>
                            <span class="badge rounded" style="
                                background-color: #F7F9FC;
                                color: #6B7280;
                                border-radius: 2px;
                                padding: 0.35rem 0.75rem;
                                font-weight: 500;
                            ">
                                {{ gmdate('H:i', $user->page_tracks_sum_time_spent ?? 0) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Activity -->
    <div class="card mt-4" style="
        border: 1px solid #E5E7EB;
        border-radius: 2px;
        background: #FFFFFF;
    ">
        <div class="card-header d-flex justify-content-between align-items-center" style="
            border-bottom: 1px solid #E5E7EB;
            border-radius: 2px 2px 0 0;
            background: #FFFFFF;
            padding: 1rem 1.25rem;
        ">
            <h5 class="mb-0 fw-semibold" style="color: #1F2937;">
                <i class="bi bi-clock-history me-2"></i>Recent Activity
            </h5>
            <a href="{{ route('admin.users.index') }}" class="btn" style="
                background-color: #F7F9FC;
                color: #6B7280;
                border: 1px solid #E5E7EB;
                border-radius: 2px;
                padding: 0.375rem 0.75rem;
                font-weight: 500;
                font-size: 0.875rem;
            ">
                View All Users
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr style="border-bottom: 1px solid #E5E7EB !important;">
                            <th class="py-3" style="color: #6B7280; font-weight: 600; border: none;">User</th>
                            <th class="py-3" style="color: #6B7280; font-weight: 600; border: none;">Page Title</th>
                            <th class="py-3" style="color: #6B7280; font-weight: 600; border: none;">URL</th>
                            <th class="py-3" style="color: #6B7280; font-weight: 600; border: none;">Time Spent</th>
                            <th class="py-3" style="color: #6B7280; font-weight: 600; border: none;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentActivity as $activity)
                            <tr style="border-bottom: 1px solid #E5E7EB !important;">
                                <td class="py-3">
                                    <a href="{{ route('admin.users.show', $activity->user_id) }}" style="
                                        color: #2F6FED;
                                        text-decoration: none;
                                        font-weight: 500;
                                    ">
                                        {{ $activity->user->name }}
                                    </a>
                                </td>
                                <td class="py-3" style="color: #1F2937;">{{ Str::limit($activity->page_title, 40) }}</td>
                                <td class="py-3">
                                    <small style="color: #6B7280;">{{ Str::limit($activity->page_url, 50) }}</small>
                                </td>
                                <td class="py-3">
                                    <span class="badge rounded" style="
                                        background-color: #F7F9FC;
                                        color: #6B7280;
                                        border-radius: 2px;
                                        padding: 0.25rem 0.5rem;
                                        font-weight: 500;
                                    ">{{ gmdate('i:s', $activity->time_spent) }}</span>
                                </td>
                                <td class="py-3" style="color: #6B7280;">{{ $activity->created_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Chart functionality remains the same - only colors need to be updated if used
    const ctx = document.getElementById('activityChart')?.getContext('2d');
    if (ctx) {
        const chartData = @json($dailyStats);
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.map(item => item.date),
                datasets: [
                    {
                        label: 'Pages Tracked',
                        data: chartData.map(item => item.total_pages),
                        borderColor: '#2F6FED',
                        backgroundColor: 'rgba(47, 111, 237, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Time (minutes)',
                        data: chartData.map(item => Math.round(item.total_time / 60)),
                        borderColor: '#1F2937',
                        backgroundColor: 'rgba(31, 41, 55, 0.1)',
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#E5E7EB'
                        }
                    },
                    x: {
                        grid: {
                            color: '#E5E7EB'
                        }
                    }
                }
            }
        });
    }
</script>
@endpush