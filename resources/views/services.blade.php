@extends('layouts.master')

@section('title', 'Professional Eye Care Services - OptiVision')
@section('description', 'Comprehensive eye care services including eye exams, frame fitting, lens customization, and ongoing optical care. Expert opticians and advanced technology.')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-teal-600 to-blue-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="font-playfair text-4xl md:text-5xl font-bold mb-4">
                Professional Eye Care Services
            </h1>
            <p class="text-xl opacity-90 max-w-2xl mx-auto">
                Comprehensive optical services designed to protect your vision and enhance your quality of life.
            </p>
        </div>
    </div>
</section>

<!-- Services Overview -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-20">
            <div>
                <h2 class="font-playfair text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                    Your Vision, Our Priority
                </h2>
                <p class="text-lg text-gray-600 mb-8">
                    At OptiVision, we believe that exceptional vision care goes beyond just selling glasses. Our comprehensive services ensure that your eyes receive the care they deserve, from initial examination to ongoing maintenance.
                </p>
                <div class="flex items-center space-x-4 mb-6">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-check text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Licensed Opticians</h3>
                        <p class="text-gray-600">Certified professionals with years of experience</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4 mb-6">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-check text-green-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Advanced Technology</h3>
                        <p class="text-gray-600">State-of-the-art equipment for accurate diagnosis</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-check text-purple-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Personalized Care</h3>
                        <p class="text-gray-600">Customized solutions for your unique needs</p>
                    </div>
                </div>
            </div>
            <div class="relative">
                <img src="images/eye.jpg" 
                     alt="Eye examination" 
                     class="w-full h-96 object-cover rounded-2xl shadow-2xl">
                <div class="absolute -bottom-6 -right-6 bg-white rounded-xl p-6 shadow-xl">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600">15+</div>
                        <div class="text-sm text-gray-600">Years Experience</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Appointment Booking -->
<section id="booking-form" class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="font-playfair text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Book Your Appointment
            </h2>
            <p class="text-lg text-gray-600">
                Schedule your visit with our experienced opticians. We offer flexible scheduling to fit your busy lifestyle.
            </p>
        </div>
        
        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-8 animate-fade-in">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-600 text-xl mr-3"></i>
                    </div>
                    <div>
                        <h3 class="text-green-800 font-semibold">Appointment Booked Successfully!</h3>
                        <p class="text-green-700 mt-1">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif
        
       
        
        <div class="bg-gray-50 rounded-2xl p-8 shadow-xl" id="appointment-form">
            <form action="{{ route('appointments.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @csrf
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', Auth::check() ? Auth::user()->name : '') }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror" 
                           placeholder="Enter your full name" required
                           @if(Auth::check()) readonly @endif>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                   
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', Auth::check() ? Auth::user()->email : '') }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror" 
                           placeholder="Enter your email" required
                           @if(Auth::check()) readonly @endif>
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                   
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('phone') border-red-500 @enderror" 
                           placeholder="Enter your phone number" required>
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Service Needed</label>
                    <select name="service_type" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('service_type') border-red-500 @enderror" 
                            required>
                        <option value="">Select a service</option>
                        <option value="eye_exam" {{ old('service_type') == 'eye_exam' ? 'selected' : '' }}>Eye Examination</option>
                        <option value="contact_lens_fitting" {{ old('service_type') == 'contact_lens_fitting' ? 'selected' : '' }}>Contact Lens Fitting</option>
                        <option value="frame_selection" {{ old('service_type') == 'frame_selection' ? 'selected' : '' }}>Frame Selection</option>
                        <option value="prescription_update" {{ old('service_type') == 'prescription_update' ? 'selected' : '' }}>Prescription Update</option>
                        <option value="other" {{ old('service_type') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('service_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Preferred Date</label>
                    <input type="date" name="appointment_date" value="{{ old('appointment_date') }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('appointment_date') border-red-500 @enderror" 
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                    @error('appointment_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Preferred Time</label>
                    <select name="appointment_time" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('appointment_time') border-red-500 @enderror" 
                            required>
                        <option value="">Select a time</option>
                        <option value="09:00" {{ old('appointment_time') == '09:00' ? 'selected' : '' }}>9:00 AM</option>
                        <option value="10:00" {{ old('appointment_time') == '10:00' ? 'selected' : '' }}>10:00 AM</option>
                        <option value="11:00" {{ old('appointment_time') == '11:00' ? 'selected' : '' }}>11:00 AM</option>
                        <option value="13:00" {{ old('appointment_time') == '13:00' ? 'selected' : '' }}>1:00 PM</option>
                        <option value="14:00" {{ old('appointment_time') == '14:00' ? 'selected' : '' }}>2:00 PM</option>
                        <option value="15:00" {{ old('appointment_time') == '15:00' ? 'selected' : '' }}>3:00 PM</option>
                        <option value="16:00" {{ old('appointment_time') == '16:00' ? 'selected' : '' }}>4:00 PM</option>
                        <option value="17:00" {{ old('appointment_time') == '17:00' ? 'selected' : '' }}>5:00 PM</option>
                    </select>
                    @error('appointment_time')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Additional Notes</label>
                    <textarea name="message" rows="4" 
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('message') border-red-500 @enderror" 
                              placeholder="Any specific concerns or requirements...">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="md:col-span-2">
                    <button type="submit" class="w-full bg-gradient-primary text-white py-4 px-6 rounded-lg font-semibold hover:opacity-90 transition-opacity duration-200">
                        <i class="fas fa-calendar-check mr-2"></i>
                        Book Appointment
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Benefits Section -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="font-playfair text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Why Choose Our Services?
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                We combine expertise, technology, and personalized care to deliver exceptional optical services.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-clock text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Same Day Service</h3>
                <p class="text-gray-600">Most repairs and fittings completed within hours, not days.</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-certificate text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Licensed Professionals</h3>
                <p class="text-gray-600">All services performed by certified and experienced opticians.</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-microscope text-purple-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Advanced Equipment</h3>
                <p class="text-gray-600">Latest technology for accurate diagnosis and treatment.</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Service Guarantee</h3>
                <p class="text-gray-600">100% satisfaction guarantee on all our services.</p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Smooth scroll to booking form if hash is present
    document.addEventListener('DOMContentLoaded', function() {
        if (window.location.hash === '#booking-form') {
            setTimeout(function() {
                const bookingSection = document.getElementById('booking-form');
                const appointmentForm = document.getElementById('appointment-form');
                
                // Scroll to the booking form
                bookingSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                
                // Add a subtle highlight effect
                if (appointmentForm) {
                    appointmentForm.style.transition = 'all 0.3s ease';
                    appointmentForm.style.boxShadow = '0 0 20px rgba(59, 130, 246, 0.3)';
                    appointmentForm.style.transform = 'scale(1.02)';
                    
                    // Remove the highlight after 3 seconds
                    setTimeout(function() {
                        appointmentForm.style.boxShadow = '';
                        appointmentForm.style.transform = '';
                    }, 3000);
                }
            }, 100);
        }
    });
</script>
@endpush
