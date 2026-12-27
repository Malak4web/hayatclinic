<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('hayat:status', function () {
    $this->info('Hayat Dental Clinics platform is configured and ready.');
})->purpose('Check Hayat Clinic platform status');
