<?php

use App\Http\Controllers\LaporanController;
use App\Http\Controllers\transaksiController;
use App\Http\Controllers\supplierController;
use App\Http\Controllers\customerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use PHPUnit\TextUI\Configuration\LoggingNotConfiguredException;


Route::get('/', [HomeController::class, 'index']);

Route::get('/settings/user', [UserController::class, 'user']);
Route::post('settings/adduser', [UserController::class, 'adduser']);
Route::get('/settings/user/edit/{id_admin}', [UserController::class, 'edituser']);
Route::post('/user/saveedituser', [UserController::class, 'saveedituser']);
Route::post('/user/deleteuser', [UserController::class, 'deleteuser']);

Route::get('/kategori', [HomeController::class, 'kategori']);
Route::post('/addkategori', [HomeController::class, 'addkategori']);
Route::post('/kategori/deletekategori', [HomeController::class, 'deletekategori']);
Route::put('/updatekategori', [HomeController::class, 'updatekategori']);

Route::get('/login', [HomeController::class, 'login']);
Route::post('/login', [LoginController::class, 'prosesLogin']);
Route::get('/logout', [HomeController::class, 'logout']);

Route::get('/customer', [customerController::class, 'customer']);
Route::post('/addcustomer', [customerController::class, 'addcustomer']);
Route::get('/customer/edit/{customer_id}', [customerController::class, 'editcustomer']);
Route::post('/customer/saveeditcustomer', [customerController::class, 'saveeditcustomer']);
Route::post('/customer/deletecustomer', [customerController::class, 'deletecustomer']);
Route::get('/customer/cetak', [customerController::class, 'cetakcustomer']);

Route::get('/supplier', [supplierController::class, 'supplier']);
Route::post('/addsupplier', [supplierController::class, 'addsupplier']);
Route::get('/supplier/edit/{supplier_id}', [supplierController::class, 'editsupplier']);
Route::post('/supplier/saveeditsupplier', [supplierController::class, 'saveeditsupplier']);
Route::post('/supplier/deletemenu', [supplierController::class, 'deletesupplier']);
Route::get('/supplier/cetak', [supplierController::class, 'cetaksupplier']);

Route::get('/kategori/stock/{idkategori}', [HomeController::class, 'stock']);
Route::post('/kategori/stock/{idkategori}', [HomeController::class, 'addstock']);
Route::get('/kategori/stock/{idkategori}/edit/{idstock}', [HomeController::class, 'editstock']);
Route::post('/updatestock', [HomeController::class, 'saveeditstock']);
Route::get('/kategori/stock/{idkategori}/detail/{idstock}', [HomeController::class, 'detailstock']);

Route::get('/transaksi/barangmasuk', [transaksiController::class, 'barangmasuk']);
Route::post('/transaksi/addbarangmasuk', [transaksiController::class, 'addbarangmasuk']);
Route::get('/transaksi/barangmasuk/cetak', [transaksiController::class, 'cetakbarangmasuk']);
Route::post('/transaksi/addbarangmasuk/category', [transaksiController::class, 'getbarangbycategory']);

Route::get('/transaksi/barangkeluar', [transaksiController::class, 'barangkeluar']);
Route::post('/transaksi/addbarangkeluar', [transaksiController::class, 'addbarangkeluar']);
Route::get('/transaksi/barangkeluar/cetak', [transaksiController::class, 'cetakbarangkeluar']);
Route::post('/transaksi/addbarangkeluar/category', [transaksiController::class, 'getbarangbycategory']);

Route::get('/laporan/barangmasuk', [LaporanController::class, 'laporanbarangmasuk']);
Route::get('/laporan/barangkeluar', [LaporanController::class, 'laporanbarangkeluar']);
Route::get('/laporan/customer', [LaporanController::class, 'laporancustomer']);
Route::get('/laporan/supplier', [LaporanController::class, 'laporansupplier']);
Route::get('/laporan/barangmasuk/cetak', [LaporanController::class, 'cetakbarangmasuk']);
Route::get('/laporan/barangkeluar/cetak', [LaporanController::class, 'cetakbarangkeluar']);
Route::get('/laporan/customer/cetak', [LaporanController::class, 'cetakcustomer']);
Route::get('/laporan/supplier/cetak', [LaporanController::class, 'cetaksupplier']);