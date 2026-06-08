<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'total_reports' => Report::count(),
            'pending' => Report::where('status', 'pending')->count(),
            'process' => Report::where('status', 'process')->count(),
            'done' => Report::where('status', 'done')->count(),
        ];

        // User's own reports
        $myReports = Report::where('user_id', $user->id)
            ->with('location')
            ->latest()
            ->take(5)
            ->get();

        // Latest reports for feed
        $latestReports = Report::with(['user', 'location'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'myReports', 'latestReports'));
    }
}
