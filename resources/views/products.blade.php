@extends('layouts.master')

@section('title', 'Premium Eyewear Collection - OptiVision')
@section('description', 'Browse our extensive collection of prescription glasses, designer sunglasses, contact lenses, and blue light glasses. Find the perfect eyewear for your style and needs.')
@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;
@endphp
@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="font-playfair text-4xl md:text-5xl font-bold mb-4">
                Premium Eyewear Collection
            </h1>
            <p class="text-xl opacity-90 max-w-2xl mx-auto">
                Discover our curated selection of high-quality frames, lenses, and accessories designed to enhance your vision and style.
            </p>
        </div>
    </div>
</section>
<!-- Filter and Search Section -->
<section class="bg-white py-8 border-b border-gray-200 sticky top-16 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('products') }}" class="flex flex-col lg:flex-row gap-4 items-center justify-between">
            <!-- Search Bar -->
            <div class="relative w-full lg:flex-1 max-w-md min-w-0">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search for frames, brands, categories, or styles..."
                       class="w-full pl-10 pr-12 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <button type="submit" class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-blue-600 text-white px-3 py-1 rounded-md hover:bg-blue-700 transition-colors">
                    <i class="fas fa-search text-sm"></i>
                </button>
            </div>

            <!-- Filter Buttons - Horizontal Scroll -->
            <div class="relative w-full lg:flex-2 max-w-2xl min-w-0">
                <div class="flex gap-2 overflow-x-auto scrollbar-hide pb-2" style="scrollbar-width: none; -ms-overflow-style: none;">
                    <button type="submit" name="category" value="" class="flex-shrink-0 px-4 py-2 {{ !request('category') ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700' }} rounded-lg hover:bg-blue-700 hover:text-white transition-colors duration-200 whitespace-nowrap">
                        All Products
                    </button>
                    @foreach($categories as $category)
                        <button type="submit" name="category" value="{{ $category->id }}" class="flex-shrink-0 px-4 py-2 {{ request('category') == $category->id ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700' }} rounded-lg hover:bg-blue-700 hover:text-white transition-colors duration-200 whitespace-nowrap">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>
                <!-- Scroll indicator (hide on mobile) -->
                <div class="hidden sm:block absolute right-0 top-0 bottom-0 w-8 bg-gradient-to-l from-white to-transparent pointer-events-none opacity-50"></div>
            </div>

            <!-- Sort Options -->
            <div class="w-full lg:w-auto min-w-0">
                <select name="sort" onchange="this.form.submit()" class="w-full lg:w-auto px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Sort by Name</option>
                    <option value="price" {{ request('sort') == 'price' ? 'selected' : '' }}>Sort by Price</option>
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                    <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Popular</option>
                </select>
            </div>
        </form>
    </div>
</section>

<!-- Add custom scrollbar styles -->
<style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

<!-- Products Grid -->
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach($products as $product)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover-glow hover-scale group">
                    <div class="relative overflow-hidden">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://images.unsplash.com/photo-1574258495973-f010dfbb5371?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80' }}"
                             alt="{{ $product->name }}"
                             class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-300">

                        @if($product->is_featured)
                            <div class="absolute top-4 left-4 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                Featured
                            </div>
                        @endif

                        @if($product->stock_quantity == 0)
                            <div class="absolute top-4 left-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                Out of Stock
                            </div>
                        @endif

                        <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <button class="bg-white p-2 rounded-full shadow-md hover:bg-gray-50">
                                <i class="fas fa-heart text-gray-600"></i>
                            </button>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="font-semibold text-gray-900 mb-2">{{ $product->name }}</h3>
                        @if($product->description)
                            <p class="text-sm text-gray-600 mb-3">
                                {{ Str::limit($product->description, 50) }}
                            </p>
                        @endif

                        @if($product->category)
                            <p class="text-xs text-blue-600 mb-2">{{ $product->category->name }}</p>
                        @endif

                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <span class="text-lg font-bold text-gray-900">Rs.{{ number_format($product->price, 2) }}</span>
                            </div>
                            @if($product->stock_quantity > 0)
                                <a href="{{ route('products.show', $product) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                                    View Details
                                </a>
                            @else
                                <button disabled class="bg-gray-400 text-white px-4 py-2 rounded-lg cursor-not-allowed">
                                    Out of Stock
                                </button>
                            @endif
                        </div>

                        <div class="mt-4 flex items-center justify-between">
                            <div class="text-xs text-gray-500">
                                Stock: {{ $product->stock_quantity }}
                            </div>
                            @if($product->status == 'active')
                                <div class="flex text-yellow-400">
                                    <i class="fas fa-star text-xs"></i>
                                    <i class="fas fa-star text-xs"></i>
                                    <i class="fas fa-star text-xs"></i>
                                    <i class="fas fa-star text-xs"></i>
                                    <i class="fas fa-star text-xs"></i>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $products->appends(request()->query())->links() }}
            </div>
        @else
            <!-- No Products Found -->
            <div class="text-center py-12">
                <div class="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-glasses text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No products found</h3>
                <p class="text-gray-600 mb-6">Try adjusting your search or filter criteria.</p>
                <a href="{{ route('products') }}" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors duration-200">
                    View All Products
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shipping-fast text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Free Shipping</h3>
                <p class="text-gray-600">Free shipping on orders over $50. Fast and secure delivery to your door.</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-undo text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Easy Returns</h3>
                <p class="text-gray-600">30-day return policy. Not satisfied? Return for a full refund.</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-certificate text-purple-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Quality Guarantee</h3>
                <p class="text-gray-600">All products come with our quality guarantee and warranty protection.</p>
            </div>
        </div>
    </div>
</section>
@endsection
