@extends('admin.layouts.app')

@section('title', $user->name . ' - TrackFlow Admin')
@section('page-title', 'User Details')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.users.index') }}" class="btn" style="
            background: transparent;
            color: #6B7280;
            border: 1px solid #E5E7EB;
            border-radius: 2px;
            padding: 0.5rem 1.25rem;
        ">
            <i class="bi bi-arrow-left me-2"></i>Back to Users
        </a>
    </div>
    
    <!-- User Profile Card -->
    <div class="card mb-4" style="
        border: 1px solid #E5E7EB;
        border-radius: 2px;
        background: #FFFFFF;
    ">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center">
                        <div class="rounded d-flex align-items-center justify-content-center me-3" 
                             style="
                                width: 80px;
                                height: 80px;
                                background: #2F6FED;
                                color: white;
                                font-weight: 600;
                                font-size: 32px;
                                border-radius: 2px;
                             ">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="mb-1 fw-semibold" style="color: #1F2937;">{{ $user->name }}</h3>
                            <p class="mb-2" style="color: #6B7280;">
                                <i class="bi bi-envelope me-2"></i>{{ $user->email }}
                            </p>
                            <div class="d-flex gap-2">
                                <span class="badge rounded" style="
                                    background-color: #F7F9FC;
                                    color: #6B7280;
                                    border-radius: 2px;
                                    padding: 0.35rem 0.75rem;
                                ">
                                    <i class="bi bi-calendar3 me-1"></i>Joined {{ $user->created_at->format('M d, Y') }}
                                </span>
                                @if($user->last_login_at)
                                    <span class="badge rounded" style="
                                        background-color: #F7F9FC;
                                        color: #6B7280;
                                        border-radius: 2px;
                                        padding: 0.35rem 0.75rem;
                                    ">
                                        <i class="bi bi-clock me-1"></i>Last login {{ $user->last_login_at->diffForHumans() }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <button type="button" 
                            class="btn" 
                            onclick="deleteUser({{ $user->id }}, '{{ $user->name }}')"
                            style="
                                background-color: #F7F9FC;
                                color: #6B7280;
                                border: 1px solid #E5E7EB;
                                border-radius: 2px;
                                padding: 0.5rem 1.5rem;
                                font-weight: 500;
                            ">
                        <i class="bi bi-trash me-2"></i>Delete User
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="card h-100" style="
                border: 1px solid #E5E7EB;
                border-radius: 2px;
                background: #FFFFFF;
            ">
                <div class="card-body text-center p-4">
                    <div class="stat-value fw-bold" style="
                        color: #1F2937;
                        font-size: 2rem;
                        margin-bottom: 0.5rem;
                    ">{{ number_format($totalPages) }}</div>
                    <div class="stat-label" style="color: #6B7280;">Total Pages Tracked</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100" style="
                border: 1px solid #E5E7EB;
                border-radius: 2px;
                background: #FFFFFF;
            ">
                <div class="card-body text-center p-4">
                    <div class="stat-value fw-bold" style="
                        color: #1F2937;
                        font-size: 2rem;
                        margin-bottom: 0.5rem;
                    ">{{ gmdate('H:i:s', $totalTime) }}</div>
                    <div class="stat-label" style="color: #6B7280;">Total Time Spent</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100" style="
                border: 1px solid #E5E7EB;
                border-radius: 2px;
                background: #FFFFFF;
            ">
                <div class="card-body text-center p-4">
                    <div class="stat-value fw-bold" style="
                        color: #1F2937;
                        font-size: 2rem;
                        margin-bottom: 0.5rem;
                    ">{{ gmdate('i:s', $avgTime) }}</div>
                    <div class="stat-label" style="color: #6B7280;">Average Time/Page</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Top Pages -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100" style="
                border: 1px solid #E5E7EB;
                border-radius: 2px;
                background: #FFFFFF;
            ">
                <div class="card-header bg-white border-bottom pt-4 pb-3" style="
                    border-bottom: 1px solid #E5E7EB;
                    border-radius: 2px 2px 0 0;
                ">
                    <h5 class="mb-0 fw-semibold" style="color: #1F2937;">
                        <i class="bi bi-star me-2"></i>Top Visited Pages
                    </h5>
                </div>
                <div class="card-body pt-0">
                    @if($topPages->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($topPages as $page)
                                <div class="list-group-item border-0 px-0 py-3" style="
                                    border-bottom: 1px solid #E5E7EB !important;
                                ">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div style="flex: 1; min-width: 0;">
                                            <h6 class="mb-1 fw-medium" style="color: #1F2937;">{{ Str::limit($page->page_title, 50) }}</h6>
                                            <small class="d-block text-truncate" style="color: #6B7280;">{{ $page->page_url }}</small>
                                        </div>
                                        <div class="text-end ms-3" style="min-width: 120px;">
                                            <span class="badge rounded" style="
                                                background-color: #F7F9FC;
                                                color: #6B7280;
                                                border-radius: 2px;
                                                padding: 0.35rem 0.75rem;
                                                font-weight: 500;
                                            ">{{ $page->visit_count }} visits</span>
                                            <br>
                                            <small class="mt-1 d-block" style="color: #6B7280;">{{ gmdate('H:i:s', $page->total_time) }}</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-file-text display-6 mb-3" style="color: #6B7280;"></i>
                            <p style="color: #6B7280;">No pages tracked yet</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card h-100" style="
                border: 1px solid #E5E7EB;
                border-radius: 2px;
                background: #FFFFFF;
            ">
                <div class="card-header bg-white border-bottom pt-4 pb-3" style="
                    border-bottom: 1px solid #E5E7EB;
                    border-radius: 2px 2px 0 0;
                ">
                    <h5 class="mb-0 fw-semibold" style="color: #1F2937;">
                        <i class="bi bi-graph-up me-2"></i>Daily Activity (Last 30 Days)
                    </h5>
                </div>
                <div class="card-body pt-0">
                    @if($dailyActivity->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead>
                                    <tr class="border-bottom" style="border-bottom: 1px solid #E5E7EB !important;">
                                        <th class="border-0 py-3" style="color: #6B7280; font-weight: 600;">Date</th>
                                        <th class="text-center border-0 py-3" style="color: #6B7280; font-weight: 600;">Pages</th>
                                        <th class="text-end border-0 py-3" style="color: #6B7280; font-weight: 600;">Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($dailyActivity->take(10) as $activity)
                                        <tr class="border-bottom" style="border-bottom: 1px solid #E5E7EB !important;">
                                            <td class="py-3" style="color: #1F2937;">{{ \Carbon\Carbon::parse($activity->date)->format('M d, Y') }}</td>
                                            <td class="text-center py-3">
                                                <span class="badge rounded" style="
                                                    background-color: #F7F9FC;
                                                    color: #6B7280;
                                                    border-radius: 2px;
                                                    padding: 0.35rem 0.75rem;
                                                ">{{ $activity->pages }}</span>
                                            </td>
                                            <td class="text-end py-3">
                                                <span class="badge rounded" style="
                                                    background-color: #F7F9FC;
                                                    color: #6B7280;
                                                    border-radius: 2px;
                                                    padding: 0.35rem 0.75rem;
                                                ">{{ gmdate('H:i:s', $activity->time) }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-activity display-6 mb-3" style="color: #6B7280;"></i>
                            <p style="color: #6B7280;">No activity data</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Tracks -->
    <div class="card mt-4" style="
        border: 1px solid #E5E7EB;
        border-radius: 2px;
        background: #FFFFFF;
    ">
        <div class="card-header bg-white border-bottom pt-4 pb-3" style="
            border-bottom: 1px solid #E5E7EB;
            border-radius: 2px 2px 0 0;
        ">
            <h5 class="mb-0 fw-semibold" style="color: #1F2937;">
                <i class="bi bi-clock-history me-2"></i>Recent Tracking History
            </h5>
        </div>
        <div class="card-body pt-0">
            @if($recentTracks->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr class="border-bottom" style="border-bottom: 1px solid #E5E7EB !important;">
                                <th class="border-0 py-3" style="color: #6B7280; font-weight: 600;">Page Title</th>
                                <th class="border-0 py-3" style="color: #6B7280; font-weight: 600;">URL</th>
                                <th class="border-0 py-3" style="color: #6B7280; font-weight: 600;">Time Spent</th>
                                <th class="border-0 py-3" style="color: #6B7280; font-weight: 600;">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentTracks as $track)
                                <tr class="border-bottom" style="border-bottom: 1px solid #E5E7EB !important;">
                                    <td class="py-3 fw-medium" style="color: #1F2937;">{{ Str::limit($track->page_title, 50) }}</td>
                                    <td class="py-3">
                                        <small style="color: #6B7280;">{{ Str::limit($track->page_url, 60) }}</small>
                                    </td>
                                    <td class="py-3">
                                        <span class="badge rounded" style="
                                            background-color: #F7F9FC;
                                            color: #6B7280;
                                            border-radius: 2px;
                                            padding: 0.35rem 0.75rem;
                                            font-weight: 500;
                                        ">{{ gmdate('i:s', $track->time_spent) }}</span>
                                    </td>
                                    <td class="py-3" style="color: #6B7280;">{{ $track->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-clock-history display-6 mb-3" style="color: #6B7280;"></i>
                    <p style="color: #6B7280;">No tracking data yet</p>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="
                border: 1px solid #E5E7EB;
                border-radius: 2px;
                background: #FFFFFF;
            ">
                <div class="modal-header border-bottom pb-3" style="border-bottom: 1px solid #E5E7EB;">
                    <h5 class="modal-title fw-semibold" style="color: #1F2937;">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="text-center mb-4">
                        <div class="rounded d-inline-flex align-items-center justify-content-center p-3 mb-3" style="
                            background-color: #F7F9FC;
                            border-radius: 2px;
                            width: 64px;
                            height: 64px;
                        ">
                            <i class="bi bi-exclamation-triangle fs-4" style="color: #6B7280;"></i>
                        </div>
                        <h5 class="fw-semibold mb-2" style="color: #1F2937;">Delete User Account</h5>
                        <p class="mb-2" style="color: #6B7280;">
                            Are you sure you want to delete user <strong id="deleteUserName" style="color: #1F2937;"></strong>?
                        </p>
                        <p class="small" style="color: #6B7280;">
                            <i class="bi bi-exclamation-circle me-1"></i>This action cannot be undone. All tracking data will be permanently deleted.
                        </p>
                    </div>
                </div>
                <div class="modal-footer border-top pt-3" style="border-top: 1px solid #E5E7EB;">
                    <button type="button" class="btn" data-bs-dismiss="modal" style="
                        background-color: #F7F9FC;
                        color: #6B7280;
                        border: 1px solid #E5E7EB;
                        border-radius: 2px;
                        padding: 0.5rem 1.5rem;
                        font-weight: 500;
                    ">
                        Cancel
                    </button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn" style="
                            background-color: #1F2937;
                            color: white;
                            border: 1px solid #1F2937;
                            border-radius: 2px;
                            padding: 0.5rem 1.5rem;
                            font-weight: 500;
                        ">
                            Delete User
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function deleteUser(userId, userName) {
        document.getElementById('deleteUserName').textContent = userName;
        document.getElementById('deleteForm').action = `/admin/users/${userId}`;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
</script>
@endpush