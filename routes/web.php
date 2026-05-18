<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\BarangMasukController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\SuplierController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\UserController;


Route::view('/dashboard','template.beranda')->name('dashboard');

Route::get('/', function () {
    return view('login.view');
})->name('login');

Route::controller(LoginController::class)->group(function(){
    Route::post('/login/proses','proses');
    Route::get('/logout','logout');
});

Route::prefix('barang')->group(function () {
    Route::get('/', [BarangController::class, 'index']);
    Route::get('/tambah', [BarangController::class, 'tambah']);
    Route::post('/simpan', [BarangController::class, 'simpan']);
    Route::get('/hapus/{id}', [BarangController::class, 'hapus']);
    Route::post('/edit/{id}', [BarangController::class, 'edit']);
    Route::post('/update', [BarangController::class, 'update']);
});

Route::prefix('suplier')->group(function () {
    Route::get('/', [SuplierController::class, 'index']);
    Route::get('/tambah', [SuplierController::class, 'tambah']);
    Route::post('/simpan', [SuplierController::class, 'simpan']);
    Route::get('/hapus/{id}', [SuplierController::class, 'hapus']);
    Route::post('/edit/{id}', [SuplierController::class, 'edit']);
    Route::post('/update', [SuplierController::class, 'update']);
});
Route::prefix('pelanggan')->group(function () {
    Route::get('/', [PelangganController::class, 'index']);
    Route::get('/tambah', [PelangganController::class, 'tambah']);
    Route::post('/simpan', [PelangganController::class, 'simpan']);
    Route::get('/hapus/{id}', [PelangganController::class, 'hapus']);
    Route::post('/edit/{id}', [PelangganController::class, 'edit']);
    Route::post('/update', [PelangganController::class, 'update']);
});
Route::prefix('user')->group(function () {
    Route::get('/', [UserController::class, 'index']);
    Route::get('/tambah', [UserController::class, 'tambah']);
    Route::post('/simpan', [UserController::class, 'simpan']);
    Route::get('/hapus/{id}', [UserController::class, 'hapus']);
    Route::post('/edit/{id}', [UserController::class, 'edit']);
    Route::post('/update', [UserController::class, 'update']);
});
Route::prefix('barangmasuk')->group(function () {
    Route::get('/', [BarangMasukController::class, 'index']);
    Route::get('/tambah', [BarangMasukController::class, 'tambah']);
    Route::get('/datatemp', [BarangMasukController::class, 'datatemp']);
    Route::get('/carisuplier', [BarangMasukController::class, 'carisuplier']);
    Route::get('/caribarang', [BarangMasukController::class, 'caribarang']);
    Route::post('/simpantemp', [BarangMasukController::class, 'simpantemp']);
    Route::get('/hapus/{id}', [BarangMasukController::class, 'hapus']);
    Route::post('/hapustemp', [BarangMasukController::class, 'hapustemp']);
    Route::post('/batal', [BarangMasukController::class, 'batal']);
    Route::post('/simpan', [BarangMasukController::class, 'simpan']);
    Route::post('/detail', [BarangMasukController::class, 'detail']);

});