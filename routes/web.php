<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;

Route::get('/', [NewsController::class, 'index'])->name('news.index');
Route::get('/api/news', [NewsController::class, 'getNews'])->name('news.get');
Route::get('/api/news/search', [NewsController::class, 'search'])->name('news.search');
