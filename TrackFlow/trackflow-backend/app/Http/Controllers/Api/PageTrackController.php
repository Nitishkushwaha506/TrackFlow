<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\PageTrack;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PageTrackController extends Controller
{
    public function store(Request $request)
    {
        
        $validated = $request->validate([
            'session_id' => 'required|string|max:255',
            'page_url'   => 'required|string|max:2000',
            'page_title' => 'nullable|string|max:500',
            'time_spent' => 'required|integer|min:1',
        ]);

        

        // ✅ AUTH CHECK (very important)
        $user = $request->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }

        $date = Carbon::now()->toDateString();

        // 🔥 MAIN FIX: SAME SESSION + SAME PAGE
        $pageTrack = PageTrack::where([
            'user_id'    => $user->id,
            'session_id' => $validated['session_id'],
            'page_url'   => $validated['page_url'],
            'date'       => $date,
        ])->first();

        if ($pageTrack) {
            // ➕ TIME ADD
            $pageTrack->increment('time_spent', $validated['time_spent']);
        } else {
            // ➕ NEW ROW
            $pageTrack = PageTrack::create([
                'user_id'    => $user->id,
                'session_id' => $validated['session_id'],
                'page_url'   => $validated['page_url'],
                'page_title' => $validated['page_title'] ?? 'Untitled',
                'time_spent' => $validated['time_spent'],
                'date'       => $date,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Page tracking saved/updated successfully',
            'data'    => $pageTrack,
        ]);
    }

    

public function history(Request $request)
{
    $user = $request->user();
    $type = $request->query('type', 'today');

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthenticated'
        ], 401);
    }

    $query = PageTrack::where('user_id', $user->id);

    // 🔥 DATE FILTER
    if ($type === 'today') {
        $query->whereDate('date', Carbon::today());
    } elseif ($type === 'yesterday') {
        $query->whereDate('date', Carbon::yesterday());
    } elseif ($type === '7days') {
        $query->whereDate('date', '>=', Carbon::now()->subDays(6));
    }

    $history = $query
        ->select(
            'date',
            'page_title',
            'page_url',
            DB::raw('SUM(time_spent) as total_time')
        )
        ->groupBy('date', 'page_title', 'page_url')
        ->orderBy('date', 'desc')
        ->get();

    return response()->json($history);
}


    
}
