<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        // Get website settings for admin login page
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

        // Website Settings
        $settings = WebsiteSetting::first();

        // Unread Contact Messages
        $unreadMessages = ContactMessage::where('is_read', false)
            ->where('is_archived', false)
            ->count();

        // Total Inbox Messages
        $totalMessages = ContactMessage::where('is_archived', false)
            ->count();

        // Archived Messages
        $archivedMessages = ContactMessage::where('is_archived', true)
            ->count();

        return view('admin.dashboard', compact(
            'settings',
            'unreadMessages',
            'totalMessages',
            'archivedMessages'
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
