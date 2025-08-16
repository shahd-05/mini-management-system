<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
Route::resource('items', ItemController::class);
Route::get('/search', [ItemController::class, 'search'])->name('items.search');
Route::get('/', function () {
    return redirect()->route('items.index');
});
