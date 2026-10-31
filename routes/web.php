<?php

use Illuminate\Support\Facades\Route;

// Rute Publik (Menggunakan komponen single-file yang baru dibuat)
Route::livewire('/', 'post-list')->name('home');
Route::livewire('/blog/{post:slug}', 'show-post')->name('posts.show');

// Ganti baris rute dashboard yang lama dengan baris ini:
Route::livewire('/dashboard', 'pages::dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/unsubscribe/{token}', function ($token) {
    $subscriber = \App\Models\Subscriber::where('token', $token)->firstOrFail();
    $subscriber->delete();

    return view('unsubscribed');
})->name('unsubscribe');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::livewire('/posts', 'pages::posts.index')->name('posts.index');
    Route::livewire('/posts/create', 'pages::posts.create')->name('posts.create');
    Route::livewire('/users', 'pages::users.index')->name('users.index')->middleware('can:manage users');
    Route::livewire('/comments', 'pages::comments.index')->name('comments.index');
});

require __DIR__.'/settings.php';
