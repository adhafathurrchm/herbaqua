<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SpeciesController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/database', [SpeciesController::class, 'index'])->name('species.index');
Route::get('/berita/{id}', [HomeController::class, 'showNews'])->name('news.show');
Route::get('/blog', [HomeController::class, 'blogIndex'])->name('blog.index');
Route::get('/blog/{id}', [HomeController::class, 'showBlog'])->name('blog.show');
