<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        api: __DIR__ . '/../routes/api.php',
        apiPrefix: 'api',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // If using mcamara/laravel-localization
        // $middleware->web(append: [
        //     \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
        //     \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
        //     // Your custom LanguageMiddleware if needed
        //     // LanguageMiddleware::class,
        // ]);

        // Or alternatively:
        $middleware->alias([
            'localize'              => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
            'localizationRedirect'  => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
            'localeSessionRedirect' => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
            'localeCookieRedirect'  => \Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
            'localeViewPath'        => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class, // 👈 أضف هذا السطر
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
