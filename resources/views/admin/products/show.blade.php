@extends('layouts.admin')

@section('title', 'Product Details - OptiVision Admin')
@section('header', 'Product Details')

@section('content')
<div class="space-y-6">
    <!-- Back Button -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.products.index') }}" class="flex items-center text-gray-600 hover:text-gray-900 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to Products
        </a>
        <div class="flex space-x-3">
            <a href="{{ route('admin.products.edit', $product->id) }}" 
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit Product
            </a>
            <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete {{ $product->name }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    <i class="fas fa-trash mr-2"></i>Delete Product
                </button>
            </form>
        </div>
    </div>

    <!-- Product Details -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Product Image -->
                <div>
                    <div class="aspect-square bg-gray-100 rounded-lg flex items-center justify-center">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                 class="w-full h-full object-cover rounded-lg">
                        @else
                            <div class="text-center text-gray-500">
                                <i class="fas fa-glasses text-6xl mb-4"></i>
                                <p>No image available</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Product Information -->
                <div class="space-y-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>
                        <div class="flex items-center space-x-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                {{ $product->category ? $product->category->name : 'No Category' }}
                            </span>
                            @if($product->subcategory)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                                    {{ $product->subcategory->name }}
                                </span>
                            @endif
                            @if($product->status === 'active')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>Active
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times-circle mr-1"></i>Inactive
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="text-sm text-gray-600">Price</div>
                            <div class="text-2xl font-bold text-gray-900">Rs. {{ number_format($product->price, 2) }}</div>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="text-sm text-gray-600">Stock</div>
                            <div class="text-2xl font-bold text-gray-900">{{ $product->stock_quantity }}</div>
                            <div class="text-sm mt-1">
                                @if($product->stock_quantity > 10)
                                    <span class="text-green-600">In Stock</span>
                                @elseif($product->stock_quantity > 0)
                                    <span class="text-yellow-600">Low Stock</span>
                                @else
                                    <span class="text-red-600">Out of Stock</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($product->description)
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Description</h3>
                            <p class="text-gray-700 leading-relaxed">{{ $product->description }}</p>
                        </div>
                    @endif

                    <!-- Product Meta -->
                    <div class="border-t pt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Product Information</h3>
                        <div class="grid grid-cols-1 gap-4">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Product ID:</span>
                                <span class="text-gray-900 font-medium">{{ $product->id }}</span>
                            </div>
                            @if($product->brand)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Brand:</span>
                                    <span class="text-gray-900 font-medium">{{ $product->brand }}</span>
                                </div>
                            @endif
                            @if($product->model)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Model:</span>
                                    <span class="text-gray-900 font-medium">{{ $product->model }}</span>
                                </div>
                            @endif
                            @if($product->frame_material)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Frame Material:</span>
                                    <span class="text-gray-900 font-medium">{{ $product->frame_material }}</span>
                                </div>
                            @endif
                            @if($product->lens_material)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Lens Material:</span>
                                    <span class="text-gray-900 font-medium">{{ $product->lens_material }}</span>
                                </div>
                            @endif
                            @if($product->gender)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Gender:</span>
                                    <span class="text-gray-900 font-medium">{{ $product->gender }}</span>
                                </div>
                            @endif
                            @if($product->color)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Color:</span>
                                    <span class="text-gray-900 font-medium">{{ $product->color }}</span>
                                </div>
                            @endif
                            @if($product->size)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Size:</span>
                                    <span class="text-gray-900 font-medium">{{ $product->size }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between">
                                <span class="text-gray-600">Featured:</span>
                                <span class="text-gray-900 font-medium">{{ $product->is_featured ? 'Yes' : 'No' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Created:</span>
                                <span class="text-gray-900 font-medium">{{ $product->created_at->format('F j, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Last Updated:</span>
                                <span class="text-gray-900 font-medium">{{ $product->updated_at->format('F j, Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
