<?php

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        api:__DIR__.'/../routes/api.php',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function(ModelNotFoundException $e){
            return response()->json([
                'success' => false,
                'message' => "Data Tidak DItemukan",
                'error' => null
            ], 404);
        });

        $exceptions->render(function(ValidationException $e){
            return response()->json([
                'success' => false,
                'message' => "Validasi Gagal",
                'error' => null
            ], 404);
        });
        
        $exceptions->render(function(NotFoundHttpException $e){
            return response()->json([
                'success' => false,
                'message' => "Route tidak di temukan",
                'error' => null
            ], 404);
        });

    })->create();
