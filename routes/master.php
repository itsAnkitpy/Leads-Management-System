<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\master\ClientController;
use App\Http\Controllers\master\UserController;
use App\Http\Controllers\master\MenuController;
use App\Http\Controllers\master\StatusController;
use App\Http\Controllers\master\FormConfigController;
use App\Http\Controllers\master\FlavourController;
use App\Http\Controllers\master\NotificationTemplateController;
use App\Http\Controllers\master\NotificationTriggerController;
use App\Http\Controllers\master\BulkWhatsappController;

Route::middleware(['auth', 'route.guard'])->group(function () {
    // clients routes
    Route::get('/master/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/master/clients/data', [ClientController::class, 'datatable'])->name('clients.data');
    Route::post('/master/clients/create', [ClientController::class, 'create'])->name('clients.create');
    Route::put('/master/clients/update/{id}', [ClientController::class, 'update'])->name('clients.update');
    Route::get('/master/clients/{id}/form-config', [ClientController::class, 'getFormConfig'])->name('clients.getFormConfig');
    Route::post('/master/clients/save-form-config', [ClientController::class, 'saveFormConfig'])->name('clients.saveFormConfig');

    // users
    Route::get('/master/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/master/users/create', [UserController::class, 'create'])->name('users.create');
    Route::get('/master/users/data', [UserController::class, 'dataTable'])->name('users.dataTable');
    Route::put('/master/users/update/{id}', [UserController::class, 'update'])->name('users.update');
    Route::post('/master/users/save-menu-config', [UserController::class, 'saveMenuConfig'])->name('users.saveMenuConfig');

    // menu
    Route::get('/master/menu', [MenuController::class, 'index'])->name('menu.index');
    Route::post('/master/menu/create', [MenuController::class, 'create'])->name('menu.create');
    Route::get('/master/menu/data', [MenuController::class, 'dataTable'])->name('menu.dataTable');
    Route::put('/master/menu/update/{id}', [MenuController::class, 'update'])->name('menu.update');
    Route::get('/api/menus', [MenuController::class, 'getMenus'])->name('api.menus');

    // form config
    Route::get('/master/form/config', [FormConfigController::class, 'index'])->name('form.config.index');
    Route::post('/master/form/config/create', [FormConfigController::class, 'create'])->name('form.config.create');
    Route::get('/master/form/config/data', [FormConfigController::class, 'dataTable'])->name('form.config.dataTable');
    Route::put('/master/form/config/update/{id}', [FormConfigController::class, 'update'])->name('form.config.update');
    Route::get('/master/form/configs-for-client', [FormConfigController::class, 'getFormConfigsForClient'])->name('form.config.forClient');
});

Route::middleware(['auth', 'route.guard', 'new.db.connection'])->group(function () {
    // status
    Route::get('/master/status', [StatusController::class, 'index'])->name('status.index');
    Route::post('/master/status/create', [StatusController::class, 'create'])->name('status.create');
    Route::get('/master/status/data', [StatusController::class, 'dataTable'])->name('status.dataTable');
    Route::put('/master/status/update/{id}', [StatusController::class, 'update'])->name('status.update');
    Route::get('/master/status/workflows', [StatusController::class, 'getWorkflows'])->name('status.workflows.get');
    Route::post('/master/status/workflow/save', [StatusController::class, 'saveWorkflow'])->name('status.workflow.save');

    // flavours
    Route::get('/master/flavour', [FlavourController::class, 'index'])->name('flavour.index');
    Route::post('/master/flavour/create', [FlavourController::class, 'create'])->name('flavour.create');
    Route::get('/master/flavour/data', [FlavourController::class, 'dataTable'])->name('flavour.dataTable');
    Route::put('/master/flavour/update/{id}', [FlavourController::class, 'update'])->name('flavour.update');

    // notification templates
    Route::resource('/master/notification-templates', NotificationTemplateController::class)->except(['show']);
    Route::resource('/master/notification-triggers', NotificationTriggerController::class)->except(['show']);

    // Bulk WhatsApp Routes
    Route::get('/master/bulk-whatsapp', [BulkWhatsappController::class, 'index'])->name('bulk-whatsapp.index');
    Route::post('/master/bulk-whatsapp/send', [BulkWhatsappController::class, 'send'])->name('bulk-whatsapp.send');
});
