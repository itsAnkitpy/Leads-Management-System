<?php

use App\Http\Controllers\master\RoleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\master\MenuController;
use App\Http\Controllers\master\ClientController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('logout', [LoginController::class, 'logout']);

Auth::routes();

Route::get('/', function () {
    return redirect()->to('home');
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    // menu routes
    Route::get('/user/menu', [MenuController::class, 'getUserMenu'])->name('menu.getUserMenu');
    Route::post('/save/menu/config', [MenuController::class, 'saveMenuConfig'])->name('menu.saveConfig');
    Route::get('/client/list', [ClientController::class, 'getClientList'])->name('get.client.list');
    Route::get('/switch/client', [ClientController::class, 'chooseClient'])->name('choose.client');
    Route::post('/update/client/config/{id}', [ClientController::class, 'updateClientConfig'])->name('update.client.config');
    Route::get('/get/client/config', [ClientController::class, 'getClientConfig'])->name('get.client.config');
});

Route::middleware(['auth', 'route.guard'])->group(function () {
    // Role routes
    Route::get('/master/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::get('/master/roles/data', [RoleController::class, 'dataTable'])->name('roles.data');
    Route::post('/master/roles/create', [RoleController::class, 'create'])->name('roles.create');
    Route::put('/master/roles/update/{id}', [RoleController::class, 'update'])->name('roles.update');
});
