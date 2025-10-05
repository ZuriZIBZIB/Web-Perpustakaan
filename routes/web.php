<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BookController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// Halaman home setelah login
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware('auth');

// Redirect dari root ke home jika sudah login
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('home');
    }
    return view('welcome');
});

Route::middleware(['auth','admin'])->prefix('admin')->group(function () {
   Route::resource('books', BookController::class)-> names([
    'index' => 'admin.books.index',
    'create' => 'admin.books.create',
    'store' => 'admin.books.store',
    'edit' => 'admin.books.edit',
    'update' => 'admin.books.update',
    'destroy' => 'admin.books.destroy', 

   ]);
     // Route langsung ke halaman index buku admin
     Route::get('books', [BookController::class, 'index'])->name('admin.books.index');
});