@extends('layouts.app')

@section('title', 'Our Doctors - kalawati hospital')

@section('content')
<!-- Page Header -->
<section class="bg-blue-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-extrabold sm:text-5xl">Our Expert Medical Team</h1>
        <p class="mt-4 text-xl">Meet our experienced doctors dedicated to your health and well-being</p>
    </div>
</section>

<!-- Doctors Grid -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
            
            <!-- Doctor 1 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:scale-105 transition-transform">
                <div class="h-64 bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center">
                    <svg class="h-32 w-32 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900">Dr. S.K Mishra</h3>
                    <p class="text-blue-600 font-medium">Surgeon</p>
                    <p class="mt-2 text-gray-600 text-sm">
                        45+ years of experience in surgeon. Specializes in surgey and treatment.
                    </p>
                    <div class="mt-4">
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Available: Mon-Sun, 8AM-10PM
                        </div>
                        <div class="flex items-center text-sm text-gray-500 mt-1">
                            <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            </svg>
                            Room 201
                        </div>
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('appointments') }}" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition-colors">
                            Book Appointment
                        </a>
                    </div>
                </div>
            </div>

            <!-- Doctor 2 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:scale-105 transition-transform">
                <div class="h-64 bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center">
                    <svg class="h-32 w-32 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900">Dr. R.K Mishra </h3>
                    <p class="text-green-600 font-medium">Laboratory Scientist</p>
                    <p class="mt-2 text-gray-600 text-sm">
                        Experienced laboratory scientist doctor providing comprehensive primary care for all ages.
                    </p>
                    <div class="mt-4">
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Available: Mon-Sun, 8AM-10PM
                        </div>
                        <div class="flex items-center text-sm text-gray-500 mt-1">
                            <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            </svg>
                            Room 105
                        </div>
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('appointments') }}" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 transition-colors">
                            Book Appointment
                        </a>
                    </div>
                </div>
            </div>

          

           

        </div>
    </div>
</section>

<!-- Emergency Contact -->
<section class="py-16 bg-red-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="flex justify-center mb-4">
            <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
        </div>
        <h2 class="text-3xl font-extrabold sm:text-4xl">
            Emergency Medical Care
        </h2>
        <p class="mt-4 text-xl">
            For medical emergencies, call our 24/7 emergency hotline
        </p>
        <div class="mt-6">
            <a href="tel:+919771640428" class="inline-flex items-center px-8 py-3 border border-white text-lg font-medium rounded-md text-red-600 bg-white hover:bg-gray-50 transition-colors">
                <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                Call (+91) 9771640428-HELP
            </a>
        </div>
    </div>
</section>
@endsection
