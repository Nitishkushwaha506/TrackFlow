<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageTrack;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', '7days');
        
        $startDate = match($period) {
            'today' => Carbon::today()->startOfDay(),
            '7days' => Carbon::now()->subDays(7)->startOfDay(),
            '30days' => Carbon::now()->subDays(30)->startOfDay(),
            '90days' => Carbon::now()->subDays(90)->startOfDay(),
            default => Carbon::now()->subDays(7)->startOfDay(),
        };
        
        // Convert to datetime string for query
        $startDateTime = $startDate->toDateTimeString();
        
        // Overall stats
        $totalUsers = User::where('is_admin', false)->count();
        $totalPages = PageTrack::where('created_at', '>=', $startDateTime)->count();
        $totalTime = PageTrack::where('created_at', '>=', $startDateTime)->sum('time_spent');
        $avgTime = $totalPages > 0 ? round($totalTime / $totalPages) : 0;
        
        // Most visited pages
        $topPages = PageTrack::select('page_url', 'page_title')
            ->selectRaw('COUNT(*) as visit_count')
            ->selectRaw('SUM(time_spent) as total_time')
            ->where('created_at', '>=', $startDateTime)
            ->groupBy('page_url', 'page_title')
            ->orderBy('visit_count', 'desc')
            ->limit(15)
            ->get();
        
        // Most active users
        $activeUsers = User::where('is_admin', false)
            ->whereHas('pageTracks', function($query) use ($startDateTime) {
                $query->where('created_at', '>=', $startDateTime);
            })
            ->withCount(['pageTracks' => function($query) use ($startDateTime) {
                $query->where('created_at', '>=', $startDateTime);
            }])
            ->withSum(['pageTracks' => function($query) use ($startDateTime) {
                $query->where('created_at', '>=', $startDateTime);
            }], 'time_spent')
            ->orderBy('page_tracks_sum_time_spent', 'desc')
            ->limit(10)
            ->get();
        
        // Time distribution
        $timeDistribution = PageTrack::select(
                DB::raw('HOUR(created_at) as hour'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', $startDateTime)
            ->groupBy(DB::raw('HOUR(created_at)'))
            ->orderBy('hour')
            ->get();
        
        // Daily chart data
        $chartData = PageTrack::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as pages'),
                DB::raw('COUNT(DISTINCT user_id) as users'),
                DB::raw('SUM(time_spent) as time')
            )
            ->where('created_at', '>=', $startDateTime)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'asc')
            ->get();
        
        return view('admin.analytics.index', compact(
            'period',
            'totalUsers',
            'totalPages',
            'totalTime',
            'avgTime',
            'topPages',
            'activeUsers',
            'timeDistribution',
            'chartData'
        ));
    }
}