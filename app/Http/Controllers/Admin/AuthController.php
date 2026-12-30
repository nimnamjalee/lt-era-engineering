<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\WebsiteSetting;
use App\Models\SiteVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class AuthController extends Controller
{
    /**
     * Show Admin Login Page
     */
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        $settings = WebsiteSetting::first();

        return view('admin.auth.login', compact('settings'));
    }

    /**
     * Admin Login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {

            if (!Auth::user()->is_admin) {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'You are not authorized to access this panel.',
                ]);
            }

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    /**
     * Admin Dashboard
     */
    public function dashboard()
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect()->route('admin.login');
        }

        $settings = WebsiteSetting::first();

        // Contact Messages
        $unreadMessages = ContactMessage::where('is_read', false)
            ->where('is_archived', false)
            ->count();

        $totalMessages = ContactMessage::where('is_archived', false)
            ->count();

        $archivedMessages = ContactMessage::where('is_archived', true)
            ->count();

        // Visitor Analytics
        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();

        // Total Unique Visitors
        $totalVisitors = SiteVisit::distinct('visitor_id')
            ->count('visitor_id');

        // Total Page Views
        $totalPageViews = SiteVisit::count();

        // Today's Unique Visitors
        $todayVisitors = SiteVisit::whereDate('created_at', $today)
            ->distinct('visitor_id')
            ->count('visitor_id');

        // This Month's Unique Visitors
        $monthlyVisitors = SiteVisit::where('created_at', '>=', $monthStart)
            ->distinct('visitor_id')
            ->count('visitor_id');

        // Today's Page Views
        $todayPageViews = SiteVisit::whereDate('created_at', $today)
            ->count();

        // Most Visited Pages
        $popularPages = SiteVisit::selectRaw('page, COUNT(*) as views')
            ->whereNotNull('page')
            ->groupBy('page')
            ->orderByDesc('views')
            ->limit(5)
            ->get();

        // Last 7 Days Visitor Chart
        $visitorChart = collect(range(6, 0))
            ->map(function ($daysAgo) {

                $date = Carbon::today()->subDays($daysAgo);

                $count = SiteVisit::whereDate('created_at', $date)
                    ->distinct('visitor_id')
                    ->count('visitor_id');

                return [
                    'date' => $date->format('M d'),
                    'visitors' => $count,
                ];
            });

        // Last 12 Months Visitor and Page Views Chart
        $monthlyVisitorChart = collect(range(11, 0))
            ->map(function ($monthsAgo) {

                $date = Carbon::now()
                    ->startOfMonth()
                    ->subMonths($monthsAgo);

                $monthlyVisits = SiteVisit::whereYear(
                        'created_at',
                        $date->year
                    )
                    ->whereMonth(
                        'created_at',
                        $date->month
                    );

                return [
                    'month' => $date->format('M Y'),

                    // Unique Visitors for the Month
                    'visitors' => (clone $monthlyVisits)
                        ->distinct('visitor_id')
                        ->count('visitor_id'),

                    // Total Page Views for the Month
                    'views' => (clone $monthlyVisits)
                        ->count(),
                ];
            });

        // This Year's Monthly Website Analytics
        $currentYear = Carbon::now()->year;

        $thisYearMonthlyChart = collect(range(1, 12))
            ->map(function ($monthNumber) use ($currentYear) {

                $date = Carbon::create(
                    $currentYear,
                    $monthNumber,
                    1
                );

                $monthlyVisits = SiteVisit::whereYear(
                        'created_at',
                        $currentYear
                    )
                    ->whereMonth(
                        'created_at',
                        $monthNumber
                    );

                return [
                    'month' => $date->format('F'),

                    // Unique Visitors for This Month
                    'visitors' => (clone $monthlyVisits)
                        ->distinct('visitor_id')
                        ->count('visitor_id'),

                    // Total Page Views for This Month
                    'views' => (clone $monthlyVisits)
                        ->count(),
                ];
            });

        return view('admin.dashboard', compact(
            'settings',
            'unreadMessages',
            'totalMessages',
            'archivedMessages',
            'totalVisitors',
            'totalPageViews',
            'todayVisitors',
            'monthlyVisitors',
            'todayPageViews',
            'popularPages',
            'visitorChart',
            'monthlyVisitorChart',
            'thisYearMonthlyChart'
        ));
    }

    /**
     * Admin Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
