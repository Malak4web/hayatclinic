<?php

use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

// Technical SEO, GEO & AEO endpoints
Route::get('/sitemap.xml', [SeoController::class, 'sitemap']);
Route::get('/robots.txt', [SeoController::class, 'robots']);
Route::get('/llms.txt', [SeoController::class, 'llms']);
Route::get('/llms-full.txt', [SeoController::class, 'llmsFull']);
Route::get('/manifest.webmanifest', [SeoController::class, 'manifest']);

// Serve the Vue 3 SPA with full server-rendered SEO/GEO/AEO metadata & semantic HTML
Route::get('/{any?}', [SeoController::class, 'spa'])
    ->where('any', '^(?!api|storage).*$');
