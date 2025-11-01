<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'OptiVision - Premium Optical Store')</title>
    <meta name="description" content="@yield('description', 'Discover premium eyewear, sunglasses, and optical services. Expert eye care and the latest fashion trends in eyewear.')">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <style>
        .font-inter { font-family: 'Inter', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Smooth animations */
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-slide-up {
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Custom gradient backgrounds */
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .bg-gradient-secondary {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .bg-gradient-accent {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        /* Glass effect */
        .glass-effect {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Hover effects */
        .hover-scale {
            transition: transform 0.3s ease;
        }
        .hover-scale:hover {
            transform: scale(1.05);
        }

        .hover-glow {
            transition: box-shadow 0.3s ease;
        }
        .hover-glow:hover {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        /* Responsive navigation improvements */
        @media (max-width: 640px) {
            .nav-logo-text {
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            .nav-logo-text {
                font-size: 0.9rem;
            }
        }

        /* Smooth menu transitions */
        #mobile-menu, #tablet-menu {
            transition: all 0.3s ease-in-out;
        }

        /* Prevent horizontal scroll on mobile */
        @media (max-width: 768px) {
            body {
                overflow-x: hidden;
            }
        }

        /* Responsive text truncation */
        .truncate-mobile {
            max-width: 100px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        @media (min-width: 640px) {
            .truncate-mobile {
                max-width: 150px;
            }
        }
    </style>
</head>
<body class="font-inter bg-white text-gray-900 antialiased">
    <!-- Navigation -->
    <nav class="bg-white/95 backdrop-blur-md shadow-sm fixed w-full top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-6 xl:px-8">
            <div class="flex justify-between items-center h-14 sm:h-16">
                <!-- Logo -->
                <div class="flex items-center flex-shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <div class="w-6 h-6 sm:w-8 sm:h-8 bg-gradient-primary rounded-full flex items-center justify-center">
                            <i class="fas fa-eye text-white text-xs sm:text-sm"></i>
                        </div>
                        <span class="font-playfair text-lg sm:text-xl font-bold text-gray-900 nav-logo-text">OptiVision</span>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden lg:flex items-center space-x-6 xl:space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 transition-colors duration-200 text-sm xl:text-base font-medium px-3 py-2 rounded-lg hover:bg-blue-50 @if(Route::currentRouteName() === 'home') text-blue-600 bg-blue-50 @endif">
                        Home
                    </a>
                    <a href="{{ route('products') }}" class="text-gray-700 hover:text-blue-600 transition-colors duration-200 text-sm xl:text-base font-medium px-3 py-2 rounded-lg hover:bg-blue-50 @if(Route::currentRouteName() === 'products') text-blue-600 bg-blue-50 @endif">
                        Products
                    </a>
                    <a href="{{ route('services') }}" class="text-gray-700 hover:text-blue-600 transition-colors duration-200 text-sm xl:text-base font-medium px-3 py-2 rounded-lg hover:bg-blue-50 @if(Route::currentRouteName() === 'services') text-blue-600 bg-blue-50 @endif">
                        Services
                    </a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-600 transition-colors duration-200 text-sm xl:text-base font-medium px-3 py-2 rounded-lg hover:bg-blue-50 @if(Route::currentRouteName() === 'about') text-blue-600 bg-blue-50 @endif">
                        About
                    </a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-blue-600 transition-colors duration-200 text-sm xl:text-base font-medium px-3 py-2 rounded-lg hover:bg-blue-50 @if(Route::currentRouteName() === 'contact') text-blue-600 bg-blue-50 @endif">
                        Contact
                    </a>
                </div>

                <!-- Tablet Navigation (md breakpoint) -->
                <div class="hidden md:flex lg:hidden items-center space-x-4">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 transition-colors duration-200 text-sm font-medium px-2 py-1 rounded @if(Route::currentRouteName() === 'home') text-blue-600 @endif">
                        Home
                    </a>
                    <a href="{{ route('products') }}" class="text-gray-700 hover:text-blue-600 transition-colors duration-200 text-sm font-medium px-2 py-1 rounded @if(Route::currentRouteName() === 'products') text-blue-600 @endif">
                        Products
                    </a>
                    <a href="{{ route('services') }}" class="text-gray-700 hover:text-blue-600 transition-colors duration-200 text-sm font-medium px-2 py-1 rounded @if(Route::currentRouteName() === 'services') text-blue-600 @endif">
                        Services
                    </a>
                </div>

                <!-- Right Side Navigation -->
                <div class="flex items-center space-x-2 sm:space-x-3 lg:space-x-4">
                    <!-- Search -->
                    <button class="p-2 text-gray-400 hover:text-gray-600 transition-colors duration-200 rounded-lg hover:bg-gray-100" title="Search">
                        <i class="fas fa-search text-sm"></i>
                    </button>


                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="p-2 text-gray-400 hover:text-gray-600 transition-colors duration-200 relative rounded-lg hover:bg-gray-100" title="Shopping Cart">
                        <i class="fas fa-shopping-cart text-sm"></i>
                        @php
                            $cartCount = 0;
                            if (session()->has('cart')) {
                                $cartCount = array_sum(array_column(session()->get('cart'), 'quantity'));
                            }
                        @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 sm:w-5 sm:h-5 flex items-center justify-center leading-none" style="font-size: 10px;">{{ $cartCount }}</span>
                        @endif
                    </a>

                    <!-- User Menu -->
                    @auth
                        <div class="relative">
                            <button onclick="toggleUserMenu()" class="flex items-center space-x-1 text-gray-700 hover:text-blue-600 transition-colors duration-200 px-2 py-1 rounded-lg hover:bg-gray-100">
                                <i class="fas fa-user-circle text-sm"></i>
                                <span class="hidden sm:inline-block text-sm truncate-mobile">{{ Auth::user()->name }}</span>
                                <i class="fas fa-chevron-down text-xs ml-1"></i>
                            </button>

                            <!-- User Dropdown -->
                            <div id="user-menu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-50">
                                <a href="{{ route('profile.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-200">
                                    <i class="fas fa-tachometer-alt w-4 mr-2"></i>Dashboard
                                </a>
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-200">
                                    <i class="fas fa-user w-4 mr-2"></i>Profile
                                </a>
                                <a href="{{ route('cart.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-200">
                                    <i class="fas fa-shopping-cart w-4 mr-2"></i>My Cart
                                </a>
                                <hr class="my-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-200">
                                        <i class="fas fa-sign-out-alt w-4 mr-2"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-block text-gray-700 hover:text-blue-600 transition-colors duration-200 text-sm font-medium px-3 py-2 rounded-lg hover:bg-gray-100">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-3 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200 text-sm font-medium">
                            <span class="hidden sm:inline">Sign Up</span>
                            <i class="fas fa-user-plus sm:hidden"></i>
                        </a>
                    @endauth

                    <!-- Mobile Menu Button -->
                    <button class="md:hidden p-2 text-gray-400 hover:text-gray-600 transition-colors duration-200 rounded-lg hover:bg-gray-100" onclick="toggleMobileMenu()" aria-label="Toggle mobile menu">
                        <i id="mobile-menu-icon" class="fas fa-bars text-sm"></i>
                    </button>

                    <!-- Tablet Menu Button (for remaining items) -->
                    <button class="hidden md:flex lg:hidden p-2 text-gray-400 hover:text-gray-600 transition-colors duration-200 rounded-lg hover:bg-gray-100" onclick="toggleTabletMenu()" aria-label="Toggle tablet menu">
                        <i id="tablet-menu-icon" class="fas fa-ellipsis-v text-sm"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation -->
            <div id="mobile-menu" class="md:hidden hidden border-t border-gray-100 bg-white/95 backdrop-blur-md">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <a href="{{ route('home') }}" class="block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors duration-200 rounded-lg text-base font-medium @if(Route::currentRouteName() === 'home') text-blue-600 bg-blue-50 @endif">
                        <i class="fas fa-home w-5 mr-3"></i>Home
                    </a>
                    <a href="{{ route('products') }}" class="block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors duration-200 rounded-lg text-base font-medium @if(Route::currentRouteName() === 'products') text-blue-600 bg-blue-50 @endif">
                        <i class="fas fa-glasses w-5 mr-3"></i>Products
                    </a>
                    <a href="{{ route('services') }}" class="block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors duration-200 rounded-lg text-base font-medium @if(Route::currentRouteName() === 'services') text-blue-600 bg-blue-50 @endif">
                        <i class="fas fa-tools w-5 mr-3"></i>Services
                    </a>
                    <a href="{{ route('about') }}" class="block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors duration-200 rounded-lg text-base font-medium @if(Route::currentRouteName() === 'about') text-blue-600 bg-blue-50 @endif">
                        <i class="fas fa-info-circle w-5 mr-3"></i>About
                    </a>
                    <a href="{{ route('contact') }}" class="block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors duration-200 rounded-lg text-base font-medium @if(Route::currentRouteName() === 'contact') text-blue-600 bg-blue-50 @endif">
                        <i class="fas fa-phone w-5 mr-3"></i>Contact
                    </a>

                    @guest
                        <div class="pt-2 border-t border-gray-200 mt-2">
                            <a href="{{ route('login') }}" class="block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors duration-200 rounded-lg text-base font-medium">
                                <i class="fas fa-sign-in-alt w-5 mr-3"></i>Login
                            </a>
                            <a href="{{ route('register') }}" class="block px-3 py-2 text-blue-600 hover:text-blue-700 hover:bg-blue-50 transition-colors duration-200 rounded-lg text-base font-medium">
                                <i class="fas fa-user-plus w-5 mr-3"></i>Sign Up
                            </a>
                        </div>
                    @endguest
                </div>
            </div>

            <!-- Tablet Menu (for overflow items) -->
            <div id="tablet-menu" class="hidden md:block lg:hidden border-t border-gray-100 bg-white/95 backdrop-blur-md">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <a href="{{ route('about') }}" class="block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors duration-200 rounded-lg text-sm font-medium @if(Route::currentRouteName() === 'about') text-blue-600 bg-blue-50 @endif">
                        <i class="fas fa-info-circle w-4 mr-2"></i>About
                    </a>
                    <a href="{{ route('contact') }}" class="block px-3 py-2 text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-colors duration-200 rounded-lg text-sm font-medium @if(Route::currentRouteName() === 'contact') text-blue-600 bg-blue-50 @endif">
                        <i class="fas fa-phone w-4 mr-2"></i>Contact
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-14 sm:pt-16">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-8 bg-gradient-primary rounded-full flex items-center justify-center">
                            <i class="fas fa-eye text-white text-sm"></i>
                        </div>
                        <span class="font-playfair text-xl font-bold">OptiVision</span>
                    </div>
                    <p class="text-gray-400 mb-4">
                        Your trusted partner for premium eyewear and professional optical services. Experience the difference with our expert care and cutting-edge technology.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white transition-colors duration-200">Home</a></li>
                        <li><a href="{{ route('products') }}" class="text-gray-400 hover:text-white transition-colors duration-200">Products</a></li>
                        <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-white transition-colors duration-200">Services</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-white transition-colors duration-200">About Us</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white transition-colors duration-200">Contact</a></li>
                    </ul>
                </div>

                <!-- Categories -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Categories</h3>
                    <ul class="space-y-2">
                        @forelse($footerCategories as $category)
                            <li>
                                <a href="{{ route('products', ['category' => $category->slug]) }}"
                                   class="text-gray-400 hover:text-white transition-colors duration-200">
                                    {{ $category->name }}
                                </a>
                            </li>
                        @empty
                            <li><a href="{{ route('products') }}" class="text-gray-400 hover:text-white transition-colors duration-200">Prescription Glasses</a></li>
                            <li><a href="{{ route('products') }}" class="text-gray-400 hover:text-white transition-colors duration-200">Sunglasses</a></li>
                            <li><a href="{{ route('products') }}" class="text-gray-400 hover:text-white transition-colors duration-200">Contact Lenses</a></li>
                            <li><a href="{{ route('products') }}" class="text-gray-400 hover:text-white transition-colors duration-200">Blue Light Glasses</a></li>
                            <li><a href="{{ route('products') }}" class="text-gray-400 hover:text-white transition-colors duration-200">Reading Glasses</a></li>
                        @endforelse
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Contact Info</h3>
                    <div class="space-y-3">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-map-marker-alt text-blue-400"></i>
                            <span class="text-gray-400">Kawasoti, Nawalpur</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-phone text-blue-400"></i>
                            <span class="text-gray-400">+977 9812211443</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-blue-400"></i>
                            <span class="text-gray-400">info@optivision.com</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-clock text-blue-400"></i>
                            <span class="text-gray-400">Sun-Fri: 9AM-6PM</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-8 pt-8 text-center">
                <p class="text-gray-400">
                    © {{ date('Y') }} OptiVision. All rights reserved. |
                    <a href="#" class="hover:text-white transition-colors duration-200">Privacy Policy</a> |
                    <a href="#" class="hover:text-white transition-colors duration-200">Terms of Service</a>
                </p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        function toggleUserMenu() {
            const userMenu = document.getElementById('user-menu');

            if (userMenu.classList.contains('hidden')) {
                userMenu.classList.remove('hidden');
            } else {
                userMenu.classList.add('hidden');
            }
        }

        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            const menuIcon = document.getElementById('mobile-menu-icon');

            if (mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.remove('hidden');
                menuIcon.classList.remove('fa-bars');
                menuIcon.classList.add('fa-times');
            } else {
                mobileMenu.classList.add('hidden');
                menuIcon.classList.remove('fa-times');
                menuIcon.classList.add('fa-bars');
            }
        }

        function toggleTabletMenu() {
            const tabletMenu = document.getElementById('tablet-menu');
            const menuIcon = document.getElementById('tablet-menu-icon');

            if (tabletMenu.classList.contains('hidden')) {
                tabletMenu.classList.remove('hidden');
                menuIcon.classList.remove('fa-ellipsis-v');
                menuIcon.classList.add('fa-times');
            } else {
                tabletMenu.classList.add('hidden');
                menuIcon.classList.remove('fa-times');
                menuIcon.classList.add('fa-ellipsis-v');
            }
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobile-menu');
            const tabletMenu = document.getElementById('tablet-menu');
            const userMenu = document.getElementById('user-menu');
            const mobileMenuButton = event.target.closest('button[onclick="toggleMobileMenu()"]');
            const tabletMenuButton = event.target.closest('button[onclick="toggleTabletMenu()"]');
            const userMenuButton = event.target.closest('button[onclick="toggleUserMenu()"]');

            // Close mobile menu if clicked outside
            if (!mobileMenuButton && !mobileMenu.contains(event.target)) {
                mobileMenu.classList.add('hidden');
                const mobileIcon = document.getElementById('mobile-menu-icon');
                mobileIcon.classList.remove('fa-times');
                mobileIcon.classList.add('fa-bars');
            }

            // Close tablet menu if clicked outside
            if (!tabletMenuButton && !tabletMenu.contains(event.target)) {
                tabletMenu.classList.add('hidden');
                const tabletIcon = document.getElementById('tablet-menu-icon');
                tabletIcon.classList.remove('fa-times');
                tabletIcon.classList.add('fa-ellipsis-v');
            }

            // Close user menu if clicked outside
            if (userMenu && !userMenuButton && !userMenu.contains(event.target)) {
                userMenu.classList.add('hidden');
            }
        });

        // Close menus when screen size changes
        window.addEventListener('resize', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            const tabletMenu = document.getElementById('tablet-menu');
            const userMenu = document.getElementById('user-menu');

            // Close mobile menu on larger screens
            if (window.innerWidth >= 768) {
                mobileMenu.classList.add('hidden');
                const mobileIcon = document.getElementById('mobile-menu-icon');
                mobileIcon.classList.remove('fa-times');
                mobileIcon.classList.add('fa-bars');
            }

            // Close tablet menu on larger screens
            if (window.innerWidth >= 1024) {
                tabletMenu.classList.add('hidden');
                const tabletIcon = document.getElementById('tablet-menu-icon');
                tabletIcon.classList.remove('fa-times');
                tabletIcon.classList.add('fa-ellipsis-v');
            }

            // Close user menu on screen resize
            if (userMenu) {
                userMenu.classList.add('hidden');
            }
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Add scroll effect to navbar
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('nav');
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-lg');
                navbar.classList.remove('shadow-sm');
            } else {
                navbar.classList.add('shadow-sm');
                navbar.classList.remove('shadow-lg');
            }
        });
    </script>

    @stack('scripts')
    @yield('scripts')
</body>
</html>
