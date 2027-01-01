<?php

use Illuminate\Support\Facades\Route;
use Modules\CRM\Http\Controllers\ActivityController;

// Inherits auth, can:access CRM, prefix modules/crm, name crm.
Route::get('/activities', [ActivityController::class, 'index'])
    ->middleware('can:crm.activities.view')
    ->name('activities.index');

Route::get('/activities/create', [ActivityController::class, 'create'])
    ->middleware(['can:crm.activities.view', 'can:crm.activities.create'])
    ->name('activities.create');

Route::post('/activities', [ActivityController::class, 'store'])
    ->middleware(['can:crm.activities.view', 'can:crm.activities.create'])
    ->name('activities.store');
Route::get('/activities/calendar', [ActivityController::class, 'calendar'])
    ->middleware('can:crm.activities.view')
    ->name('activities.calendar');