<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Appointment;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    /**
     * Display a listing of appointments.
     */
    public function index()
    {
        if (Auth::check()) {
            // Show user's appointments
            $appointments = Appointment::where('user_id', Auth::id())
                ->upcoming()
                ->paginate(10);
        } else {
            $appointments = collect(); // Empty collection for guests
        }

        return view('appointments', compact('appointments'));
    }

    /**
     * Show the form for creating a new appointment.
     */
    public function create()
    {
        $doctors = [
            'Dr. S.K Mishra - Surgeon',
            'Dr. R.K Mishra - Laboratory Specialist',
        ];

        return view('appointments.create', compact('doctors'));
    }

    /**
     * Store a newly created appointment.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'doctor_name' => 'required|string|max:255',
            'patient_name' => 'required|string|max:255',
            'patient_email' => 'required|email|max:255',
            'patient_phone' => 'required|string|max:20',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'symptoms' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Check if the appointment slot is available
        $existingAppointment = Appointment::where('doctor_name', $request->doctor_name)
            ->where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->whereIn('status', [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED])
            ->first();

        if ($existingAppointment) {
            return back()->withErrors([
                'appointment_time' => 'This time slot is already booked. Please choose a different time.'
            ])->withInput();
        }

        $appointment = Appointment::create([
            'user_id' => Auth::id(),
            'doctor_name' => $request->doctor_name,
            'patient_name' => $request->patient_name,
            'patient_email' => $request->patient_email,
            'patient_phone' => $request->patient_phone,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'symptoms' => $request->symptoms,
            'status' => Appointment::STATUS_PENDING,
        ]);

        return redirect()->route('appointments.show', $appointment)
            ->with('success', 'Appointment booked successfully!');
    }

    /**
     * Display the specified appointment.
     */
    public function show(Appointment $appointment)
    {
        // Check if user owns this appointment or is admin
        if (Auth::id() !== $appointment->user_id) {
            abort(403, 'Unauthorized action.');
        }

        return view('appointments.show', compact('appointment'));
    }

    /**
     * Show the form for editing the specified appointment.
     */
    public function edit(Appointment $appointment)
    {
        // Check if user owns this appointment
        if (Auth::id() !== $appointment->user_id) {
            abort(403, 'Unauthorized action.');
        }

        // Only allow editing of pending or confirmed appointments
        if (!in_array($appointment->status, [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED])) {
            return redirect()->route('appointments.show', $appointment)
                ->with('error', 'This appointment cannot be edited.');
        }

        $doctors = [
            'Dr. Smith - Cardiologist',
            'Dr. Johnson - General Practitioner', 
            'Dr. Williams - Pediatrician',
            'Dr. Brown - Dermatologist',
            'Dr. Davis - Orthopedic',
            'Dr. Miller - Neurologist'
        ];

        return view('appointments.edit', compact('appointment', 'doctors'));
    }

    /**
     * Update the specified appointment.
     */
    public function update(Request $request, Appointment $appointment)
    {
        // Check if user owns this appointment
        if (Auth::id() !== $appointment->user_id) {
            abort(403, 'Unauthorized action.');
        }

        $validator = Validator::make($request->all(), [
            'doctor_name' => 'required|string|max:255',
            'patient_name' => 'required|string|max:255',
            'patient_email' => 'required|email|max:255',
            'patient_phone' => 'required|string|max:20',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'symptoms' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Check if the new appointment slot is available (excluding current appointment)
        $existingAppointment = Appointment::where('doctor_name', $request->doctor_name)
            ->where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->where('id', '!=', $appointment->id)
            ->whereIn('status', [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED])
            ->first();

        if ($existingAppointment) {
            return back()->withErrors([
                'appointment_time' => 'This time slot is already booked. Please choose a different time.'
            ])->withInput();
        }

        $appointment->update([
            'doctor_name' => $request->doctor_name,
            'patient_name' => $request->patient_name,
            'patient_email' => $request->patient_email,
            'patient_phone' => $request->patient_phone,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'symptoms' => $request->symptoms,
        ]);

        return redirect()->route('appointments.show', $appointment)
            ->with('success', 'Appointment updated successfully!');
    }

    /**
     * Cancel the specified appointment.
     */
    public function cancel(Appointment $appointment)
    {
        // Check if user owns this appointment
        if (Auth::id() !== $appointment->user_id) {
            abort(403, 'Unauthorized action.');
        }

        if (!$appointment->canBeCancelled()) {
            return redirect()->route('appointments.show', $appointment)
                ->with('error', 'This appointment cannot be cancelled.');
        }

        $appointment->update(['status' => Appointment::STATUS_CANCELLED]);

        return redirect()->route('appointments')
            ->with('success', 'Appointment cancelled successfully!');
    }

    /**
     * Get available time slots for a specific doctor and date.
     */
    public function getAvailableSlots(Request $request)
    {
        $doctor = $request->get('doctor');
        $date = $request->get('date');

        if (!$doctor || !$date) {
            return response()->json(['error' => 'Doctor and date are required'], 400);
        }

        // Define working hours (9 AM to 5 PM)
        $startTime = Carbon::createFromFormat('Y-m-d H:i', $date . ' 09:00');
        $endTime = Carbon::createFromFormat('Y-m-d H:i', $date . ' 17:00');
        
        $timeSlots = [];
        $current = $startTime->copy();

        // Generate 30-minute slots
        while ($current->lt($endTime)) {
            $timeSlots[] = $current->format('H:i');
            $current->addMinutes(30);
        }

        // Get booked slots
        $bookedSlots = Appointment::where('doctor_name', $doctor)
            ->where('appointment_date', $date)
            ->whereIn('status', [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED])
            ->pluck('appointment_time')
            ->map(function ($time) {
                return Carbon::parse($time)->format('H:i');
            })
            ->toArray();

        // Filter out booked slots
        $availableSlots = array_diff($timeSlots, $bookedSlots);

        return response()->json(['slots' => array_values($availableSlots)]);
    }

    /**
     * Display user's appointment history.
     */
    public function history()
    {
        $appointments = Appointment::where('user_id', Auth::id())
            ->orderBy('appointment_date', 'desc')
            ->paginate(15);

        return view('appointments.history', compact('appointments'));
    }
}
