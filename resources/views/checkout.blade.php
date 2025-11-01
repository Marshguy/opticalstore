@extends('layouts.master')

@section('title', 'Checkout - OptiVision')
@section('description', 'Complete your order with secure checkout.')

@section('content')
    <!-- Page Header -->
    <section class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="font-playfair text-3xl md:text-4xl font-bold mb-4">Checkout</h1>
                <p class="text-xl opacity-90">Complete your order</p>
            </div>
        </div>
    </section>

    <!-- Display Validation Errors -->
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 max-w-7xl mx-auto">
            <strong class="font-bold">Please fix the following errors:</strong>
            <ul class="mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <!-- Checkout Form -->
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form action="{{ route('checkout.process') }}" method="POST">
                @csrf
                <div class="lg:grid lg:grid-cols-2 lg:gap-x-12 xl:gap-x-16">
                    <!-- Billing Information -->
                    <div>
                        <div class="bg-white shadow rounded-lg p-6 mb-6">
                            <h2 class="text-lg font-medium text-gray-900 mb-6">Billing Information</h2>

                            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
                                <div class="sm:col-span-2">
                                    <label for="billing_name" class="block text-sm font-medium text-gray-700">Full
                                        Name</label>
                                    <input type="text" id="billing_name" name="billing_name"
                                        value="{{ old('billing_name', $user->name ?? '') }}" required
                                        class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    @error('billing_name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="billing_email" class="block text-sm font-medium text-gray-700">Email</label>
                                    <input type="email" id="billing_email" name="billing_email"
                                        value="{{ old('billing_email', $user->email ?? '') }}" required
                                        class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    @error('billing_email')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="billing_phone" class="block text-sm font-medium text-gray-700">Phone
                                        Number</label>
                                    <input type="tel" id="billing_phone" name="billing_phone"
                                        value="{{ old('billing_phone', $user->phone ?? '') }}" required
                                        class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    @error('billing_phone')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="billing_address"
                                        class="block text-sm font-medium text-gray-700">Address</label>
                                    <textarea id="billing_address" name="billing_address" rows="3" required
                                        class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">{{ old('billing_address', $user->address ?? '') }}</textarea>
                                    @error('billing_address')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="billing_city" class="block text-sm font-medium text-gray-700">City</label>
                                    <input type="text" id="billing_city" name="billing_city"
                                        value="{{ old('billing_city') }}" required
                                        class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    @error('billing_city')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="billing_state" class="block text-sm font-medium text-gray-700">State</label>
                                    <input type="text" id="billing_state" name="billing_state"
                                        value="{{ old('billing_state') }}" required
                                        class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    @error('billing_state')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="billing_zip" class="block text-sm font-medium text-gray-700">ZIP
                                        Code</label>
                                    <input type="text" id="billing_zip" name="billing_zip"
                                        value="{{ old('billing_zip') }}" required
                                        class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    @error('billing_zip')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="notes" class="block text-sm font-medium text-gray-700">Order Notes
                                        (Optional)</label>
                                    <textarea id="notes" name="notes" rows="3"
                                        class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">{{ old('notes') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="bg-white shadow rounded-lg p-6">
                            <h2 class="text-lg font-medium text-gray-900 mb-6">Payment Method</h2>

                            <div class="space-y-4">
                                <div class="flex items-center">
                                    <input id="payment_cod" name="payment_method" type="radio" value="cod" checked
                                        class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                                    <label for="payment_cod" class="ml-3 block text-sm font-medium text-gray-700">
                                        Cash on Delivery (COD)
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <input id="payment_esewa" name="payment_method" type="radio" value="esewa"
                                        class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                                    <label for="payment_esewa" class="ml-3 block text-sm font-medium text-gray-700">
                                        eSewa Payment
                                    </label>
                                </div>
                            </div>

                            @error('payment_method')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="mt-10 lg:mt-0">
                        <div class="bg-white shadow rounded-lg p-6">
                            <h2 class="text-lg font-medium text-gray-900 mb-6">Order Summary</h2>

                            <!-- Order Items -->
                            <ul role="list" class="divide-y divide-gray-200">
                                @foreach ($checkoutItems as $item)
                                    <li class="flex py-6">
                                        <div class="flex-shrink-0 w-24 h-24">
                                            <img src="{{ $item['product']->image ? asset('storage/' . $item['product']->image) : 'https://images.unsplash.com/photo-1574258495973-f010dfbb5371?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80' }}"
                                                alt="{{ $item['product']->name }}"
                                                class="w-24 h-24 rounded-md object-cover object-center">
                                        </div>

                                        <div class="ml-4 flex-1">
                                            <div class="flex justify-between">
                                                <div>
                                                    <h3 class="text-sm font-medium text-gray-900">
                                                        {{ $item['product']->name }}</h3>
                                                    <p class="mt-1 text-sm text-gray-500">Qty: {{ $item['quantity'] }}</p>
                                                </div>
                                                <div class="text-sm font-medium text-gray-900">Rs.
                                                    {{ number_format($item['subtotal']) }}</div>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>

                            <!-- Order Totals -->
                            <dl class="border-t border-gray-200 pt-6 space-y-4">
                                <div class="flex items-center justify-between">
                                    <dt class="text-sm text-gray-600">Subtotal</dt>
                                    <dd class="text-sm font-medium text-gray-900">Rs. {{ number_format($total) }}</dd>
                                </div>
                                <div class="flex items-center justify-between">
                                    <dt class="text-sm text-gray-600">Shipping</dt>
                                    <dd class="text-sm font-medium text-gray-900">
                                        @if ($total >= 5000)
                                            FREE
                                        @else
                                            Rs. 99
                                        @endif
                                    </dd>
                                </div>
                                <div class="border-t border-gray-200 pt-4 flex items-center justify-between">
                                    <dt class="text-base font-medium text-gray-900">Order total</dt>
                                    <dd class="text-base font-medium text-gray-900">Rs.
                                        {{ number_format($total + ($total >= 5000 ? 0 : 99)) }}</dd>
                                </div>
                            </dl>

                            <!-- Place Order Button -->
                            <div class="mt-6">
                                <button type="submit"
                                    class="w-full bg-blue-600 border border-transparent rounded-md shadow-sm py-3 px-4 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Place Order
                                </button>
                            </div>

                            <div class="mt-6 flex justify-center text-sm text-center text-gray-500">
                                <p>
                                    or <a href="{{ route('cart.index') }}"
                                        class="text-blue-600 font-medium hover:text-blue-500">Back to Cart<span
                                            aria-hidden="true"> &larr;</span></a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const submitButton = document.querySelector('button[type="submit"]');

            console.log('Checkout form initialized');

            form.addEventListener('submit', function(e) {
                console.log('=== FORM SUBMITTED ===');

                const formData = new FormData(form);
                const paymentMethod = document.querySelector('input[name="payment_method"]:checked')?.value;

                console.log('Payment method:', paymentMethod);
                console.log('Form action:', form.action);
                console.log('Form method:', form.method);

                // Log all form data
                for (let [key, value] of formData.entries()) {
                    console.log(key + ': ' + value);
                }

                // Show loading state
                submitButton.textContent = paymentMethod === 'esewa' ? 'Redirecting to eSewa...' :
                    'Processing...';
                submitButton.disabled = true;

                // Don't prevent default - let form submit normally
                console.log('Form submission proceeding...');
            });

            // Add payment method change listener
            const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
            paymentRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    console.log('Payment method changed to:', this.value);
                });
            });
        });
    </script>
@endpush
