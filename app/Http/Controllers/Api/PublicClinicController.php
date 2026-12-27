<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BeforeAfterCase;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Package;
use App\Models\Review;
use App\Models\Service;

class PublicClinicController extends Controller
{
    public function bootstrap()
    {
        return response()->json([
            'clinic' => [
                'name_ar' => 'عيادات حياة لطب الأسنان',
                'name_en' => 'Hayat Dental Clinics',
                'google_rating' => 4.8,
                'google_reviews_count' => 56,
                'years_experience' => 15,
                'happy_smiles' => 12400,
                'socials' => [
                    'instagram' => 'https://instagram.com/hayat_clinics',
                    'facebook' => 'https://facebook.com',
                    'linkedin' => 'https://linkedin.com',
                    'linktree' => 'https://linktr.ee/hayat.clinic',
                ],
            ],
            'branches' => Branch::where('is_active', true)->orderBy('sort_order')->get(),
            'doctors' => Doctor::with('branch')->orderBy('sort_order')->get(),
            'services' => Service::with('leadDoctor')->orderBy('sort_order')->get(),
            'packages' => Package::where('is_active', true)->orderBy('sort_order')->get(),
            'cases' => BeforeAfterCase::with(['service', 'doctor'])->orderBy('sort_order')->get(),
            'reviews' => Review::where('is_published', true)->latest()->get(),
        ]);
    }
}
