<?php

use App\Http\Controllers\BlogPageController;
use App\Http\Controllers\PortfolioPageController;
use App\Http\Controllers\WorksPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioPageController::class, 'index'])->name('portfolio');
Route::get('/home', function () {
    return redirect()->route('portfolio');
});

Route::get('/works', [WorksPageController::class, 'index'])->name('works');
Route::get('/blog', [BlogPageController::class, 'index'])->name('blog');
