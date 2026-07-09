<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

// Public Routes (No Auth)
Route::get('/', [PublicController::class, 'index'])->name('public.index');
Route::get('/article/{slug}', [PublicController::class, 'show'])->name('public.show');
Route::post('/article/{article}/comment', [PublicController::class, 'storeComment'])->name('public.comment.store');

// Authenticated Routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Redirect /dashboard to /dashboard/articles
    Route::get('/dashboard', function () {
        return redirect()->route('articles.index');
    })->name('dashboard');

    // Article CRUD
    Route::resource('dashboard/articles', ArticleController::class);

    // Category CRUD (except show, create, edit since we handle them on index with forms/modals)
    Route::resource('dashboard/categories', CategoryController::class)->except(['show', 'create', 'edit']);

    // Profile management (Breeze default)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
