@extends('layouts.app')

@section('title', 'Edit Appointment - Medical Clinic')

@section('content')
<!-- Page Header -->
<section class="bg-blue-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-extrabold sm:text-5xl">Edit Appointment</h1>
        <p class="mt-4 text-xl">Update your appointment details</p>
    </div>
</section>

<!-- Edit Form -->
<section class="py-16 bg-gray-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="px-6 py-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Update Appointment #{{ $appointment->id }}</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $appointment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : ($appointment->status === 'confirmed' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                        {{ ucfirst($appointment->status) }}
                    </span>
                </div>
                
                @if ($errors->any())
                    <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="space-y-6" action="{{ route('appointments.update', $appointment) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- Patient Information -->
                    <div>
                        <label for="patient_name" class="block text-sm font-medium text-gray-700 mb-2">
                            Patient Full Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="patient_name" name="patient_name" required
                               value="{{ old('patient_name', $appointment->patient_name) }}"
                               class="w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 {{ $errors->has('patient_name') ? 'border-red-500' : 'border-gray-300' }}">
                        @error('patient_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Contact Information -->
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="patient_email" class="block text-sm font-medium text-gray-700 mb-2">
                                Email Address <span class="text-red-500">*</span>
                            </label>
                            <input type="email" id="patient_email" name="patient_email" required
                                   value="{{ old('patient_email', $appointment->patient_email) }}"
                                   class="w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 {{ $errors->has('patient_email') ? 'border-red-500' : 'border-gray-300' }}">
                            @error('patient_email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="patient_phone" class="block text-sm font-medium text-gray-700 mb-2">
                                Phone Number <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" id="patient_phone" name="patient_phone" required
                                   value="{{ old('patient_phone', $appointment->patient_phone) }}"
                                   placeholder="(555) 123-4567"
                                   class="w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 {{ $errors->has('patient_phone') ? 'border-red-500' : 'border-gray-300' }}">
                            @error('patient_phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Doctor Selection -->
                    <div>
                        <label for="doctor_name" class="block text-sm font-medium text-gray-700 mb-2">
                            Select Doctor <span class="text-red-500">*</span>
                        </label>
                        <select id="doctor_name" name="doctor_name" required
                                class="w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 {{ $errors->has('doctor_name') ? 'border-red-500' : 'border-gray-300' }}">
                            <option value="">Choose a doctor...</option>
                            @foreach($doctors as $doctor)
                                <option value="{{ $doctor }}" {{ (old('doctor_name', $appointment->doctor_name) == $doctor) ? 'selected' : '' }}>
                                    {{ $doctor }}
                                </option>
                            @endforeach
                        </select>
                        @error('doctor_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Appointment Details -->
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="appointment_date" class="block text-sm font-medium text-gray-700 mb-2">
                                Preferred Date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" id="appointment_date" name="appointment_date" required
                                   value="{{ old('appointment_date', $appointment->appointment_date->format('Y-m-d')) }}"
                                   min="{{ date('Y-m-d') }}"
                                   class="w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 {{ $errors->has('appointment_date') ? 'border-red-500' : 'border-gray-300' }}">
                            @error('appointment_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="appointment_time" class="block text-sm font-medium text-gray-700 mb-2">
                                Preferred Time <span class="text-red-500">*</span>
                            </label>
                            <select id="appointment_time" name="appointment_time" required
                                    class="w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 {{ $errors->has('appointment_time') ? 'border-red-500' : 'border-gray-300' }}">
                                <option value="">Select time...</option>
                                @php 
                                    $currentTime = old('appointment_time', \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i'));
                                @endphp
                                <option value="09:00" {{ $currentTime == '09:00' ? 'selected' : '' }}>9:00 AM</option>
                                <option value="09:30" {{ $currentTime == '09:30' ? 'selected' : '' }}>9:30 AM</option>
                                <option value="10:00" {{ $currentTime == '10:00' ? 'selected' : '' }}>10:00 AM</option>
                                <option value="10:30" {{ $currentTime == '10:30' ? 'selected' : '' }}>10:30 AM</option>
                                <option value="11:00" {{ $currentTime == '11:00' ? 'selected' : '' }}>11:00 AM</option>
                                <option value="11:30" {{ $currentTime == '11:30' ? 'selected' : '' }}>11:30 AM</option>
                                <option value="12:00" {{ $currentTime == '12:00' ? 'selected' : '' }}>12:00 PM</option>
                                <option value="12:30" {{ $currentTime == '12:30' ? 'selected' : '' }}>12:30 PM</option>
                                <option value="13:00" {{ $currentTime == '13:00' ? 'selected' : '' }}>1:00 PM</option>
                                <option value="13:30" {{ $currentTime == '13:30' ? 'selected' : '' }}>1:30 PM</option>
                                <option value="14:00" {{ $currentTime == '14:00' ? 'selected' : '' }}>2:00 PM</option>
                                <option value="14:30" {{ $currentTime == '14:30' ? 'selected' : '' }}>2:30 PM</option>
                                <option value="15:00" {{ $currentTime == '15:00' ? 'selected' : '' }}>3:00 PM</option>
                                <option value="15:30" {{ $currentTime == '15:30' ? 'selected' : '' }}>3:30 PM</option>
                                <option value="16:00" {{ $currentTime == '16:00' ? 'selected' : '' }}>4:00 PM</option>
                                <option value="16:30" {{ $currentTime == '16:30' ? 'selected' : '' }}>4:30 PM</option>
                                <option value="17:00" {{ $currentTime == '17:00' ? 'selected' : '' }}>5:00 PM</option>
                            </select>
                            @error('appointment_time')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Symptoms/Reason for Visit -->
                    <div>
                        <label for="symptoms" class="block text-sm font-medium text-gray-700 mb-2">
                            Symptoms / Reason for Visit <span class="text-red-500">*</span>
                        </label>
                        <textarea id="symptoms" name="symptoms" rows="4" required
                                  placeholder="Please describe your symptoms or the reason for your visit..."
                                  class="w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 {{ $errors->has('symptoms') ? 'border-red-500' : 'border-gray-300' }}">{{ old('symptoms', $appointment->symptoms) }}</textarea>
                        @error('symptoms')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Note about changes -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                        <div class="flex">
                            <svg class="h-5 w-5 text-yellow-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            <div>
                                <h3 class="text-sm font-medium text-yellow-800">Important Note</h3>
                                <p class="mt-1 text-sm text-yellow-700">
                                    Changes to your appointment will require confirmation from the clinic. You will receive an email notification once the changes are reviewed.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="pt-6 flex gap-4">
                        <button type="submit" 
                                class="flex-1 flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Update Appointment
                        </button>
                        <a href="{{ route('appointments.show', $appointment) }}" 
                           class="flex justify-center items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
