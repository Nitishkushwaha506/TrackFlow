<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PageTrack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $users = User::where('is_admin', false)
            ->when($search, function($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->withCount('pageTracks')
            ->withSum('pageTracks', 'time_spent')
            ->latest()
            ->paginate(20);
        
        return view('admin.users.index', compact('users', 'search'));
    }

    public function show($id)
    {
        $user = User::where('is_admin', false)->findOrFail($id);
        
        $totalPages = $user->pageTracks()->count();
        $totalTime = $user->pageTracks()->sum('time_spent');
        $avgTime = $totalPages > 0 ? round($totalTime / $totalPages) : 0;
        
        // Recent tracks
        $recentTracks = $user->pageTracks()
            ->latest()
            ->limit(20)
            ->get();
        
        // Top pages
        $topPages = PageTrack::where('user_id', $id)
            ->select('page_url', 'page_title')
            ->selectRaw('COUNT(*) as visit_count')
            ->selectRaw('SUM(time_spent) as total_time')
            ->groupBy('page_url', 'page_title')
            ->orderBy('total_time', 'desc')
            ->limit(10)
            ->get();
        
        // Daily activity - FIXED
        $startDate = Carbon::now()->subDays(30)->startOfDay();
        
        $dailyActivity = PageTrack::where('user_id', $id)
            ->select(DB::raw('DATE(created_at) as date'))
            ->selectRaw('COUNT(*) as pages')
            ->selectRaw('SUM(time_spent) as time')
            ->where('created_at', '>=', $startDate->toDateTimeString())
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'desc')
            ->get();
        
        return view('admin.users.show', compact(
            'user',
            'totalPages',
            'totalTime',
            'avgTime',
            'recentTracks',
            'topPages',
            'dailyActivity'
        ));
    }

    public function destroy($id)
    {
        $user = User::where('is_admin', false)->findOrFail($id);
        $user->pageTracks()->delete();
        $user->delete();
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully');
    }
}