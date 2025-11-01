@extends('layouts.master')

@section('title', 'Contact OptiVision - Get in Touch for Optical Care')
@section('description', 'Contact OptiVision for appointments, questions, or optical services. Find our location, hours, and get in touch with our expert team.')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-green-600 to-teal-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="font-playfair text-4xl md:text-5xl font-bold mb-4">
                Contact Us
            </h1>
            <p class="text-xl opacity-90 max-w-2xl mx-auto">
                We're here to help with all your optical needs. Get in touch with our friendly team today.
            </p>
        </div>
    </div>
</section>


<!-- Contact Form & Map -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Form -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <h2 class="font-playfair text-3xl font-bold text-gray-900 mb-6">
                    Send Us a Message
                </h2>
                <p class="text-gray-600 mb-8">
                    Have a question or need to schedule an appointment? Fill out the form below and we'll get back to you within 24 hours.
                </p>

                <form class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                            <input type="text" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter your first name">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                            <input type="text" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter your last name">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                        <input type="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter your email address">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter your phone number">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Subject *</label>
                        <select required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select a subject</option>
                            <option value="appointment">Schedule Appointment</option>
                            <option value="prescription">Prescription Inquiry</option>
                            <option value="product">Product Information</option>
                            <option value="insurance">Insurance Questions</option>
                            <option value="repair">Repair Services</option>
                            <option value="general">General Questions</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Message *</label>
                        <textarea required rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter your message..."></textarea>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" id="newsletter" class="mr-2">
                        <label for="newsletter" class="text-sm text-gray-600">
                            I'd like to receive updates about new products and promotions
                        </label>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-4 px-6 rounded-lg font-semibold hover:opacity-90 transition-opacity duration-200">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Send Message
                    </button>
                </form>
            </div>

            <!-- Map -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden h-full">
                <div class="h-full min-h-[600px] relative">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d162275.29066101107!2d83.97024544162042!3d27.651569651480425!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39945038afa4321d%3A0xaee42f23a1636db6!2sKawasoti!5e1!3m2!1sen!2snp!4v1751790438087!5m2!1sen!2snp"
                        width="100%"
                        height="100%"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        class="w-full h-full rounded-2xl">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>


@endsection
