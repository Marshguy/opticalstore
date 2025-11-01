@extends('layouts.admin')

@section('title', 'Subcategory Details - OptiVision Admin')
@section('header', 'Subcategory Details')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ $subcategory->name }}</h2>
            <p class="text-gray-600">Subcategory information and related products</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.subcategories.edit', $subcategory) }}" 
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <a href="{{ route('admin.subcategories.index') }}" 
               class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to List
            </a>
        </div>
    </div>

    <!-- Subcategory Information -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Subcategory Information</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Image -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Image</label>
                    @if($subcategory->image)
                        <div class="w-32 h-32 bg-gray-200 rounded-lg flex items-center justify-center overflow-hidden">
                            <img src="{{ Storage::url($subcategory->image) }}" 
                                 alt="{{ $subcategory->name }}" 
                                 class="w-full h-full object-cover">
                        </div>
                    @else
                        <div class="w-32 h-32 bg-gray-200 rounded-lg flex items-center justify-center">
                            <i class="fas fa-tag text-gray-400 text-2xl"></i>
                        </div>
                    @endif
                </div>

                <!-- Details -->
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                        <p class="text-gray-900">{{ $subcategory->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Parent Category</label>
                        <p class="text-gray-900">{{ $subcategory->category->name }}</p>
                    </div>
                   
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                     {{ $subcategory->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            <i class="fas fa-{{ $subcategory->status == 'active' ? 'check' : 'times' }} mr-1"></i>
                            {{ ucfirst($subcategory->status) }}
                        </span>
                    </div>
                   
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Total Products</label>
                        <p class="text-gray-900">{{ $subcategory->products_count ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- Description -->
            @if($subcategory->description)
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-gray-900">{{ $subcategory->description }}</p>
                    </div>
                </div>
            @endif

           
        </div>
    </div>

    
</div>
@endsection
