<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return view('welcome');
});


Route::controller(TestController::class)->group(function () {
    Route::get('/deneme', 'test')->name('test');
    Route::get('/detail', 'detail')->name('detail');
});


Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/deneme', [TestController::class, 'test'])->name('test');
    Route::get('/detail', [TestController::class, 'detail'])->name('detail');

    Route::get('/kitaplar', [BookController::class, 'index'])->name('books.index');
    Route::get('/kitaplar/ekle', [BookController::class, 'create'])->name('books.create');
    Route::post('/kitaplar/ekle', [BookController::class, 'store'])->name('books.store');
    Route::get('/kitaplar/{id}', [BookController::class, 'edit'])->name('books.edit');
    Route::post('/kitaplar/{id}', [BookController::class, 'update'])->name('books.update');
    Route::get('/kitaplar/sil/{id}', [BookController::class, 'delete'])->name('books.delete');
});
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
