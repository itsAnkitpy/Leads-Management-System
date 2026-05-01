<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\lead\LeadController;

Route::middleware(['auth', 'route.guard', 'new.db.connection'])->group(function () {
    // lead routes
    Route::get('/operation/lead', [LeadController::class, 'index'])->name('lead.index');
    Route::get('/operation/lead/data', [LeadController::class, 'datatable'])->name('lead.dataTable');
    Route::post('/operation/lead/create', [LeadController::class, 'create'])->name('lead.create');
    Route::put('/operation/lead/update/{id}', [LeadController::class, 'update'])->name('lead.update');
    Route::post('/operation/lead/update-status/{id}', [LeadController::class, 'updateStatus'])->name('lead.updateStatus');
});