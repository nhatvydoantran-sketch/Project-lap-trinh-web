<?php

use Illuminate\Support\Facades\Route;

// Nạp trong nhóm crm. có auth và can:access CRM. Các trang này chỉ đọc.
Route::view('/preview/leads', 'crm::permission-preview', ['title' => 'Khách hàng tiềm năng'])
    ->middleware('can:crm.leads.view')->name('preview.leads');

Route::view('/preview/opportunities', 'crm::permission-preview', ['title' => 'Cơ hội kinh doanh'])
    ->middleware('can:crm.opportunities.view')->name('preview.opportunities');

Route::view('/preview/activities', 'crm::permission-preview', ['title' => 'Hoạt động chăm sóc'])
    ->middleware('can:crm.activities.view')->name('preview.activities');

Route::view('/preview/calendar', 'crm::permission-preview', ['title' => 'Lịch hẹn'])
    ->middleware('can:crm.activities.view')->name('preview.calendar');

Route::view('/preview/quotes', 'crm::permission-preview', ['title' => 'Xem báo giá'])
    ->middleware('can:crm.quotes.view')->name('preview.quotes');

Route::view('/preview/pipeline', 'crm::permission-preview', ['title' => 'Pipeline'])
    ->middleware('can:crm.pipeline.view')->name('preview.pipeline');

Route::view('/preview/leads/new', 'crm::permission-preview', ['title' => 'New Lead'])
    ->middleware('can:crm.leads.create')->name('preview.leads.new');

Route::view('/preview/activities/new', 'crm::permission-preview', ['title' => 'New Activity'])
    ->middleware('can:crm.activities.create')->name('preview.activities.new');
