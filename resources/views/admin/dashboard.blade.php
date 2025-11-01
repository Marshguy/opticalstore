@extends('layouts.admin')

@section('title', 'Admin Dashboard - OptiVision')
@section('header', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Sales -->
        <div class="admin-card bg-white rounded-xl shadow-sm p-6 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Sales</p>
                    <p class="text-xl font-bold text-gray-900">Rs {{ number_format($totalSales, 2) }}</p>
                </div>
                <div class="w-12 h-12 bg-gradient-primary rounded-lg flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-white"></i>
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="admin-card bg-white rounded-xl shadow-sm p-6 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Orders</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalOrders) }}</p>
                </div>
                <div class="w-12 h-12 bg-gradient-success rounded-lg flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-white"></i>
                </div>
            </div>
        </div>

        <!-- Total Customers -->
        <div class="admin-card bg-white rounded-xl shadow-sm p-6 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Customers</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalCustomers) }}</p>
                </div>
                <div class="w-12 h-12 bg-gradient-warning rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-white"></i>
                </div>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="admin-card bg-white rounded-xl shadow-sm p-6 border border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Pending Orders</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($pendingOrders) }}</p>
                </div>
                <div class="w-12 h-12 bg-gradient-info rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Tables Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Today's Appointments -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Today's Appointments</h3>
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-500">{{ now()->format('M d, Y') }}</span>
                    <a href="{{ route('admin.appointments.index') }}" class="text-sm text-blue-600 hover:text-blue-700">View All</a>
                </div>
            </div>
            <div class="space-y-4">
                @forelse($todaysAppointments as $appointment)
                    <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-calendar-check text-blue-600"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $appointment->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $appointment->service_type ?? 'General Consultation' }}</p>
                                    <p class="text-xs text-gray-400">{{ $appointment->phone ?? 'No phone' }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                                    </p>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                        @if($appointment->status === 'confirmed') bg-green-100 text-green-800
                                        @elseif($appointment->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($appointment->status === 'cancelled') bg-red-100 text-red-800
                                        @else bg-blue-100 text-blue-800
                                        @endif">
                                        {{ ucfirst($appointment->status ?? 'pending') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-calendar-times text-gray-400 text-xl"></i>
                        </div>
                        <p class="text-gray-500">No appointments scheduled for today</p>
                        <p class="text-sm text-gray-400 mt-1">New appointments will appear here</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Recent Orders</h3>
                <a href="{{ route('admin.orders.index') }}" class="text-sm text-blue-600 hover:text-blue-700">View All</a>
            </div>
            <div class="space-y-4">
                @forelse($recentOrders as $order)
                    <div class="flex items-center space-x-4 p-3 bg-gray-50 rounded-lg">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-shopping-bag text-blue-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">#{{ $order->order_number }}</p>
                            <p class="text-sm text-gray-500">
                                {{ $order->user->name ?? 'Guest' }} - {{ $order->orderItems->count() }} item(s)
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="font-medium text-gray-900">Rs {{ number_format($order->total_amount, 2) }}</p>
                            <p class="text-sm 
                                @if($order->status === 'completed') text-green-600
                                @elseif($order->status === 'pending') text-yellow-600
                                @elseif($order->status === 'cancelled') text-red-600
                                @else text-blue-600
                                @endif">
                                {{ ucfirst($order->status) }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-shopping-cart text-gray-400 text-xl"></i>
                        </div>
                        <p class="text-gray-500">No recent orders</p>
                        <p class="text-sm text-gray-400 mt-1">New orders will appear here</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
