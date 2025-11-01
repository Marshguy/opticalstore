@extends('layouts.master')

@section('title', 'OptiVision - Premium Optical Store & Eye Care Services')
@section('description', 'Discover premium eyewear, professional eye care, and the latest fashion trends. Expert
    opticians, wide selection of frames, and comprehensive eye exams.')

@section('content')
    <!-- Success/Error Messages -->
    @if (session('success'))
        <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-400 text-lg"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-700 font-medium">
                        {{ session('success') }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-400 text-lg"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700 font-medium">
                        {{ session('error') }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    <!-- Hero Section -->
    <section class="relative bg-gradient-to-br from-blue-50 to-indigo-100 overflow-hidden">
        <div class="absolute inset-0 bg-white/20"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Hero Content -->
                <div class="animate-fade-in">
                    <h1 class="font-playfair text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6">
                        See the World
                        <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                            Clearly
                        </span>
                    </h1>
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                        Experience exceptional vision with our premium eyewear collection and professional optical services.
                        From designer frames to cutting-edge lenses, we have everything you need for perfect sight.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('products') }}"
                            class="inline-flex items-center justify-center px-8 py-4 bg-gradient-primary text-white font-semibold rounded-lg hover:shadow-lg hover-scale transition-all duration-300">
                            <i class="fas fa-glasses mr-2"></i>
                            Shop Now
                        </a>
                        <a href="{{ route('services') }}#booking-form"
                            class="inline-flex items-center justify-center px-8 py-4 border-2 border-blue-600 text-blue-600 font-semibold rounded-lg hover:bg-blue-600 hover:text-white transition-all duration-300">
                            <i class="fas fa-eye mr-2"></i>
                            Book Eye Exam
                        </a>
                    </div>
                </div>

                <!-- Hero Image -->
                <div class="relative animate-slide-up">
                    <div class="bg-white rounded-2xl shadow-2xl p-8 hover-glow">
                        <img src="images/1.jpg" alt="Premium Eyewear Collection"
                            class="w-full h-80 object-cover rounded-xl">
                        <div
                            class="absolute -top-4 -right-4 bg-gradient-secondary text-white px-6 py-3 rounded-lg shadow-lg">
                            <span class="font-semibold">Free Eye Exam</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="font-playfair text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Why Choose OptiVision?
                </h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    We combine cutting-edge technology with personalized service to deliver exceptional optical care and
                    premium eyewear solutions.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="text-center p-8 rounded-xl bg-gradient-to-br from-blue-50 to-indigo-50 hover-scale">
                    <div class="w-16 h-16 bg-gradient-primary rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-user-md text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Expert Opticians</h3>
                    <p class="text-gray-600">
                        Our certified opticians have years of experience and are dedicated to providing personalized care
                        for your unique vision needs.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="text-center p-8 rounded-xl bg-gradient-to-br from-purple-50 to-pink-50 hover-scale">
                    <div class="w-16 h-16 bg-gradient-secondary rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-gem text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Premium Quality</h3>
                    <p class="text-gray-600">
                        We offer only the highest quality frames and lenses from leading brands, ensuring durability and
                        style that lasts.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="text-center p-8 rounded-xl bg-gradient-to-br from-green-50 to-teal-50 hover-scale">
                    <div class="w-16 h-16 bg-gradient-accent rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-microscope text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Advanced Technology</h3>
                    <p class="text-gray-600">
                        State-of-the-art equipment for precise eye exams and custom lens fitting ensures optimal vision
                        correction.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Categories -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="font-playfair text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Our Product Categories
                </h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    From prescription glasses to designer sunglasses, find the perfect eyewear to match your style and
                    vision needs.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($categories as $category)
                    <!-- Category {{ $loop->iteration }} -->
                    <div class="group cursor-pointer">
                        <a href="{{ route('products') }}?category={{ $category->id }}" class="block">
                            <div class="relative overflow-hidden rounded-xl hover-scale">
                                @if ($category->image)
                                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                                        class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-300">
                                @else
                                    @php
                                        $categoryIcons = [
                                            'prescription' => 'fas fa-glasses',
                                            'sunglasses' => 'fas fa-sun',
                                            'contact' => 'fas fa-eye',
                                            'blue light' => 'fas fa-desktop',
                                            'reading' => 'fas fa-book-open',
                                            'safety' => 'fas fa-hard-hat',
                                        ];

                                        $icon = 'fas fa-glasses'; // default
                                        foreach ($categoryIcons as $keyword => $categoryIcon) {
                                            if (str_contains(strtolower($category->name), $keyword)) {
                                                $icon = $categoryIcon;
                                                break;
                                            }
                                        }

                                        $gradients = [
                                            'from-blue-400 to-purple-500',
                                            'from-green-400 to-teal-500',
                                            'from-orange-400 to-red-500',
                                            'from-purple-400 to-pink-500',
                                            'from-indigo-400 to-blue-500',
                                            'from-yellow-400 to-orange-500',
                                        ];
                                        $gradient = $gradients[$loop->index % count($gradients)];
                                    @endphp
                                    <div
                                        class="w-full h-64 bg-gradient-to-br {{ $gradient }} group-hover:scale-110 transition-transform duration-300 flex items-center justify-center">
                                        <i class="{{ $icon }} text-6xl text-white"></i>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                                <div class="absolute bottom-4 left-4 text-white">
                                    <h3 class="text-xl font-bold mb-2">{{ $category->name }}</h3>
                                    <p class="text-sm opacity-90">{{ $category->products_count }}
                                        {{ Str::plural('product', $category->products_count) }}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <!-- Fallback if no categories -->
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-glasses text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-600 mb-2">No Categories Available</h3>
                        <p class="text-gray-500">Categories will appear here once they are added.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Services Content -->
                <div>
                    <h2 class="font-playfair text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                        Comprehensive Eye Care Services
                    </h2>
                    <p class="text-lg text-gray-600 mb-8">
                        Beyond just selling glasses, we provide complete eye care services to ensure your vision health and
                        comfort.
                    </p>

                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-eye text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-900 mb-2">Comprehensive Eye Exams</h3>
                                <p class="text-gray-600">Complete vision testing and eye health assessment using the latest
                                    technology.</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-tools text-purple-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-900 mb-2">Frame Fitting & Adjustment</h3>
                                <p class="text-gray-600">Professional fitting and ongoing adjustments to ensure perfect
                                    comfort and fit.</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-shield-alt text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-900 mb-2">Lens Technology</h3>
                                <p class="text-gray-600">Advanced lens options including anti-glare, blue light filtering,
                                    and progressive lenses.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <a href="{{ route('services') }}"
                            class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors duration-200">
                            Learn More About Our Services
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>

                <!-- Services Image -->
                <div class="relative">
                    <div class="bg-gradient-to-br from-blue-400 to-purple-500 rounded-2xl p-8 shadow-2xl">
                        <img src="images/eye.jpg" alt="Eye Exam" class="w-full h-80 object-cover rounded-xl">
                    </div>
                    <div class="absolute -bottom-6 -left-6 bg-white rounded-xl p-6 shadow-xl">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">1000+</p>
                                <p class="text-sm text-gray-600">Happy Customers</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection
