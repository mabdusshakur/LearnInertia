<?php

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CustomerController;

Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');