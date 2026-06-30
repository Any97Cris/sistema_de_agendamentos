<?php

use App\Http\Helpers\ApiResponse;
use App\Http\Middleware\CheckRole;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias(['role' => CheckRole::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (ValidationException $e, $request) {
            if ($request->expectsJson()) {
                return ApiResponse::error(
                    'Os dados informados são inválidos.',
                    422,
                    $e->errors()
                );
            }
        });

        $exceptions->render(function (AuthenticationException $_, $request) {
            if ($request->expectsJson()) {
                return ApiResponse::error('Não autenticado.', 401);
            }
        });

        $exceptions->render(function (\Illuminate\Database\Eloquent\ModelNotFoundException $_, $request) {
            if ($request->expectsJson()) {
                return ApiResponse::notFound('Recurso não encontrado.');
            }
        });

        $exceptions->render(function (\Throwable $_, $request) {
            if ($request->expectsJson() && ! config('app.debug')) {
                return ApiResponse::error('Erro interno no servidor.', 500);
            }
        });
    })->create();
