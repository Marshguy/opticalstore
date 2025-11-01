@extends('layouts.master')

@section('title', 'eSewa Payment - OptiVision')
@section('description', 'Processing your eSewa payment.')

@section('content')
<!-- Payment Processing -->
<section class="py-20 bg-gradient-to-br from-blue-50 to-indigo-100">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-xl p-8 text-center">
            <div class="mb-8">
                <div class="mx-auto w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Secure Payment</h1>
                <p class="text-gray-600">Redirecting you to eSewa for secure payment...</p>
            </div>

            <div class="mb-6">
                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-medium text-gray-700">Order Number:</span>
                        <span class="text-sm font-bold text-gray-900">{{ $order->order_number }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-gray-700">Amount:</span>
                        <span class="text-sm font-bold text-gray-900">Rs. {{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="mb-6">
                <div class="flex items-center justify-center">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    <span class="ml-2 text-sm text-gray-600">Processing...</span>
                </div>
            </div>

            <div class="text-sm text-gray-500">
                <p>If you are not redirected automatically, please click the button below:</p>
                <button onclick="document.getElementById('esewa-form').submit();" 
                        class="mt-4 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition duration-200">
                    Pay with eSewa
                </button>
            </div>
        </div>
    </div>
</section>

<!-- eSewa Payment Form -->
{!! $paymentForm !!}

@push('scripts')
<script>
// Auto-submit form after 2 seconds
setTimeout(function() {
    const form = document.getElementById('esewa-form');
    if (form) {
        form.submit();
    }
}, 2000);
</script>
@endpush
@endsection
