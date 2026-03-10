@extends('admin.layouts.app')

@section('title', 'Users - TrackFlow Admin')
@section('page-title', 'All Users')

@section('content')
    <div class="card" style="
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
                <i class="bi bi-people me-2"></i>Registered Users
            </h5>
            <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex align-items-center">
                <input type="text" 
                       name="search" 
                       class="form-control me-2" 
                       placeholder="Search users..." 
                       value="{{ $search }}"
                       style="
                            width: 250px;
                            border: 1px solid #E5E7EB;
                            border-radius: 2px;
                            color: #1F2937;
                       ">
                <button type="submit" class="btn" style="
                    background-color: #F7F9FC;
                    color: #6B7280;
                    border: 1px solid #E5E7EB;
                    border-radius: 2px;
                    padding: 0.375rem 0.75rem;
                    margin-right: 0.5rem;
                ">
                    <i class="bi bi-search"></i>
                </button>
                @if($search)
                    <a href="{{ route('admin.users.index') }}" class="btn" style="
                        background-color: #F7F9FC;
                        color: #6B7280;
                        border: 1px solid #E5E7EB;
                        border-radius: 2px;
                        padding: 0.375rem 0.75rem;
                    ">
                        <i class="bi bi-x me-1"></i>Clear
                    </a>
                @endif
            </form>
        </div>
        <div class="card-body">
            @if($users->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr style="border-bottom: 1px solid #E5E7EB !important;">
                                <th class="py-3" style="color: #6B7280; font-weight: 600; border: none;">ID</th>
                                <th class="py-3" style="color: #6B7280; font-weight: 600; border: none;">Name</th>
                                <th class="py-3" style="color: #6B7280; font-weight: 600; border: none;">Email</th>
                                <th class="py-3" style="color: #6B7280; font-weight: 600; border: none;">Pages Tracked</th>
                                <th class="py-3" style="color: #6B7280; font-weight: 600; border: none;">Total Time</th>
                                <th class="py-3" style="color: #6B7280; font-weight: 600; border: none;">Last Login</th>
                                <th class="py-3" style="color: #6B7280; font-weight: 600; border: none;">Joined</th>
                                <th class="py-3" style="color: #6B7280; font-weight: 600; border: none;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr style="border-bottom: 1px solid #E5E7EB !important;">
                                    <td class="py-3" style="color: #6B7280; font-family: monospace;">{{ $user->id }}</td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="d-flex align-items-center justify-content-center me-2" 
                                                 style="
                                                    width: 35px; 
                                                    height: 35px; 
                                                    background: #2F6FED; 
                                                    color: white; 
                                                    font-weight: 600;
                                                    border-radius: 2px;
                                                 ">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                            <strong style="color: #1F2937;">{{ $user->name }}</strong>
                                        </div>
                                    </td>
                                    <td class="py-3" style="color: #6B7280;">{{ $user->email }}</td>
                                    <td class="py-3">
                                        <span class="badge rounded" style="
                                            background-color: #F7F9FC;
                                            color: #6B7280;
                                            border-radius: 2px;
                                            padding: 0.25rem 0.5rem;
                                            font-weight: 500;
                                        ">{{ number_format($user->page_tracks_count) }}</span>
                                    </td>
                                    <td class="py-3">
                                        <span class="badge rounded" style="
                                            background-color: #F7F9FC;
                                            color: #6B7280;
                                            border-radius: 2px;
                                            padding: 0.25rem 0.5rem;
                                            font-weight: 500;
                                        ">
                                            {{ gmdate('H:i:s', $user->page_tracks_sum_time_spent ?? 0) }}
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        @if($user->last_login_at)
                                            <small style="color: #6B7280;">{{ $user->last_login_at->diffForHumans() }}</small>
                                        @else
                                            <small style="color: #9CA3AF;">Never</small>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <small style="color: #6B7280;">{{ $user->created_at->format('M d, Y') }}</small>
                                    </td>
                                    <td class="py-3">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.users.show', $user->id) }}" 
                                               class="btn" 
                                               title="View Details"
                                               style="
                                                    background-color: #F7F9FC;
                                                    color: #6B7280;
                                                    border: 1px solid #E5E7EB;
                                                    border-radius: 2px;
                                                    padding: 0.25rem 0.5rem;
                                                    margin-right: 2px;
                                               ">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn" 
                                                    onclick="deleteUser({{ $user->id }}, '{{ $user->name }}')"
                                                    title="Delete User"
                                                    style="
                                                        background-color: #F7F9FC;
                                                        color: #6B7280;
                                                        border: 1px solid #E5E7EB;
                                                        border-radius: 2px;
                                                        padding: 0.25rem 0.5rem;
                                                    ">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-6 mb-3" style="color: #6B7280;"></i>
                    <p style="color: #6B7280;">No users found</p>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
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
                        <p style="color: #6B7280;">
                            Are you sure you want to delete user <strong id="deleteUserName" style="color: #1F2937;"></strong>?
                        </p>
                        <p class="small" style="color: #9CA3AF;">
                            <i class="bi bi-exclamation-circle me-1"></i>This will delete all tracking data for this user.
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