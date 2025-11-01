@extends('layouts.master')

@section('title', $product->name . ' - OptiVision')
@section('description', $product->description)

@section('content')
    <!-- Product Detail Section -->
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="lg:grid lg:grid-cols-2 lg:gap-x-8">
                    <!-- Product Image -->
                    <div class="lg:max-w-lg lg:w-full mx-auto">
                        <div class="aspect-w-1 aspect-h-1 bg-gray-200 rounded-lg overflow-hidden">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                    class="w-full h-full object-cover object-center">
                            @else
                                <div class="flex items-center justify-center h-96 bg-gray-200">
                                    <i class="fas fa-glasses text-6xl text-gray-400"></i>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Product Details -->
                    <div class="mt-10 px-4 sm:px-0 sm:mt-16 lg:mt-0 p-8">
                        <h1 class="text-3xl font-bold text-gray-900">{{ $product->name }}</h1>

                        <!-- Category & Subcategory -->
                        <div class="mt-3 flex items-center space-x-2">
                            @if ($product->category)
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $product->category->name }}
                                </span>
                            @endif
                            @if ($product->subcategory)
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    {{ $product->subcategory->name }}
                                </span>
                            @endif
                        </div>

                        <!-- Price -->
                        <div class="mt-6">
                            <h2 class="sr-only">Product information</h2>
                            <p class="text-3xl font-bold text-gray-900">Rs. {{ number_format($product->price) }}</p>
                        </div>



                        <!-- Stock Status -->
                        <div class="mt-6">
                            @if ($product->stock_quantity > 10)
                                <p class="text-green-600 font-medium">✓ In Stock ({{ $product->stock_quantity }} available)
                                </p>
                            @elseif($product->stock_quantity > 0)
                                <p class="text-yellow-600 font-medium">⚠ Low Stock ({{ $product->stock_quantity }} left)</p>
                            @else
                                <p class="text-red-600 font-medium">✗ Out of Stock</p>
                            @endif
                        </div>

                        <!-- Description -->
                        @if ($product->description)
                            <div class="mt-6">
                                <h3 class="text-lg font-medium text-gray-900">Description</h3>
                                <div class="mt-2 prose prose-sm text-gray-600">
                                    <p>{{ $product->description }}</p>
                                </div>
                            </div>
                        @endif

                        <!-- Add to Cart / Order Form -->
                        @if ($product->stock_quantity > 0)
                            <form action="{{ route('cart.add') }}" method="POST" class="mt-8">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">

                                <!-- Quantity -->
                                <div class="mb-6">
                                    <label for="quantity"
                                        class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                                    <div class="flex items-center space-x-3">
                                        <button type="button" onclick="decreaseQuantity()"
                                            class="w-10 h-10 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-50">
                                            <i class="fas fa-minus text-sm"></i>
                                        </button>
                                        <input type="number" id="quantity" name="quantity" value="1" min="1"
                                            max="{{ $product->stock_quantity }}"
                                            class="w-20 text-center border border-gray-300 rounded-md py-2">
                                        <button type="button" onclick="increaseQuantity()"
                                            class="w-10 h-10 rounded-full border border-gray-300 flex items-center justify-center hover:bg-gray-50">
                                            <i class="fas fa-plus text-sm"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex flex-col sm:flex-row gap-4">
                                    <button type="submit"
                                        class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                                        <i class="fas fa-shopping-cart mr-2"></i>Add to Cart
                                    </button>

                                </div>
                            </form>
                        @else
                            <div class="mt-8">
                                <button disabled
                                    class="w-full bg-gray-300 text-gray-500 px-6 py-3 rounded-lg font-medium cursor-not-allowed">
                                    Out of Stock
                                </button>
                            </div>
                        @endif


                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    @if ($relatedProducts->count() > 0)
        <section class="py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-8">Related Products</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($relatedProducts as $relatedProduct)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                            <div class="aspect-w-1 aspect-h-1 bg-gray-200">
                                @if ($relatedProduct->image)
                                    <img src="{{ asset('storage/' . $relatedProduct->image) }}"
                                        alt="{{ $relatedProduct->name }}" class="w-full h-48 object-cover">
                                @else
                                    <div class="flex items-center justify-center h-48 bg-gray-200">
                                        <i class="fas fa-glasses text-2xl text-gray-400"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="font-medium text-gray-900 mb-2">{{ $relatedProduct->name }}</h3>
                                <p class="text-lg font-bold text-blue-600">Rs. {{ number_format($relatedProduct->price) }}
                                </p>
                                <a href="{{ route('products.show', $relatedProduct->slug) }}"
                                    class="mt-3 block w-full bg-blue-600 text-white text-center py-2 rounded-md hover:bg-blue-700 transition-colors">
                                    View Details
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@section('scripts')
    <script>
        function increaseQuantity() {
            const quantityInput = document.getElementById('quantity');
            if (!quantityInput) {
                console.error('Quantity input not found');
                return;
            }
            
            const maxQuantity = parseInt(quantityInput.getAttribute('max'));
            const currentValue = parseInt(quantityInput.value) || 1;

            if (currentValue < maxQuantity) {
                quantityInput.value = currentValue + 1;
            }
        }

        function decreaseQuantity() {
            const quantityInput = document.getElementById('quantity');
            if (!quantityInput) {
                console.error('Quantity input not found');
                return;
            }
            
            const currentValue = parseInt(quantityInput.value) || 1;

            if (currentValue > 1) {
                quantityInput.value = currentValue - 1;
            }
        }

        // Ensure quantity input always has a valid value
        document.addEventListener('DOMContentLoaded', function() {
            const quantityInput = document.getElementById('quantity');
            if (quantityInput) {
                quantityInput.addEventListener('input', function() {
                    let value = parseInt(this.value);
                    const min = parseInt(this.getAttribute('min')) || 1;
                    const max = parseInt(this.getAttribute('max')) || 999;
                    
                    if (isNaN(value) || value < min) {
                        this.value = min;
                    } else if (value > max) {
                        this.value = max;
                    }
                });
            }
        });

        function buyNow() {
            // Create a form for immediate checkout
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route('checkout.direct') }}';

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';

            const productInput = document.createElement('input');
            productInput.type = 'hidden';
            productInput.name = 'product_id';
            productInput.value = '{{ $product->id }}';

            const quantityInput = document.createElement('input');
            quantityInput.type = 'hidden';
            quantityInput.name = 'quantity';
            quantityInput.value = document.getElementById('quantity').value;

            form.appendChild(csrfInput);
            form.appendChild(productInput);
            form.appendChild(quantityInput);
            document.body.appendChild(form);
            form.submit();
        }


        // function shareProduct() {
        //     if (navigator.share) {
        //         navigator.share({
        //             title: '{{ $product->name }}',
        //             text: '{{ $product->description }}',
        //             url: window.location.href
        //         });
        //     } else {
        //         // Fallback: copy to clipboard
        //         navigator.clipboard.writeText(window.location.href).then(() => {
        //             alert('Product link copied to clipboard!');
        //         });
        //     }
        // }
    </script>
@endsection
