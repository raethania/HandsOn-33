<?php 

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

    Route::get('/product', [ProductController::class, 'index']);
    Route::get('/product/{id}', [ProductController::class, 'show']);
    Route::post('/product', [ProductController::class,'store']);
?>