<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->prepend(\App\Http\Middleware\CorsPrivateNetworkMiddleware::class);
        $middleware->append(\App\Http\Middleware\SecurityHeadersMiddleware::class);

        $middleware->encryptCookies(except: [
            'sid_admin_token',
        ]);

        $middleware->validateCsrfTokens(except: [
            'register-village',
            'register-user',
            'register',
            'tambah-instansi',
            'instansi',
            'users/*/password',
            'user/*/password',
            'users/password',
            'user/password',
            'tambah-password',
        ]);

        $middleware->alias([
            'admin.auth' => \App\Http\Middleware\EnsureAdminAuthenticated::class,
            'admin.role' => \App\Http\Middleware\EnsureAdminRole::class,
            'tenant.context' => \App\Http\Middleware\ResolveTenantContext::class,
            'module.active' => \App\Http\Middleware\EnsureModuleActive::class,
            'feature.allowed' => \App\Http\Middleware\EnsureFeatureAllowed::class,
            'feature.quota' => \App\Http\Middleware\ValidateFeatureQuota::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
