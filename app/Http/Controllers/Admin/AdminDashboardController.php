<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminDashboardController extends Controller
{
    // Entry point (full page)
    public function index()
    {
        return view('admin.app');
    }

    // AJAX — hanya konten
    public function ajax()
    {
        $stats = [
            'total_users'  => User::where('role', 'user')->count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'new_today'    => User::whereDate('created_at', today())->count(),
            'total_all'    => User::count(),
        ];
        $recentUsers = User::latest()->take(6)->get();

        return view('admin.partials.dashboard', compact('stats', 'recentUsers'));
    }
}