@extends('layouts.admin')

@section('title', 'View Category - OptiVision Admin')
@section('header', 'View Category')

@section('content')
<div class="space-y-6">
    <!-- Back Button -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.categories.index') }}" class="flex items-center text-gray-600 hover:text-gray-900 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to Categories
        </a>
        <div class="flex space-x-3">
            <a href="{{ route('admin.categories.edit', $category) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit Category
            </a>
        </div>
    </div>

    <!-- Category Information -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="p-6">
           

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Category Details -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category Name</label>
                        <p class="text-gray-900 font-medium">{{ $category->name }}</p>
                    </div>


                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $category->status_badge }}">
                            {{ $category->status_text }}
                        </span>
                    </div>

                </div>

                <!-- Category Image -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Category Image</label>
                    @if($category->image)
                        <div class="relative">
                            <img src="{{ asset('storage/' . $category->image) }}" 
                                 alt="{{ $category->name }}" 
                                 class="w-full h-64 object-cover rounded-lg border border-gray-300">
                        </div>
                    @else
                        <div class="w-full h-64 bg-gray-100 rounded-lg border border-gray-300 flex items-center justify-center">
                            <div class="text-center">
                                <i class="fas fa-image text-4xl text-gray-400 mb-2"></i>
                                <p class="text-gray-500">No image uploaded</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Description -->
            @if($category->description)
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <p class="text-gray-600 leading-relaxed">{{ $category->description }}</p>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
