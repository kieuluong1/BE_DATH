<?php

use App\Http\Controllers\NguoiDungController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('qr_scan');
});
Route::get('/home', [NguoiDungController::class, 'homeIndex']);
Route::get('/message/{id}', [NguoiDungController::class, 'messageIndex']);

Route::get('/admin/login', [AdminController::class, 'loginForm']);
Route::post('/admin/login', [AdminController::class, 'loginAction']);
Route::get('/admin/logout', [AdminController::class, 'logout']);
Route::get('/admin/phongs', [AdminController::class, 'phongIndex']);
Route::get('/admin/phongs/create', [AdminController::class, 'phongCreate']);
Route::post('/admin/phongs/store', [AdminController::class, 'phongStore']);
Route::post('/admin/phongs/{id}/tinh-trang', [AdminController::class, 'updateTinhTrangPhong']);
Route::get('/admin/phongs/{id}/edit', [AdminController::class, 'phongEdit']);
Route::put('/admin/phongs/{id}/update', [AdminController::class, 'phongUpdate']);
Route::delete('/admin/phongs/{id}/delete', [AdminController::class, 'phongDelete']);

// Trang admin mới
Route::get('/admin/bookings', [AdminController::class, 'bookingIndex']);
Route::post('/admin/bookings/{id}/trang-thai', [AdminController::class, 'capNhatTrangThaiDatPhong']);
Route::post('/admin/bookings/{id}/xoa', [AdminController::class, 'xoaDatPhong']);
Route::get('/admin/reviews', [AdminController::class, 'reviewIndex']);
Route::get('/admin/users', [AdminController::class, 'userIndex']);
// Route::get('/', function () {
//     return view('send_otp');
// });
