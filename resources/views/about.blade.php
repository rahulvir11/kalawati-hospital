@extends('layouts.app')

@section('title', 'About Us - kalawati hospital')

@section('content')
<!-- Page Header -->
<section class="bg-blue-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-extrabold sm:text-5xl">About Our Kalawati Hospital</h1>
        <p class="mt-4 text-xl">Learn about our mission, services, and commitment to healthcare excellence</p>
    </div>
</section>

<!-- About Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:grid lg:grid-cols-2 lg:gap-8 lg:items-center">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900 ">
                    Founder Dr. S.K KALAWATI HOSPITAL Mission & Commitment
                </h2>
                <p class="mt-4 text-lg text-gray-600">
                    At KALAWATI HOSPITAL, we are committed to providing exceptional healthcare services
                    that prioritize patient well-being, comfort, and recovery. Our mission is to deliver
                    personalized medical care using the latest technology and evidence-based practices.
                </p>
                <p class="mt-4 text-lg text-gray-600">
                 Kalwati Hospital, led by Dr. S.K. Mishra, He is 50 years old. he was born in Karakat Vidhansabha of Rohtas district of Bihar. he completed her medical studies from Muzaffarpur University. Her father is a lawyer B.N Mishra( Birendra Nath Mishra),<br /> has been serving patients with care and trust for over 30 years. With a team of highly experienced and expert doctors, the hospital is committed to providing advanced medical treatment with modern technology and compassionate care.<br /><br /> Known for its transparency, reliable services, and patient-first approach, Kalwati Hospital has become a trusted name in healthcare. From emergency support to routine treatments, our dedicated staff works 24x7 to ensure the best possible outcomes for every patient. With three decades of excellence, Kalwati Hospital continues to stand as a symbol of trust, expertise, and quality healthcare.
                </p>
            </div>
            <div class="mt-8 lg:mt-0  flex items-center justify-center p-4 rounded-lg ">
               
                        <img src="{{ asset('/dr.sk3.jpg') }}" alt="Dr. S.K. Mishra" class="w-2/3 h-1/2 object-cover rounded-lg">
                
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                Our Medical Services
            </h2>
            <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                We offer a comprehensive range of medical services to meet all your healthcare needs.
            </p>
        </div>

        <div class="mt-16 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
            <!-- Service 1 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center">
                        <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="ml-3 text-lg font-semibold text-gray-900">General Medicine</h3>
                    </div>
                    <p class="mt-4 text-gray-600">
                        Comprehensive primary care services including routine check-ups, preventive care, 
                        and treatment of common medical conditions.
                    </p>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center">
                        <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        <h3 class="ml-3 text-lg font-semibold text-gray-900">Surgeon</h3>
                    </div>
                    <p class="mt-4 text-gray-600">
                       compassionate care. His expertise and dedication have helped thousands of patients achieve successful recoveries.
                    </p>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center">
                        <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                        </svg>
                        <h3 class="ml-3 text-lg font-semibold text-gray-900">Laboratory Services</h3>
                    </div>
                    <p class="mt-4 text-gray-600">
                        State-of-the-art laboratory testing services for ultrasound, x-ray, all blood testing, pathology etc.
                        and monitoring of various health conditions.
                    </p>
                </div>
            </div>

            <!-- Service 4 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center">
                        <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <h3 class="ml-3 text-lg font-semibold text-gray-900">Emergency Care</h3>
                    </div>
                    <p class="mt-4 text-gray-600">
                        24/7 emergency medical services for urgent health conditions 
                        requiring immediate medical attention.
                    </p>
                </div>
            </div>

            <!-- Service 5 -->
            <!-- <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center">
                        <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <h3 class="ml-3 text-lg font-semibold text-gray-900">Pediatrics</h3>
                    </div>
                    <p class="mt-4 text-gray-600">
                        Specialized medical care for infants, children, and adolescents 
                        with age-appropriate treatment approaches.
                    </p>
                </div>
            </div> -->

            <!-- Service 6 -->
            <!-- <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center">
                        <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <h3 class="ml-3 text-lg font-semibold text-gray-900">Diagnostic Imaging</h3>
                    </div>
                    <p class="mt-4 text-gray-600">
                        Advanced imaging services including X-ray, ultrasound, and other 
                        diagnostic imaging technologies.
                    </p>
                </div>
            </div> -->
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                Our Core Values
            </h2>
            <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                These values guide everything we do and ensure the highest quality of care for our patients.
            </p>
        </div>

        <div class="mt-16 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
            <div class="text-center">
                <div class="flex justify-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-gray-900">Compassion</h3>
                <p class="mt-2 text-gray-600">We treat every patient with empathy, kindness, and understanding.</p>
            </div>

            <div class="text-center">
                <div class="flex justify-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-gray-900">Excellence</h3>
                <p class="mt-2 text-gray-600">We strive for the highest standards in medical care and service.</p>
            </div>

            <div class="text-center">
                <div class="flex justify-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                        </svg>
                    </div>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-gray-900">Integrity</h3>
                <p class="mt-2 text-gray-600">We maintain honesty and transparency in all our interactions.</p>
            </div>

            <div class="text-center">
                <div class="flex justify-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-gray-900">Innovation</h3>
                <p class="mt-2 text-gray-600">We embrace new technologies and methods to improve patient care.</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-16 bg-blue-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-extrabold sm:text-4xl">
            Ready to Experience Quality Healthcare?
        </h2>
        <p class="mt-4 text-xl">
            Join hundreds of satisfied patients who trust us with their health.
        </p>
        <div class="mt-8">
            <a href="{{ route('appointments') }}" class="inline-flex items-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-blue-600 bg-white hover:bg-gray-50 transition-colors">
                Schedule Your Appointment
            </a>
        </div>
    </div>
</section>
@endsection
