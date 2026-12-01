<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('portal.home');
})->name('portal.home');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard.index');
    })->name('dashboard');
});
