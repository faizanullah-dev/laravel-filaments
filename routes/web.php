<?php

use Illuminate\Support\Facades\Route;

// Welcome page
Route::get('/', function () {
    return view('welcome');
});

// Dashboard routes
Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard');

// Products routes - Livewire Volt component
Route::get('/products', function () {
    return view('products.index');
})->name('products.index');

// Leads routes - Livewire Volt component
Route::get('/leads', function () {
    return view('leads.index');
})->name('leads.index');
