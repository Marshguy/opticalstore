@extends('layouts.admin')

@section('title', 'Order Details - OptiVision Admin')
@section('header', 'Order Details')

@section('content')
<div class="space-y-6">
    <!-- Order Header -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Order {{ $order->order_number }}</h2>
                    <p class="text-sm text-gray-500 mt-1">Placed on {{ $order->created_at->format('F j, Y, g:i A') }}</p>
                </div>
                
                <!-- Status Update Form -->
                <div class="mt-4 md:mt-0">
                    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex items-center space-x-3">
                        @csrf
                        <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            Update Status
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Current Status -->
            <div class="mt-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $order->status_badge }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
        </div>
        
        <!-- Order Summary -->
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-2">Payment Information</h3>
                    <div class="space-y-1">
                        <p class="text-sm text-gray-900"><span class="font-medium">Method:</span> {{ $order->payment_method === 'cod' ? 'Cash on Delivery' : 'eSewa Payment' }}</p>
                        <p class="text-sm text-gray-900"><span class="font-medium">Status:</span> {{ ucfirst($order->payment_status) }}</p>
                        <p class="text-sm text-gray-900"><span class="font-medium">Total:</span> Rs. {{ number_format($order->total_amount) }}</p>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-2">Customer Information</h3>
                    <div class="space-y-1">
                        <p class="text-sm text-gray-900"><span class="font-medium">Name:</span> {{ $order->billing_name }}</p>
                        <p class="text-sm text-gray-900"><span class="font-medium">Email:</span> {{ $order->billing_email }}</p>
                        <p class="text-sm text-gray-900"><span class="font-medium">Phone:</span> {{ $order->billing_phone }}</p>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-2">Order Timeline</h3>
                    <div class="space-y-1">
                        <p class="text-sm text-gray-900"><span class="font-medium">Placed:</span> {{ $order->created_at->format('M j, Y g:i A') }}</p>
                        @if($order->shipped_at)
                            <p class="text-sm text-gray-900"><span class="font-medium">Shipped:</span> {{ $order->shipped_at->format('M j, Y g:i A') }}</p>
                        @endif
                        @if($order->delivered_at)
                            <p class="text-sm text-gray-900"><span class="font-medium">Delivered:</span> {{ $order->delivered_at->format('M j, Y g:i A') }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Billing Address -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Billing Address</h3>
            <div class="text-sm text-gray-900">
                <p class="font-medium">{{ $order->billing_name }}</p>
                <p>{{ $order->billing_address }}</p>
                <p>{{ $order->billing_city }}, {{ $order->billing_state }} {{ $order->billing_zip }}</p>
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Order Items</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($order->orderItems as $item)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-16 h-16">
                                    @if($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" 
                                             alt="{{ $item->product->name }}" 
                                             class="w-16 h-16 rounded-lg object-cover">
                                    @else
                                        <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-glasses text-gray-400"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $item->product->brand ?? 'N/A' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">Rs. {{ number_format($item->price) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $item->quantity }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">Rs. {{ number_format($item->total) }}</div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-right text-sm font-medium text-gray-900">Subtotal:</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Rs. {{ number_format($order->total_amount - $order->shipping_amount - $order->tax_amount) }}</td>
                    </tr>
                    @if($order->shipping_amount > 0)
                    <tr>
                        <td colspan="3" class="px-6 py-3 text-right text-sm text-gray-600">Shipping:</td>
                        <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-900">Rs. {{ number_format($order->shipping_amount) }}</td>
                    </tr>
                    @endif
                    @if($order->tax_amount > 0)
                    <tr>
                        <td colspan="3" class="px-6 py-3 text-right text-sm text-gray-600">Tax:</td>
                        <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-900">Rs. {{ number_format($order->tax_amount) }}</td>
                    </tr>
                    @endif
                    <tr class="border-t border-gray-200">
                        <td colspan="3" class="px-6 py-4 text-right text-base font-semibold text-gray-900">Total:</td>
                        <td class="px-6 py-4 whitespace-nowrap text-base font-semibold text-gray-900">Rs. {{ number_format($order->total_amount) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex flex-col sm:flex-row gap-4 justify-between">
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to Orders
        </a>
        
        <div class="flex gap-2">
            <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this order? This action cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-red-300 rounded-lg text-sm font-medium text-red-700 bg-white hover:bg-red-50 transition-colors">
                    <i class="fas fa-trash mr-2"></i>Delete Order
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
