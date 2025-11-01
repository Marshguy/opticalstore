@extends('layouts.master')

@section('title', 'About OptiVision - Your Trusted Optical Care Partner')
@section('description', 'Learn about OptiVision\'s mission, values, and commitment to providing exceptional optical care. Meet our experienced team and discover our story.')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="font-playfair text-4xl md:text-5xl font-bold mb-4">
                About OptiVision
            </h1>
            <p class="text-xl opacity-90 max-w-2xl mx-auto">
                Your trusted partner in optical care for over 15 years, committed to helping you see the world clearly.
            </p>
        </div>
    </div>
</section>
<!-- Our Story -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="font-playfair text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                    Our Story
                </h2>
                <p class="text-lg text-gray-600 mb-6">
                    Founded in 2008, OptiVision began as a small family-owned optical shop with a simple mission: to provide exceptional eye care and quality eyewear to our community. What started as a dream has grown into a trusted name in optical services.
                </p>
                <p class="text-lg text-gray-600 mb-6">
                    Over the years, we've expanded our services and updated our technology, but our core values remain the same. We believe that everyone deserves access to clear vision and personalized care that fits their lifestyle and budget.
                </p>
                <p class="text-lg text-gray-600 mb-8">
                    Today, we're proud to serve thousands of satisfied customers who trust us with their vision needs. Our commitment to excellence and innovation continues to drive us forward.
                </p>
                <div class="flex space-x-8">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600">15+</div>
                        <div class="text-sm text-gray-600">Years Experience</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600">5000+</div>
                        <div class="text-sm text-gray-600">Happy Customers</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600">99%</div>
                        <div class="text-sm text-gray-600">Satisfaction Rate</div>
                    </div>
                </div>
            </div>
            <div class="relative">
                <img src="images/shop.jpg"
                     alt="OptiVision Store"
                     class="w-full h-96 object-cover rounded-2xl shadow-2xl">
                <div class="absolute -top-6 -left-6 bg-white rounded-xl p-6 shadow-xl">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-store text-blue-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">Est. 2008</p>
                            <p class="text-sm text-gray-600">Family Owned</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Values -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="font-playfair text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Our Mission & Values
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                We're driven by a passion for helping people see better and feel confident in their eyewear choices.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Value 1 -->
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-heart text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Compassionate Care</h3>
                <p class="text-gray-600">
                    We treat every customer with empathy and understanding, recognizing that vision is personal and important.
                </p>
            </div>

            <!-- Value 2 -->
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-star text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Excellence</h3>
                <p class="text-gray-600">
                    We strive for excellence in everything we do, from the products we offer to the services we provide.
                </p>
            </div>

            <!-- Value 3 -->
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-lightbulb text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Innovation</h3>
                <p class="text-gray-600">
                    We embrace new technologies and techniques to provide the best possible outcomes for our customers.
                </p>
            </div>

            <!-- Value 4 -->
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-handshake text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Integrity</h3>
                <p class="text-gray-600">
                    We believe in honest, transparent service and always act in our customers' best interests.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="font-playfair text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Meet Our Expert Team
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Our experienced professionals are dedicated to providing you with the highest quality optical care and service.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Team Member 1 -->
            <div class="text-center group">
                <div class="relative overflow-hidden rounded-2xl mb-6">
                    <img src="images/d1.jpg"
                         alt="Dr. Sarah Johnson"
                         class="w-full h-80 object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Dr. Sarah Johnson</h3>
                <p class="text-blue-600 font-semibold mb-3">Licensed Optician</p>
                <p class="text-gray-600 mb-4">
                    With over 12 years of experience, Dr. Johnson specializes in comprehensive eye exams and complex prescription fitting.
                </p>
                <div class="flex justify-center space-x-4">
                    <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors duration-200">
                        <i class="fab fa-linkedin"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors duration-200">
                        <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </div>

            <!-- Team Member 2 -->
            <div class="text-center group">
                <div class="relative overflow-hidden rounded-2xl mb-6">
                    <img src="images/eye.jpg"
                         alt="Michael Chen"
                         class="w-full h-80 object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Michael Chen</h3>
                <p class="text-blue-600 font-semibold mb-3">Frame Specialist</p>
                <p class="text-gray-600 mb-4">
                    Michael's expertise in frame selection and fitting ensures that every customer finds the perfect eyewear for their face and lifestyle.
                </p>
                <div class="flex justify-center space-x-4">
                    <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors duration-200">
                        <i class="fab fa-linkedin"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors duration-200">
                        <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </div>

            <!-- Team Member 3 -->
            <div class="text-center group">
                <div class="relative overflow-hidden rounded-2xl mb-6">
                    <img src="images/d2.jpg"
                         alt="Emily Rodriguez"
                         class="w-full h-80 object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Emily Rodriguez</h3>
                <p class="text-blue-600 font-semibold mb-3">Contact Lens Specialist</p>
                <p class="text-gray-600 mb-4">
                    Emily specializes in contact lens fitting and training, helping customers transition to comfortable lens wear.
                </p>
                <div class="flex justify-center space-x-4">
                    <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors duration-200">
                        <i class="fab fa-linkedin"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors duration-200">
                        <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>


@endsection
