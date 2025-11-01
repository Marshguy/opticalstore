<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function dashboard()
    {
        // Get today's appointments
        $todaysAppointments = Appointment::whereDate('appointment_time', today())
            ->orderBy('appointment_time', 'asc')
            ->limit(5)
            ->get();

        // Get dashboard statistics
        $totalSales = Order::sum('total_amount') ?? 0;
        $totalOrders = Order::count();
        $totalCustomers = User::customers()->count();
        $pendingOrders = Order::where('status', 'pending')->count();

        // Get recent orders
        $recentOrders = Order::with(['user', 'orderItems'])
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        return view('admin.dashboard', compact(
            'todaysAppointments',
            'totalSales',
            'totalOrders',
            'totalCustomers',
            'pendingOrders',
            'recentOrders'
        ));
    }
}
