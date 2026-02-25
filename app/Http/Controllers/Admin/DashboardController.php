<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPage;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPages = LandingPage::count();
        $activePages = LandingPage::where('is_active', true)->count();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalRevenue = Order::whereIn('status', ['confirmed', 'shipped', 'completed'])->sum('total_price');
        $recentOrders = Order::with('landingPage')->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalPages', 'activePages', 'totalOrders', 'pendingOrders', 'totalRevenue', 'recentOrders'
        ));
    }
}