<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\LoanDetailController;
use Illuminate\Support\Facades\Auth;

Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login')->name('login.submit');
    Route::post('/logout', 'logout')->name('logout');
});

Route::middleware('auth')->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::controller(LoanDetailController::class)->prefix('loan-details')->group(function () {
        Route::get('/', 'index')->name('loan.details');            
        Route::get('/process', 'processPage')->name('loan.process.page');  
        Route::post('/process', 'processData')->name('loan.process.data');
    });

});
