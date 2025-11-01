@extends('layouts.master')

@section('title', 'Shopping Cart - OptiVision')
@section('description', 'Review your selected products and proceed to checkout.')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="font-playfair text-3xl md:text-4xl font-bold mb-4">Shopping Cart</h1>
            <p class="text-xl opacity-90">Review your selected items</p>
        </div>
    </div>
</section>

<!-- Cart Content -->
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(count($cartItems) > 0)
            <div class="lg:grid lg:grid-cols-12 lg:gap-x-12 lg:items-start xl:gap-x-16">
                <!-- Cart Items -->
                <section aria-labelledby="cart-heading" class="lg:col-span-7">
                    <h2 id="cart-heading" class="sr-only">Items in your shopping cart</h2>
                    
                    <ul role="list" class="divide-y divide-gray-200">
                        @foreach($cartItems as $item)
                        <li class="flex py-6 sm:py-10">
                            <div class="flex-shrink-0">
                                <img src="{{ $item['product']->image ? asset('storage/' . $item['product']->image) : 'https://images.unsplash.com/photo-1574258495973-f010dfbb5371?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80' }}" 
                                     alt="{{ $item['product']->name }}" 
                                     class="w-24 h-24 rounded-md object-cover object-center sm:w-48 sm:h-48">
                            </div>

                            <div class="ml-4 flex-1 flex flex-col justify-between sm:ml-6">
                                <div class="relative pr-9 sm:grid sm:grid-cols-2 sm:gap-x-6 sm:pr-0">
                                    <div>
                                        <div class="flex justify-between">
                                            <h3 class="text-sm">
                                                <a href="{{ route('products.show', $item['product']) }}" class="font-medium text-gray-700 hover:text-gray-800">
                                                    {{ $item['product']->name }}
                                                </a>
                                            </h3>
                                        </div>
                                        
                                        <p class="mt-1 text-sm font-medium text-gray-900">Rs.{{ number_format($item['product']->price) }}</p>
                                    </div>

                                    <div class="mt-4 sm:mt-0 sm:pr-9">
                                        <div class="flex items-center space-x-3">
                                            <label for="quantity-{{ $item['product']->id }}" class="sr-only">Quantity, {{ $item['product']->name }}</label>
                                            <button onclick="updateQuantity({{ $item['product']->id }}, {{ $item['quantity'] - 1 }})" 
                                                    class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-50 {{ $item['quantity'] <= 1 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                    {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>
                                                <i class="fas fa-minus text-xs"></i>
                                            </button>
                                            
                                            <input id="quantity-{{ $item['product']->id }}" 
                                                   name="quantity" 
                                                   type="number" 
                                                   value="{{ $item['quantity'] }}"
                                                   min="1"
                                                   max="{{ $item['product']->stock_quantity }}"
                                                   onchange="updateQuantity({{ $item['product']->id }}, this.value)"
                                                   class="w-16 text-center border border-gray-300 rounded-md py-1">
                                            
                                            <button onclick="updateQuantity({{ $item['product']->id }}, {{ $item['quantity'] + 1 }})" 
                                                    class="w-8 h-8 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-50 {{ $item['quantity'] >= $item['product']->stock_quantity ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                    {{ $item['quantity'] >= $item['product']->stock_quantity ? 'disabled' : '' }}>
                                                <i class="fas fa-plus text-xs"></i>
                                            </button>
                                        </div>

                                        <div class="absolute top-0 right-0">
                                            <form action="{{ route('cart.remove', $item['product']->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="-m-2 p-2 inline-flex text-gray-400 hover:text-gray-500" onclick="return confirm('Remove this item from cart?')">
                                                    <span class="sr-only">Remove</span>
                                                    <i class="fas fa-trash text-sm"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <p class="mt-4 flex text-sm text-gray-700 space-x-2">
                                    @if($item['product']->stock_quantity > 0)
                                        <i class="fas fa-check text-green-500 flex-shrink-0"></i>
                                        <span>In stock</span>
                                    @else
                                        <i class="fas fa-times text-red-500 flex-shrink-0"></i>
                                        <span>Out of stock</span>
                                    @endif
                                </p>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </section>

                <!-- Order Summary -->
                <section aria-labelledby="summary-heading" class="mt-16 bg-white rounded-lg px-4 py-6 sm:p-6 lg:p-8 lg:mt-0 lg:col-span-5">
                    <h2 id="summary-heading" class="text-lg font-medium text-gray-900">Order summary</h2>

                    <dl class="mt-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <dt class="text-sm text-gray-600">Subtotal</dt>
                            <dd class="text-sm font-medium text-gray-900">Rs. {{ number_format($total) }}</dd>
                        </div>
                        <div class="border-t border-gray-200 pt-4 flex items-center justify-between">
                            <dt class="flex items-center text-sm text-gray-600">
                                <span>Shipping estimate</span>
                            </dt>
                            <dd class="text-sm font-medium text-gray-900">
                                @if($total >= 500000) 
                                    FREE
                                @else
                                    Rs. 99
                                @endif
                            </dd>
                        </div>
                        <div class="border-t border-gray-200 pt-4 flex items-center justify-between">
                            <dt class="text-base font-medium text-gray-900">Order total</dt>
                            <dd class="text-base font-medium text-gray-900">
                                Rs. {{ number_format($total + ($total >= 500000 ? 0 : 99)) }}
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-6">
                        <a href="{{ route('checkout.index') }}" class="w-full bg-blue-600 border border-transparent rounded-md shadow-sm py-3 px-4 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 text-center block">
                            Checkout
                        </a>
                    </div>

                    <div class="mt-6 flex justify-center text-sm text-center text-gray-500">
                        <p>
                            or <a href="{{ route('products') }}" class="text-blue-600 font-medium hover:text-blue-500">Continue Shopping<span aria-hidden="true"> &rarr;</span></a>
                        </p>
                    </div>
                </section>
            </div>

            <!-- Clear Cart -->
            <div class="mt-8 text-center">
                <form action="{{ route('cart.clear') }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure you want to clear your cart?')" class="text-red-600 hover:text-red-700 text-sm font-medium">
                        Clear Cart
                    </button>
                </form>
            </div>
        @else
            <!-- Empty Cart -->
            <div class="text-center py-16">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-shopping-cart text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Your cart is empty</h3>
                <p class="text-gray-600 mb-6">Add some products to get started!</p>
                <a href="{{ route('products') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                    Continue Shopping
                </a>
            </div>
        @endif
    </div>
</section>
@endsection

@section('scripts')
<script>
function updateQuantity(productId, quantity) {
    // Ensure quantity is a valid number and at least 1
    quantity = parseInt(quantity);
    if (isNaN(quantity) || quantity < 1) {
        quantity = 1;
    }
    
    // Show loading state
    const quantityInput = document.getElementById('quantity-' + productId);
    const originalValue = quantityInput.value;
    quantityInput.disabled = true;
    
    fetch(`/cart/${productId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ quantity: quantity })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Update the input value
            quantityInput.value = quantity;
            quantityInput.disabled = false;
            // Reload page to update totals
            location.reload();
        } else {
            throw new Error(data.error || 'Error updating cart');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        // Restore original value on error
        quantityInput.value = originalValue;
        quantityInput.disabled = false;
        alert('Error updating cart: ' + error.message);
    });
}
</script>
@endsection
