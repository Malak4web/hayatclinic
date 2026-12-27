<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\BeforeAfterCase;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\OnlineConsultation;
use App\Models\Package;
use App\Models\Review;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminDashboardController extends Controller
{
    public function overview()
    {
        return response()->json([
            'stats' => [
                'total_appointments' => Appointment::count(),
                'pending_appointments' => Appointment::where('status', 'pending')->count(),
                'total_consultations' => OnlineConsultation::count(),
                'new_consultations' => OnlineConsultation::where('status', 'new')->count(),
                'active_branches' => Branch::where('is_active', true)->count(),
                'total_services' => Service::count(),
                'total_doctors' => Doctor::count(),
                'total_cases' => BeforeAfterCase::count(),
            ],
            'appointments' => Appointment::with(['branch', 'service', 'doctor'])->latest()->limit(50)->get(),
            'consultations' => OnlineConsultation::with(['branch', 'service'])->latest()->limit(50)->get(),
            'services' => Service::with('leadDoctor')->orderBy('sort_order')->get(),
            'packages' => Package::orderBy('sort_order')->get(),
            'doctors' => Doctor::with('branch')->orderBy('sort_order')->get(),
            'branches' => Branch::orderBy('sort_order')->get(),
            'cases' => BeforeAfterCase::with(['service', 'doctor'])->orderBy('sort_order')->get(),
            'reviews' => Review::latest()->get(),
        ]);
    }

    public function updateAppointment(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,completed,cancelled'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $appointment->update($validated);
        $appointment->load(['branch', 'service', 'doctor']);

        return response()->json(['appointment' => $appointment]);
    }

    public function updateConsultation(Request $request, OnlineConsultation $consultation)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,under_review,plan_ready,booked'],
            'doctor_plan_notes' => ['nullable', 'string', 'max:2000'],
            'estimated_cost_range' => ['nullable', 'string', 'max:150'],
        ]);

        $consultation->update($validated);
        $consultation->load(['branch', 'service']);

        return response()->json(['consultation' => $consultation]);
    }

    public function storeService(Request $request)
    {
        $validated = $request->validate([
            'name_ar' => ['required', 'string', 'max:160'],
            'name_en' => ['required', 'string', 'max:160'],
            'category' => ['required', 'string', 'max:50'],
            'short_desc_ar' => ['required', 'string', 'max:500'],
            'short_desc_en' => ['required', 'string', 'max:500'],
            'full_desc_ar' => ['nullable', 'string'],
            'full_desc_en' => ['nullable', 'string'],
            'duration_ar' => ['required', 'string', 'max:100'],
            'duration_en' => ['required', 'string', 'max:100'],
            'visits_ar' => ['required', 'string', 'max:100'],
            'visits_en' => ['required', 'string', 'max:100'],
            'starting_price_egp' => ['nullable', 'integer', 'min:0'],
            'lead_doctor_id' => ['nullable', 'integer', 'exists:doctors,id'],
        ]);

        $service = Service::create([
            ...$validated,
            'slug' => Str::slug($validated['name_en']).'-'.Str::lower(Str::random(4)),
            'full_desc_ar' => $validated['full_desc_ar'] ?: $validated['short_desc_ar'],
            'full_desc_en' => $validated['full_desc_en'] ?: $validated['short_desc_en'],
            'image_url' => '/images/clinic-room.png',
            'steps_ar' => [],
            'steps_en' => [],
            'faqs_ar' => [],
            'faqs_en' => [],
        ]);

        return response()->json(['service' => $service], 201);
    }

    public function deleteService(Service $service)
    {
        $service->delete();
        return response()->json(['message' => 'Service deleted.']);
    }

    public function storeReview(Request $request)
    {
        $validated = $request->validate([
            'patient_name' => ['required', 'string', 'max:120'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'branch_name_ar' => ['nullable', 'string', 'max:100'],
            'branch_name_en' => ['nullable', 'string', 'max:100'],
            'comment_ar' => ['required', 'string', 'max:1000'],
            'comment_en' => ['required', 'string', 'max:1000'],
        ]);

        $review = Review::create([...$validated, 'source' => 'Google', 'is_published' => true]);
        return response()->json(['review' => $review], 201);
    }

    public function deleteReview(Review $review)
    {
        $review->delete();
        return response()->json(['message' => 'Review deleted.']);
    }
}
