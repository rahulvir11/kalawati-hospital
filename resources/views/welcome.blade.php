@extends('layouts.app')

@section('title', 'Welcome - Medical Clinic')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="absolute inset-0 bg-black opacity-50"></div>
    <div class="relative max-w-7xl mx-auto py-24 px-4 sm:py-32 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                Hello, welcome to Sohan's Medical Clinic!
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
@endsection