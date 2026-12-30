<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
        ]);

        $middleware->redirectGuestsTo(function (Request $request) {
            if ($request->is('backoffice') || $request->is('backoffice/*')) {
                return route('admin.login');
            }

            return route('public.login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Throwable $e, Request $request) {
            if (
                $e instanceof HttpExceptionInterface
                || $e instanceof ValidationException
                || $e instanceof AuthenticationException
                || $e instanceof ModelNotFoundException
            ) {
                return null;
            }

            if (! config('app.debug')) {
                return null;
            }

            if (! (bool) getenv('VERCEL') && ! $request->is('booking/*')) {
                return null;
            }

            $file = str_replace(base_path() . DIRECTORY_SEPARATOR, '', $e->getFile());
            $summary = sprintf('%s: %s @ %s:%d', $e::class, $e->getMessage(), $file, $e->getLine());

            if ($request->expectsJson()) {
                return response()->json(['error' => $summary], 500);
            }

            return response($summary, 500, ['Content-Type' => 'text/plain; charset=UTF-8']);
        });
    })->create();

if ((bool) getenv('VERCEL')) {
    $app->useStoragePath('/tmp/storage');
}

return $app;
