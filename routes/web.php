<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SupplierController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;

use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard',function(){
    return view('dashboard');
})->middleware('auth');

//role admin
Route::middleware(['auth', 'role:admin'])->group(function()
{
    Route::get('/admin/dashboard',[AdminController::class, 'index'])->name('admin.dashboard');
});

// Route untuk supplier
Route::middleware(['auth', 'role:supplier'])->group(function()
{
    Route::get('/supplier/dashboard', [SupplierController::class, 'dashboard'])->name('supplier.dashboard');
});


//role user
Route::middleware(['auth', 'role:user'])->group(function()
{
    Route::get('/user/dashboard',[UserController::class, 'index'])->name('user.dashboard');
});
//Route login
Route::get('/login',[AuthController::class, 'ShowLoginForm'])->name('login.form');
Route::post('/login',[AuthController::class, 'login'])->name('login.process');
Route::get('/logout',[AuthController::class, 'logout'])->name('logout');

//Eloquent ORM
Route::resource('/suppliers', SupplierController::class);
Route::resource('/products', ProductController::class);