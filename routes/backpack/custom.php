<?php

use Illuminate\Support\Facades\Route;

// --------------------------
// Custom Backpack Routes
// --------------------------
// This route file is loaded automatically by Backpack\CRUD.
// Routes you generate using Backpack\Generators will be placed here.

Route::group([
    'prefix' => config('backpack.base.route_prefix', 'admin'),
    'middleware' => array_merge(
        (array) config('backpack.base.web_middleware', 'web'),
        (array) config('backpack.base.middleware_key', 'admin')
    ),
    'namespace' => 'App\Http\Controllers\Admin',
], function () { // custom admin routes
    Route::crud('user', 'UserCrudController');
    Route::crud('contact', 'ContactCrudController');
    Route::crud('student-info', 'StudentInfoCrudController');
    Route::crud('volunteer', 'VolunteerCrudController');
    Route::crud('career', 'CareerCrudController');
    Route::crud('job-application', 'JobApplicationCrudController');
    Route::crud('event', 'EventCrudController');
    Route::crud('past-event', 'PastEventCrudController');
    Route::crud('open-application', 'OpenApplicationCrudController');
}); // this should be the absolute last line of this file

/**
 * DO NOT ADD ANYTHING HERE.
 */
