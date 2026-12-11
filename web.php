<?php

use App\Http\Controllers\OsadsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [OsadsController::class, 'showLogin'])->name('login');
Route::post('/login', [OsadsController::class, 'login'])->name('login.post');
Route::post('/logout', [OsadsController::class, 'logout'])->name('logout');

Route::get('/dashboard', [OsadsController::class, 'dashboard'])->name('dashboard');

Route::get('/accreditation', [OsadsController::class, 'accreditation'])->name('accreditation');
Route::post('/accreditation', [OsadsController::class, 'storeAccreditation'])->name('accreditation.store');

Route::get('/events', [OsadsController::class, 'events'])->name('events');
Route::post('/events', [OsadsController::class, 'storeEvent'])->name('events.store');

Route::get('/financial', [OsadsController::class, 'financial'])->name('financial');
Route::post('/financial', [OsadsController::class, 'storeFinancial'])->name('financial.store');

Route::get('/records', [OsadsController::class, 'records'])->name('records');