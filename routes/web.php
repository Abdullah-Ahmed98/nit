<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/cases', [PageController::class, 'cases'])->name('cases.index');
Route::get('/cases/{slug}', [PageController::class, 'caseStudy'])->name('cases.show');
Route::get('/profile', [PageController::class, 'profile'])->name('profile');
Route::get('/profile/cv', [PageController::class, 'downloadCv'])->name('profile.cv');
Route::get('/blog', [PageController::class, 'blog'])->name('blog.index');
Route::get('/blog/{slug}', [PageController::class, 'post'])->name('blog.show');