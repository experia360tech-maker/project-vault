<?php

use App\Http\Controllers\MonitorController;
use App\Http\Controllers\VaultController;
use App\Http\Middleware\Unlocked;
use Illuminate\Support\Facades\Route;

Route::view('/', 'vault')->name('home');
Route::controller(VaultController::class)->group(function (): void {
    Route::post('/unlock', 'unlock')->middleware('throttle:5,1')->name('unlock');
    Route::middleware(Unlocked::class)->group(function (): void {
        Route::get('/projects', 'index')->name('projects');
        Route::get('/websites/create', 'index')->name('website.create');
        Route::get('/websites/{id}', 'index')->name('website.show');
        Route::get('/websites/{id}/edit', 'index')->name('website.edit');
        Route::get('/websites/{id}/roles/create', 'index')->name('role.create');
        Route::get('/websites/{id}/roles/{account}/edit', 'index')->name('role.edit');
        Route::post('/websites/{id}/roles/{account?}', 'role')->name('role.save');
        Route::get('/parents/create', 'index')->name('parent.create');
        Route::get('/parents/{id}/edit', 'index')->name('parent.edit');
        Route::post('/parents/{id?}', 'parent')->name('parent.save');
        Route::post('/projects/{id?}', 'save')->name('save');
        Route::delete('/projects/{id}', 'delete')->name('delete');
        Route::post('/projects/{id}/reveal/{account}', 'reveal')->name('reveal');
        Route::post('/viewer/access', 'updateViewerAccess')->name('viewer.access');
        Route::post('/lock', 'lock')->name('lock');
    });
});

Route::middleware(Unlocked::class)->controller(MonitorController::class)->group(function (): void {
    Route::post('/monitor/run', 'run')->middleware('throttle:30,1')->name('monitor.run');
    Route::get('/monitor/status', 'status')->name('monitor.status');
    Route::post('/monitor/schedule/{group}', 'schedule')->name('monitor.schedule');
});
