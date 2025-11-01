@extends('layouts.master')

@section('title', '404 - Page Not Found | OptiVision')
@section('description', 'The page you are looking for could not be found. Return to OptiVision for premium optical care and eyewear.')

@section('content')
<section class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center py-20">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="animate-fade-in">
            <!-- Error Icon -->
            <div class="mb-8">
                <div class="w-32 h-32 bg-gradient-primary rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-eye-slash text-white text-5xl"></i>
                </div>
                <h1 class="font-playfair text-6xl md:text-8xl font-bold text-gray-900 mb-4">404</h1>
                <h2 class="text-2xl md:text-3xl font-semibold text-gray-800 mb-6">Page Not Found</h2>
            </div>
            
            <!-- Error Message -->
            <div class="mb-8">
                <p class="text-lg text-gray-600 mb-4">
                    Oops! It looks like this page has vanished from sight. Just like a misplaced pair of glasses, 
                    sometimes things go missing.
                </p>
                <p class="text-gray-500">
                    Don't worry though – we'll help you find what you're looking for!
                </p>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-8 py-4 bg-gradient-primary text-white font-semibold rounded-lg hover:shadow-lg hover-scale transition-all duration-300">
                    <i class="fas fa-home mr-2"></i>
                    Back to Home
                </a>
                <a href="{{ route('products') }}" class="inline-flex items-center justify-center px-8 py-4 border-2 border-blue-600 text-blue-600 font-semibold rounded-lg hover:bg-blue-600 hover:text-white transition-all duration-300">
                    <i class="fas fa-glasses mr-2"></i>
                    Shop Eyewear
                </a>
            </div>
            
            <!-- Quick Links -->
            <div class="bg-white rounded-2xl shadow-xl p-8 glass-effect">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Quick Links</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a href="{{ route('services') }}" class="text-blue-600 hover:text-blue-700 transition-colors duration-200">
                        <i class="fas fa-eye mr-2"></i>
                        Eye Exams
                    </a>
                    <a href="{{ route('contact') }}" class="text-blue-600 hover:text-blue-700 transition-colors duration-200">
                        <i class="fas fa-phone mr-2"></i>
                        Contact Us
                    </a>
                    <a href="{{ route('about') }}" class="text-blue-600 hover:text-blue-700 transition-colors duration-200">
                        <i class="fas fa-info-circle mr-2"></i>
                        About Us
                    </a>
                    <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-700 transition-colors duration-200">
                        <i class="fas fa-search mr-2"></i>
                        Search
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
