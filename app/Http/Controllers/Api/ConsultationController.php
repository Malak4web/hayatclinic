<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OnlineConsultation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ConsultationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'patient_name' => ['required', 'string', 'min:2', 'max:120'],
            'patient_phone' => ['required', 'string', 'min:8', 'max:30'],
            'concern_type' => ['required', 'string', 'max:100'],
            'patient_notes' => ['nullable', 'string', 'max:1500'],
            'xray_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
        ]);

        $imagePath = null;
        if ($request->hasFile('xray_image')) {
            $stored = $request->file('xray_image')->store('xrays', 'public');
            $imagePath = '/storage/'.$stored;
        }

        $referenceCode = 'HYT-X'.now()->format('y').'-'.strtoupper(Str::random(4));

        $consultation = OnlineConsultation::create([
            'reference_code' => $referenceCode,
            'branch_id' => $validated['branch_id'],
            'service_id' => $validated['service_id'] ?? null,
            'patient_name' => $validated['patient_name'],
            'patient_phone' => $validated['patient_phone'],
            'concern_type' => $validated['concern_type'],
            'patient_notes' => $validated['patient_notes'] ?? null,
            'xray_image_path' => $imagePath,
            'status' => 'new',
        ]);

        $consultation->load(['branch', 'service']);

        return response()->json([
            'message' => 'Free online consultation submitted successfully.',
            'consultation' => $consultation,
        ], 201);
    }

    public function track(string $code)
    {
        $consultation = OnlineConsultation::with(['branch', 'service'])
            ->where('reference_code', strtoupper(trim($code)))
            ->first();

        if (! $consultation) {
            return response()->json(['message' => 'Reference code not found.'], 404);
        }

        return response()->json(['consultation' => $consultation]);
    }
}
