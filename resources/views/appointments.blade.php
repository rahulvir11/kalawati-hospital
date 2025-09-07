@extends('layouts.app')

@section('title', 'Appointments - Medical Clinic')

@section('content')
<!-- Page Header -->
<section class="bg-blue-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-extrabold sm:text-5xl">Appointments</h1>
        <p class="mt-4 text-xl">Manage your appointments with our expert medical professionals</p>
    </div>
</section>

@auth
<!-- My Appointments Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-extrabold text-gray-900">My Appointments</h2>
            <a href="{{ route('appointments.create') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-md text-sm font-medium transition-colors">
                <i class="fas fa-plus mr-2"></i>Book New Appointment
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                {{ session('error') }}
            </div>
        @endif

        @if($appointments->count() > 0)
            <div class="grid gap-6 lg:grid-cols-2">
                @foreach($appointments as $appointment)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $appointment->doctor_name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $appointment->patient_name }}</p>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $appointment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : ($appointment->status === 'confirmed' ? 'bg-blue-100 text-blue-800' : ($appointment->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800')) }}">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </div>
                            
                            <div class="space-y-2">
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-calendar mr-2"></i>
                                    {{ $appointment->formatted_date }}
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-clock mr-2"></i>
                                    {{ $appointment->formatted_time }}
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-envelope mr-2"></i>
                                    {{ $appointment->patient_email }}
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-phone mr-2"></i>
                                    {{ $appointment->patient_phone }}
                                </div>
                            </div>

                            @if($appointment->symptoms)
                                <div class="mt-4">
                                    <p class="text-sm text-gray-700">
                                        <strong>Symptoms:</strong> {{ Str::limit($appointment->symptoms, 100) }}
                                    </p>
                                </div>
                            @endif

                            <div class="mt-6 flex space-x-3">
                                <a href="{{ route('appointments.show', $appointment) }}" 
                                   class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded text-sm font-medium transition-colors">
                                    View Details
                                </a>
                                
                                @if(in_array($appointment->status, ['pending', 'confirmed']) && $appointment->isUpcoming())
                                    <a href="{{ route('appointments.edit', $appointment) }}" 
                                       class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-4 py-2 rounded text-sm font-medium transition-colors">
                                        Edit
                                    </a>
                                    
                                    <form method="POST" action="{{ route('appointments.cancel', $appointment) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                onclick="return confirm('Are you sure you want to cancel this appointment?')"
                                                class="bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2 rounded text-sm font-medium transition-colors">
                                            Cancel
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $appointments->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a1 1 0 011-1h6a1 1 0 011 1v4h3a2 2 0 012 2v1l-1 4h-3v8a2 2 0 01-2 2H8a2 2 0 01-2-2v-8H3l-1-4V9a2 2 0 012-2h3z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No appointments</h3>
                <p class="mt-1 text-sm text-gray-500">Get started by booking your first appointment.</p>
                <div class="mt-6">
                    <a href="{{ route('appointments.create') }}" 
                       class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        <i class="fas fa-plus mr-2"></i>
                        Book Appointment
                    </a>
                </div>
            </div>
        @endif
    </div>
</section>
@else
<!-- Guest User - Login Required -->
<section class="py-16 bg-gray-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Login Required</h2>
            <p class="text-gray-600 mb-6">Please login to view and manage your appointments.</p>
            <div class="space-y-3 sm:space-y-0 sm:space-x-3 sm:flex sm:justify-center">
                <a href="{{ route('login') }}" 
                   class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                    Login
                </a>
                <a href="{{ route('register') }}" 
                   class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Register
                </a>
            </div>
        </div>
    </div>
</section>
@endauth
<<!-- Appointment Info -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-extrabold text-gray-900">Important Information</h2>
        </div>
        
        <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
            <!-- Appointment Confirmation -->
            <div class="bg-blue-50 rounded-lg p-6">
                <div class="flex items-center mb-4">
                    <svg class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="ml-3 text-lg font-semibold text-gray-900">Confirmation</h3>
                </div>
                <p class="text-gray-700">
                    You will receive a confirmation email and SMS within 2 hours of submitting your appointment request.
                </p>
            </div>

            <!-- Cancellation Policy -->
            <div class="bg-yellow-50 rounded-lg p-6">
                <div class="flex items-center mb-4">
                    <svg class="h-8 w-8 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="ml-3 text-lg font-semibold text-gray-900">Cancellation</h3>
                </div>
                <p class="text-gray-700">
                    Please provide at least 24 hours notice for appointment cancellations to avoid any charges.
                </p>
            </div>

            <!-- What to Bring -->
            <div class="bg-green-50 rounded-lg p-6">
                <div class="flex items-center mb-4">
                    <svg class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <h3 class="ml-3 text-lg font-semibold text-gray-900">What to Bring</h3>
                </div>
                <p class="text-gray-700">
                    Please bring a valid ID, insurance card, and a list of current medications to your appointment.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
