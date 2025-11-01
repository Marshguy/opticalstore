@extends('layouts.master')

@section('title', 'eSewa Payment Test - OptiVision')
@section('description', 'Testing eSewa payment.')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-xl p-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-4">eSewa Payment Test</h1>

            <div class="mb-6">
                <p>Order Number: {{ $order->order_number ?? 'N/A' }}</p>
                <p>Amount: Rs. {{ number_format($order->total_amount ?? 0, 2) }}</p>
                <p>Payment Method: {{ $order->payment_method ?? 'N/A' }}</p>
            </div>
            <div class="mb-6">
                <h3 class="text-lg font-semibold mb-4">Test eSewa Payment Form</h3>
                <form action="https://uat.esewa.com.np/epay/main" method="POST">
                    <input type="hidden" name="amt" value="{{ $order->total_amount ?? 100 }}">
                    <input type="hidden" name="pdc" value="0">
                    <input type="hidden" name="psc" value="0">
                    <input type="hidden" name="txAmt" value="0">
                    <input type="hidden" name="tAmt" value="{{ $order->total_amount ?? 100 }}">
                    <input type="hidden" name="pid" value="{{ $order->order_number ?? 'TEST123' }}">
                    <input type="hidden" name="scd" value="EPAYTEST">
                    <input type="hidden" name="su" value="{{ route('esewa.success') }}">
                    <input type="hidden" name="fu" value="{{ route('esewa.failure') }}">

                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-md">
                        Pay with eSewa (Test)
                    </button>
                </form>
            </div>

            <div class="text-sm text-gray-500">
                <p>If this form works, then the issue is with the EsewaService. If not, it's with the route or controller.</p>
            </div>
        </div>
    </div>
</div>
@endsection
