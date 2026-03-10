<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PageTrack;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::where('is_admin', false)->count();
        $activeUsersToday = PageTrack::whereDate('created_at', Carbon::today())
            ->distinct('user_id')
            ->count('user_id');
        
        $totalPages = PageTrack::count();
        $totalTimeSpent = PageTrack::sum('time_spent');
        
        // Recent activity
        $recentActivity = PageTrack::with('user')
            ->latest()
            ->limit(10)
            ->get();
        
        // Top users by time spent
        $topUsers = User::where('is_admin', false)
            ->withSum('pageTracks', 'time_spent')
            ->orderBy('page_tracks_sum_time_spent', 'desc')
            ->limit(5)
            ->get();
        
        // Daily stats for last 7 days - FIXED
        $startDate = Carbon::now()->subDays(7)->startOfDay();
        
        $dailyStats = PageTrack::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total_pages'),
                DB::raw('SUM(time_spent) as total_time')
            )
            ->where('created_at', '>=', $startDate->toDateTimeString())
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'asc')
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'activeUsersToday',
            'totalPages',
            'totalTimeSpent',
            'recentActivity',
            'topUsers',
            'dailyStats'
        ));
    }
}