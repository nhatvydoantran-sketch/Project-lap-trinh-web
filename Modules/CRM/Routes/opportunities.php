<?php

use Illuminate\Support\Facades\Route;
use Modules\CRM\Http\Controllers\OpportunityController;
use Modules\CRM\Http\Controllers\QualificationController;

// Nạp trong nhóm crm. của web.php: đã có auth, can:access CRM và tiền tố modules/crm.
Route::get('/opportunities', [OpportunityController::class, 'index'])
    ->middleware(['can:crm.pipeline.view', 'can:crm.opportunities.view'])
    ->name('opportunities.index');

Route::get('/leads/{lead}/qualification', [QualificationController::class, 'show'])
    ->whereNumber('lead')
    ->middleware('can:crm.leads.assessment.view')
    ->name('leads.qualification');
