<?php

use Illuminate\Support\Facades\Route;

// Serve the Vue 3 SPA for all non-API web routes (supports /ar, /en, /admin, etc.)
Route::get('/{any?}', function () {
    return view('app');
})->where('any', '^(?!api|storage).*$');
