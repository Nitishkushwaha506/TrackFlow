@extends('admin.layouts.app')

@section('title', 'Analytics - TrackFlow Admin')
@section('page-title', 'Analytics Dashboard')

@section('content')
    <!-- Period Filter -->
    <div class="card mb-4" style="
        border: 1px solid #E5E7EB;
        border-radius: 2px;
        background: #FFFFFF;
    ">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold" style="color: #1F2937;">
                    <i class="bi bi-calendar-range me-2"></i>Filter Period
                </h5>
                <div class="btn-group">
                    <a href="{{ route('admin.analytics', ['period' => 'today']) }}" 
                       class="btn btn-sm {{ $period == 'today' ? 'active' : '' }}"
                       style="
                            background-color: {{ $period == 'today' ? '#2F6FED' : '#F7F9FC' }};
                            color: {{ $period == 'today' ? 'white' : '#6B7280' }};
                            border: 1px solid #E5E7EB;
                            border-radius: 2px;
                            padding: 0.375rem 1rem;
                            text-decoration: none;
                       ">
                        Today
                    </a>
                    <a href="{{ route('admin.analytics', ['period' => '7days']) }}" 
                       class="btn btn-sm {{ $period == '7days' ? 'active' : '' }}"
                       style="
                            background-color: {{ $period == '7days' ? '#2F6FED' : '#F7F9FC' }};
                            color: {{ $period == '7days' ? 'white' : '#6B7280' }};
                            border: 1px solid #E5E7EB;
                            border-radius: 2px;
                            padding: 0.375rem 1rem;
                            text-decoration: none;
                            margin-left: -1px;
                       ">
                        7 Days
                    </a>
                    <a href="{{ route('admin.analytics', ['period' => '30days']) }}" 
                       class="btn btn-sm {{ $period == '30days' ? 'active' : '' }}"
                       style="
                            background-color: {{ $period == '30days' ? '#2F6FED' : '#F7F9FC' }};
                            color: {{ $period == '30days' ? 'white' : '#6B7280' }};
                            border: 1px solid #E5E7EB;
                            border-radius: 2px;
                            padding: 0.375rem 1rem;
                            text-decoration: none;
                            margin-left: -1px;
                       ">
                        30 Days
                    </a>
                    <a href="{{ route('admin.analytics', ['period' => '90days']) }}" 
                       class="btn btn-sm {{ $period == '90days' ? 'active' : '' }}"
                       style="
                            background-color: {{ $period == '90days' ? '#2F6FED' : '#F7F9FC' }};
                            color: {{ $period == '90days' ? 'white' : '#6B7280' }};
                            border: 1px solid #E5E7EB;
                            border-radius: 2px;
                            padding: 0.375rem 1rem;
                            text-decoration: none;
                            margin-left: -1px;
                       ">
                        90 Days
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card" style="
                border: 1px solid #E5E7EB;
                border-radius: 2px;
                background: #FFFFFF;
            ">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start">
                        <div class="me-3">
                            <div class="rounded d-inline-flex align-items-center justify-content-center p-2" style="
                                background-color: rgba(47, 111, 237, 0.1);
                                border-radius: 2px;
                                width: 48px;
                                height: 48px;
                            ">
                                <i class="bi bi-people" style="font-size: 24px; color: #2F6FED;"></i>
                            </div>
                        </div>
                        <div>
                            <div class="mb-1" style="color: #6B7280; font-size: 0.875rem;">Total Users</div>
                            <div class="h3 mb-0 fw-bold" style="color: #1F2937;">{{ $totalUsers }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card" style="
                border: 1px solid #E5E7EB;
                border-radius: 2px;
                background: #FFFFFF;
            ">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start">
                        <div class="me-3">
                            <div class="rounded d-inline-flex align-items-center justify-content-center p-2" style="
                                background-color: rgba(31, 41, 55, 0.1);
                                border-radius: 2px;
                                width: 48px;
                                height: 48px;
                            ">
                                <i class="bi bi-file-text" style="font-size: 24px; color: #1F2937;"></i>
                            </div>
                        </div>
                        <div>
                            <div class="mb-1" style="color: #6B7280; font-size: 0.875rem;">Pages Tracked</div>
                            <div class="h3 mb-0 fw-bold" style="color: #1F2937;">{{ number_format($totalPages) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card" style="
                border: 1px solid #E5E7EB;
                border-radius: 2px;
                background: #FFFFFF;
            ">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start">
                        <div class="me-3">
                            <div class="rounded d-inline-flex align-items-center justify-content-center p-2" style="
                                background-color: rgba(107, 114, 128, 0.1);
                                border-radius: 2px;
                                width: 48px;
                                height: 48px;
                            ">
                                <i class="bi bi-clock" style="font-size: 24px; color: #6B7280;"></i>
                            </div>
                        </div>
                        <div>
                            <div class="mb-1" style="color: #6B7280; font-size: 0.875rem;">Total Time</div>
                            <div class="h3 mb-0 fw-bold" style="color: #1F2937;">{{ gmdate('H:i', $totalTime) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card" style="
                border: 1px solid #E5E7EB;
                border-radius: 2px;
                background: #FFFFFF;
            ">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start">
                        <div class="me-3">
                            <div class="rounded d-inline-flex align-items-center justify-content-center p-2" style="
                                background-color: rgba(47, 111, 237, 0.1);
                                border-radius: 2px;
                                width: 48px;
                                height: 48px;
                            ">
                                <i class="bi bi-speedometer2" style="font-size: 24px; color: #2F6FED;"></i>
                            </div>
                        </div>
                        <div>
                            <div class="mb-1" style="color: #6B7280; font-size: 0.875rem;">Avg Time/Page</div>
                            <div class="h3 mb-0 fw-bold" style="color: #1F2937;">{{ gmdate('i:s', $avgTime) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Chart Section -->
    <div class="row mb-4">
        <div class="col-lg-8 mb-4">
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
                        <i class="bi bi-graph-up me-2"></i>Activity Trends
                    </h5>
                </div>
                <div class="card-body p-4">
                    <canvas id="trendChart" height="100"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 mb-4">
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
                        <i class="bi bi-trophy me-2"></i>Top Active Users
                    </h5>
                </div>
                <div class="card-body">
                    @if($activeUsers->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($activeUsers as $index => $user)
                                <div class="list-group-item border-0 px-0 py-3 d-flex justify-content-between align-items-center" style="
                                    border-bottom: 1px solid #E5E7EB !important;
                                ">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded d-flex align-items-center justify-content-center me-3" style="
                                            width: 36px;
                                            height: 36px;
                                            background-color: #F7F9FC;
                                            color: #6B7280;
                                            font-weight: 600;
                                            border-radius: 2px;
                                        ">
                                            {{ $index + 1 }}
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-semibold" style="color: #1F2937; font-size: 0.875rem;">{{ $user->name }}</h6>
                                            <small style="color: #6B7280; font-size: 0.75rem;">{{ Str::limit($user->email, 20) }}</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge rounded d-block mb-1" style="
                                            background-color: #F7F9FC;
                                            color: #6B7280;
                                            border-radius: 2px;
                                            padding: 0.25rem 0.5rem;
                                            font-weight: 500;
                                            font-size: 0.75rem;
                                        ">{{ $user->page_tracks_count }} pages</span>
                                        <small style="color: #9CA3AF; font-size: 0.75rem;">
                                            {{ gmdate('H:i:s', $user->page_tracks_sum_time_spent ?? 0) }}
                                        </small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-people display-6 mb-3" style="color: #6B7280;"></i>
                            <p style="color: #6B7280;">No active users in this period</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bottom Row: Hourly Distribution & Top Pages -->
    <div class="row">
        <div class="col-lg-6 mb-4">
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
                        <i class="bi bi-clock-history me-2"></i>Activity by Hour
                    </h5>
                </div>
                <div class="card-body p-4">
                    <canvas id="hourlyChart" height="200"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 mb-4">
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
                        <i class="bi bi-star me-2"></i>Most Visited Pages
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($topPages->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr style="border-bottom: 1px solid #E5E7EB !important;">
                                        <th class="py-3" style="color: #6B7280; font-weight: 600; border: none; width: 50px;">#</th>
                                        <th class="py-3" style="color: #6B7280; font-weight: 600; border: none;">Page Title</th>
                                        <th class="py-3" style="color: #6B7280; font-weight: 600; border: none; text-align: center;">Visits</th>
                                        <th class="py-3" style="color: #6B7280; font-weight: 600; border: none; text-align: end;">Total Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($topPages as $index => $page)
                                        <tr style="border-bottom: 1px solid #E5E7EB !important;">
                                            <td class="py-3" style="color: #6B7280; font-weight: 600;">{{ $index + 1 }}</td>
                                            <td class="py-3">
                                                <div class="fw-medium" style="color: #1F2937;">{{ Str::limit($page->page_title, 50) }}</div>
                                                <small style="color: #6B7280; font-size: 0.75rem;">{{ Str::limit($page->page_url, 40) }}</small>
                                            </td>
                                            <td class="py-3" style="text-align: center;">
                                                <span class="badge rounded" style="
                                                    background-color: #F7F9FC;
                                                    color: #6B7280;
                                                    border-radius: 2px;
                                                    padding: 0.35rem 0.75rem;
                                                    font-weight: 600;
                                                ">{{ $page->visit_count }}</span>
                                            </td>
                                            <td class="py-3" style="text-align: end;">
                                                <span class="badge rounded" style="
                                                    background-color: #F7F9FC;
                                                    color: #6B7280;
                                                    border-radius: 2px;
                                                    padding: 0.35rem 0.75rem;
                                                    font-weight: 600;
                                                ">{{ gmdate('H:i:s', $page->total_time) }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-file-text display-6 mb-3" style="color: #6B7280;"></i>
                            <p style="color: #6B7280;">No data available</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Trend Chart
    const trendCtx = document.getElementById('trendChart')?.getContext('2d');
    if (trendCtx) {
        const chartData = @json($chartData);
        
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: chartData.map(item => item.date),
                datasets: [
                    {
                        label: 'Pages Tracked',
                        data: chartData.map(item => item.pages),
                        borderColor: '#2F6FED',
                        backgroundColor: 'rgba(47, 111, 237, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Active Users',
                        data: chartData.map(item => item.users),
                        borderColor: '#1F2937',
                        backgroundColor: 'rgba(31, 41, 55, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Time (minutes)',
                        data: chartData.map(item => Math.round(item.time / 60)),
                        borderColor: '#6B7280',
                        backgroundColor: 'rgba(107, 114, 128, 0.1)',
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
                        beginAtZero: true
                    }
                }
            }
        });
    }
    
    // Hourly Chart
    const hourlyCtx = document.getElementById('hourlyChart')?.getContext('2d');
    if (hourlyCtx) {
        const hourlyData = @json($timeDistribution);
        
        // Fill missing hours with 0
        const hourlyArray = new Array(24).fill(0);
        hourlyData.forEach(item => {
            hourlyArray[item.hour] = item.count;
        });
        
        new Chart(hourlyCtx, {
            type: 'bar',
            data: {
                labels: Array.from({length: 24}, (_, i) => `${i}:00`),
                datasets: [{
                    label: 'Activity by Hour',
                    data: hourlyArray,
                    backgroundColor: 'rgba(47, 111, 237, 0.8)',
                    borderColor: '#2F6FED',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }
</script>
@endpush