@extends('layouts.app')

@section('title', 'Book Appointment - Medical Clinic')

@section('content')
<!-- Page Header -->
<section class="bg-blue-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-extrabold sm:text-5xl">Book Your Appointment</h1>
        <p class="mt-4 text-xl">Schedule a visit with our expert medical professionals</p>
    </div>
</section>

<!-- Appointment Form -->
<section class="py-16 bg-gray-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="px-6 py-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Appointment Booking Form</h2>
                
                @if ($errors->any())
                    <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="space-y-6" action="{{ route('appointments.store') }}" method="POST">
                    @csrf
                    
                    <!-- Patient Information -->
                    <div>
                        <label for="patient_name" class="block text-sm font-medium text-gray-700 mb-2">
                            Patient Full Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="patient_name" name="patient_name" required
                               value="{{ old('patient_name', Auth::user()->name ?? '') }}"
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
                                   value="{{ old('patient_email', Auth::user()->email ?? '') }}"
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
                                   value="{{ old('patient_phone') }}"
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
                                <option value="{{ $doctor }}" {{ old('doctor_name') == $doctor ? 'selected' : '' }}>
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
                                   value="{{ old('appointment_date') }}"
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
                                <option value="09:00" {{ old('appointment_time') == '09:00' ? 'selected' : '' }}>9:00 AM</option>
                                <option value="09:30" {{ old('appointment_time') == '09:30' ? 'selected' : '' }}>9:30 AM</option>
                                <option value="10:00" {{ old('appointment_time') == '10:00' ? 'selected' : '' }}>10:00 AM</option>
                                <option value="10:30" {{ old('appointment_time') == '10:30' ? 'selected' : '' }}>10:30 AM</option>
                                <option value="11:00" {{ old('appointment_time') == '11:00' ? 'selected' : '' }}>11:00 AM</option>
                                <option value="11:30" {{ old('appointment_time') == '11:30' ? 'selected' : '' }}>11:30 AM</option>
                                <option value="12:00" {{ old('appointment_time') == '12:00' ? 'selected' : '' }}>12:00 PM</option>
                                <option value="12:30" {{ old('appointment_time') == '12:30' ? 'selected' : '' }}>12:30 PM</option>
                                <option value="13:00" {{ old('appointment_time') == '13:00' ? 'selected' : '' }}>1:00 PM</option>
                                <option value="13:30" {{ old('appointment_time') == '13:30' ? 'selected' : '' }}>1:30 PM</option>
                                <option value="14:00" {{ old('appointment_time') == '14:00' ? 'selected' : '' }}>2:00 PM</option>
                                <option value="14:30" {{ old('appointment_time') == '14:30' ? 'selected' : '' }}>2:30 PM</option>
                                <option value="15:00" {{ old('appointment_time') == '15:00' ? 'selected' : '' }}>3:00 PM</option>
                                <option value="15:30" {{ old('appointment_time') == '15:30' ? 'selected' : '' }}>3:30 PM</option>
                                <option value="16:00" {{ old('appointment_time') == '16:00' ? 'selected' : '' }}>4:00 PM</option>
                                <option value="16:30" {{ old('appointment_time') == '16:30' ? 'selected' : '' }}>4:30 PM</option>
                                <option value="17:00" {{ old('appointment_time') == '17:00' ? 'selected' : '' }}>5:00 PM</option>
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
                                  class="w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 {{ $errors->has('symptoms') ? 'border-red-500' : 'border-gray-300' }}">{{ old('symptoms') }}</textarea>
                        @error('symptoms')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="flex items-start">
                        <input id="terms" name="terms" type="checkbox" required
                               class="mt-1 h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="terms" class="ml-2 text-sm text-gray-700">
                            I agree to the <a href="#" class="text-blue-600 hover:text-blue-500">Terms and Conditions</a> 
                            and <a href="#" class="text-blue-600 hover:text-blue-500">Privacy Policy</a>. 
                            I understand that this appointment request is subject to confirmation by the clinic.
                            <span class="text-red-500">*</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-6 flex gap-4">
                        <button type="submit" 
                                class="flex-1 flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a1 1 0 011-1h6a1 1 0 011 1v4h3a2 2 0 012 2v1l-1 4h-3v8a2 2 0 01-2 2H8a2 2 0 01-2-2v-8H3l-1-4V9a2 2 0 012-2h3z" />
                            </svg>
                            Book Appointment
                        </button>
                        <a href="{{ route('appointments') }}" 
                           class="flex justify-center items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Appointment Info -->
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
                    You will receive a confirmation email within 2 hours of submitting your appointment request.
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

<script>
// Real-time slot availability (optional enhancement)
document.getElementById('doctor_name').addEventListener('change', function() {
    const doctor = this.value;
    const dateInput = document.getElementById('appointment_date');
    
    if (doctor && dateInput.value) {
        fetchAvailableSlots(doctor, dateInput.value);
    }
});

document.getElementById('appointment_date').addEventListener('change', function() {
    const date = this.value;
    const doctorSelect = document.getElementById('doctor_name');
    
    if (date && doctorSelect.value) {
        fetchAvailableSlots(doctorSelect.value, date);
    }
});

function fetchAvailableSlots(doctor, date) {
    // This would make an AJAX call to your getAvailableSlots endpoint
    // For now, we'll leave the static time options
    console.log('Checking availability for', doctor, 'on', date);
}
</script>
@endsection
