<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\NavigationItemController as AdminNavigationItemController;
use App\Http\Controllers\Admin\SupportChatController as AdminSupportChatController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupportChatController;
use Illuminate\Support\Facades\Route;

// Public article & locale routes
Route::get('/', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');
Route::post('/locale', [LocaleController::class, 'update'])->name('locale.update');

// Guest authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Authenticated user routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Customer service chat for users
    Route::get('/support', [SupportChatController::class, 'index'])->name('support.index');
    Route::get('/support/messages', [SupportChatController::class, 'messages'])->name('support.messages');
    Route::post('/support', [SupportChatController::class, 'store'])->name('support.store');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('articles', AdminArticleController::class)->except(['show']);
    Route::resource('contacts', AdminContactController::class)->except(['show']);
    Route::resource('navigations', AdminNavigationItemController::class)->except(['show']);
    Route::get('comments', [AdminCommentController::class, 'index'])->name('comments.index');
    Route::delete('comments/{comment}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');

    // Customer service inbox for admin
    Route::get('support', [AdminSupportChatController::class, 'index'])->name('support.index');
    Route::get('support/{user}', [AdminSupportChatController::class, 'show'])->name('support.show');
    Route::get('support/{user}/messages', [AdminSupportChatController::class, 'messages'])->name('support.messages');
    Route::post('support/{user}', [AdminSupportChatController::class, 'store'])->name('support.store');
});
