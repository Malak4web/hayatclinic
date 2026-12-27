<?php

namespace App\Http\Controllers;

use App\Services\ClinicSeoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function __construct(private readonly ClinicSeoService $seo)
    {
    }

    public function spa(Request $request): Response
    {
        $seoData = $this->seo->buildPageSeo($request);

        $response = response()->view('app', ['seo' => $seoData]);

        if ($seoData['isAdmin']) {
            $response->header('X-Robots-Tag', 'noindex, nofollow, noarchive');
        } else {
            $response->header('X-Robots-Tag', 'index, follow, max-image-preview:large, max-snippet:-1');
        }

        return $response;
    }

    public function sitemap(Request $request): Response
    {
        return response($this->seo->buildSitemapXml($request), 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    public function robots(Request $request): Response
    {
        return response($this->seo->buildRobotsTxt($request), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    public function llms(Request $request): Response
    {
        return response($this->seo->buildLlmsTxt($request, false), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    public function llmsFull(Request $request): Response
    {
        return response($this->seo->buildLlmsTxt($request, true), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    public function manifest(Request $request): JsonResponse
    {
        $baseUrl = $this->seo->baseUrl($request);

        return response()->json([
            'name' => 'عيادات الحياة لطب الأسنان | Al-Hayat Dental Clinics',
            'short_name' => 'Al-Hayat Dental',
            'description' => 'Luxury Dental Clinics in Sheikh Zayed, 6th of October & Mohandessin — Digital Hollywood Smile, Swiss E-Max Veneers & 3D Guided Dental Implants.',
            'start_url' => '/',
            'display' => 'standalone',
            'background_color' => '#FAF7F2',
            'theme_color' => '#0A3D38',
            'lang' => 'ar',
            'dir' => 'rtl',
            'icons' => [
                [
                    'src' => $baseUrl . '/images/official/logo-luxury.jpg',
                    'sizes' => '512x512',
                    'type' => 'image/jpeg',
                    'purpose' => 'any maskable',
                ],
            ],
        ])->header('Content-Type', 'application/manifest+json; charset=UTF-8')
          ->header('Cache-Control', 'public, max-age=86400');
    }
}
