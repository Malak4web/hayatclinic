<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    private const DEFAULT_SLOTS = [
        '12:00 PM', '01:00 PM', '02:00 PM', '03:00 PM',
        '04:00 PM', '05:00 PM', '06:00 PM', '07:00 PM',
        '08:00 PM', '09:00 PM',
    ];

    public function availableSlots(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'doctor_id' => ['nullable', 'integer', 'exists:doctors,id'],
        ]);

        $query = Appointment::where('branch_id', $validated['branch_id'])
            ->where('appointment_date', $validated['date'])
            ->where('status', '!=', 'cancelled');

        if (! empty($validated['doctor_id'])) {
            $query->where('doctor_id', $validated['doctor_id']);
        }

        $bookedSlots = $query->pluck('time_slot')->all();

        $slots = array_map(fn (string $slot) => [
            'time' => $slot,
            'available' => ! in_array($slot, $bookedSlots, true),
        ], self::DEFAULT_SLOTS);

        return response()->json(['slots' => $slots]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'doctor_id' => ['nullable', 'integer', 'exists:doctors,id'],
            'patient_name' => ['required', 'string', 'min:2', 'max:120'],
            'patient_phone' => ['required', 'string', 'min:8', 'max:30'],
            'patient_email' => ['nullable', 'email', 'max:150'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'time_slot' => ['required', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $exists = Appointment::where('branch_id', $validated['branch_id'])
            ->where('appointment_date', $validated['appointment_date'])
            ->where('time_slot', $validated['time_slot'])
            ->where('status', '!=', 'cancelled')
            ->when(! empty($validated['doctor_id']), fn ($q) => $q->where('doctor_id', $validated['doctor_id']))
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'This time slot was just booked. Please select another time.',
            ], 422);
        }

        $code = 'HYT-B'.now()->format('y').'-'.strtoupper(Str::random(4));
        $appointment = Appointment::create([
            ...$validated,
            'booking_code' => $code,
            'status' => 'pending',
        ]);

        $appointment->load(['branch', 'service', 'doctor']);

        return response()->json([
            'message' => 'Appointment booked successfully.',
            'appointment' => $appointment,
        ], 201);
    }

    public function track(string $code)
    {
        $appointment = Appointment::with(['branch', 'service', 'doctor'])
            ->where('booking_code', strtoupper(trim($code)))
            ->first();

        if (! $appointment) {
            return response()->json(['message' => 'Booking code not found.'], 404);
        }

        return response()->json(['appointment' => $appointment]);
    }
}
