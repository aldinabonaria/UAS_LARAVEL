<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CategoryBlogController;
use App\Http\Controllers\SettingSeoController;

use App\Http\Controllers\PageController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| FRONTEND
|--------------------------------------------------------------------------
*/

// HOME → artikel
Route::get('/', [PostController::class, 'index'])->name('home');

// Artikel
Route::get('/articles', [PostController::class, 'index'])->name('articles.index');
Route::get('/articles/{post:slug}', [PostController::class, 'show'])->name('articles.show');

// Halaman statis
Route::get('/about', fn () => view('about', ['title' => 'About']))->name('about');
Route::get('/contact', fn () => view('contact', ['title' => 'Contact']))->name('contact');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');

/*
|--------------------------------------------------------------------------
| WILDCARD PAGE (PALING TERAKHIR)
|--------------------------------------------------------------------------
*/
Route::get('/{slug}', [PageController::class, 'showBySlug'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('page.show');
