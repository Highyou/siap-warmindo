<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Statistics
        $today = Carbon::today();
        $todayOrders = Order::where('user_id', $user->id)
            ->whereDate('created_at', $today)
            ->count();

        $todayRevenue = Order::where('user_id', $user->id)
            ->whereDate('created_at', $today)
            ->where('status', 'completed')
            ->sum('total_amount');

        $pendingOrders = Order::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'cooking'])
            ->count();

        $completedOrders = Order::where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereDate('created_at', $today)
            ->count();

        // Recent orders
        $recentOrders = Order::where('user_id', $user->id)
            ->with('items.menu')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'todayOrders',
            'todayRevenue',
            'pendingOrders',
            'completedOrders',
            'recentOrders'
        ));
    }
}
