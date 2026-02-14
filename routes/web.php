<?php

use App\Http\Controllers\CatRecordController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Dashboard;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/events', [CatRecordController::class, 'events']);
Route::post('/save', [CatRecordController::class, 'store']);
Route::post('/update/{id}', [CatRecordController::class, 'update']);
Route::delete('/delete/{id}', [CatRecordController::class, 'destroy']);

Route::get('/', [CatRecordController::class,'calendar']);

Route::resource('admin', Dashboard::class)->middleware('isLogin');



//  login dan logout route
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login_proses', [AuthController::class, 'login_proses'])->name('login_proses');


