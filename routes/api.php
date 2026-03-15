<?php 

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

    Route::apiResource("product", ProductController::class);
    Route::get('/product-trashed', [ProductController::class, 'trashed']);

    // Route::get('/product', [ProductController::class, 'index']);
    // Route::get('/product/{id}', [ProductController::class, 'show']);
    // Route::post('/product', [ProductController::class,'store']);
    
    // Route::put('/product/{product}', [ProductController::class,'update']);
    // Route::patch('/product/{product}', [ProductController::class,'update']);
    
    // Route::delete('/product/{id}', [ProductController::class,'destroy']);
    
    ?>