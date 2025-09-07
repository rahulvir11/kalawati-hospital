@extends('layouts.app')

@section('title', 'Home - kalawati hospital')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="absolute inset-0 bg-black opacity-50"></div>
    <div class="relative max-w-7xl mx-auto py-24 px-4 sm:py-32 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-[100px] font-extrabold uppercase tracking-normal sm:text-5xl md:text-7xl lg:text-8xl">
                KALAWATI HOSPITAL
            </h1>
            <p class="mt-6 text-xl max-w-3xl mx-auto">
                Experience quality healthcare with our expert medical professionals. 
                Book your appointment today and take the first step towards better health.
            </p>
            <div class="mt-10">
                <a href="{{ route('appointments') }}" class="inline-flex items-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-blue-600 bg-white hover:bg-gray-50 transition-colors shadow-lg">
                    <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a1 1 0 011-1h6a1 1 0 011 1v4h3a2 2 0 012 2v1l-1 4h-3v8a2 2 0 01-2 2H8a2 2 0 01-2-2v-8H3l-1-4V9a2 2 0 012-2h3z" />
                    </svg>
                    Book Appointment
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl ">
                Why Choose Our Kalawati Hospital?
            </h2>
            <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                We provide comprehensive healthcare services with a focus on patient care and medical excellence.
            </p>
        </div>

        <div class="mt-16 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
            <!-- Feature 1 -->
            <div class="bg-white rounded-lg shadow-lg p-6 text-center transform hover:scale-105 transition-transform">
                <div class="flex justify-center">
                    <svg class="h-12 w-12 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-xl font-semibold text-gray-900">Expert Doctors</h3>
                <p class="mt-2 text-gray-600">
                    Our team consists of highly qualified and experienced medical professionals.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-white rounded-lg shadow-lg p-6 text-center transform hover:scale-105 transition-transform">
                <div class="flex justify-center">
                    <svg class="h-12 w-12 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-xl font-semibold text-gray-900">24/7 Emergency Care</h3>
                <p class="mt-2 text-gray-600">
                    Round-the-clock emergency services for urgent medical needs.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-white rounded-lg shadow-lg p-6 text-center transform hover:scale-105 transition-transform">
                <div class="flex justify-center">
                    <svg class="h-12 w-12 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-xl font-semibold text-gray-900">Modern Equipment</h3>
                <p class="mt-2 text-gray-600">
                    State-of-the-art medical equipment for accurate diagnosis and treatment.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-16 bg-blue-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
            <div class="text-center">
                <div class="text-4xl font-bold text-blue-600">50,000+</div>
                <div class="text-gray-600 mt-2">Patients Treated</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-blue-600">15+</div>
                <div class="text-gray-600 mt-2">Expert Doctors</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-blue-600">40+</div>
                <div class="text-gray-600 mt-2">Years Experience</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-blue-600">500%</div>
                <div class="text-gray-600 mt-2">Patient Satisfaction</div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-16 bg-gray-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-extrabold sm:text-4xl">
            Ready to Schedule Your Appointment?
        </h2>
        <p class="mt-4 text-xl">
            Don't wait - your health matters. Book an appointment with our medical experts today.
        </p>
        <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('appointments') }}" class="inline-flex items-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-gray-800 bg-white hover:bg-gray-50 transition-colors">
                Book Appointment
            </a>
            <a href="{{ route('contact') }}" class="inline-flex items-center px-8 py-3 border border-white text-base font-medium rounded-md text-white hover:bg-white hover:text-gray-800 transition-colors">
                Contact Us
            </a>
        </div>
    </div>
</section>
@endsection
