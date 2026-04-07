<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * ════════════════════════════════════════════════════
     * Middleware عام يُطبَّق على كل الطلبات
     * Laravel 10 — المسارات الصحيحة والمُختبَرة
     * ════════════════════════════════════════════════════
     */
    protected $middleware = [
        // TrustProxies يبقى في App (ملف محلي)
        \App\Http\Middleware\TrustProxies::class,

        // HandleCors → Illuminate\Http\Middleware (صحيح في L10)
        \Illuminate\Http\Middleware\HandleCors::class,

        // PreventRequestsDuringMaintenance → Foundation\Http (صحيح في L10)
        \App\Http\Middleware\PreventRequestsDuringMaintenance::class,

        // ValidatePostSize → Foundation\Http\Middleware (وليس Http\Middleware)
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,

        // TrimStrings → Foundation\Http\Middleware
        \Illuminate\Foundation\Http\Middleware\TrimStrings::class,

        // ConvertEmptyStringsToNull → Foundation\Http\Middleware
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
    ];

    /**
     * ════════════════════════════════════════════════════
     * مجموعات الـ Middleware
     * ════════════════════════════════════════════════════
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\SecurityHeaders::class,
        ],

        'api' => [
            \Illuminate\Routing\Middleware\ThrottleRequests::class . ':api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];

    /**
     * ════════════════════════════════════════════════════
     * أسماء مختصرة للـ Middleware (aliases)
     * ════════════════════════════════════════════════════
     */
    protected $middlewareAliases = [
        'auth'             => \Illuminate\Auth\Middleware\Authenticate::class,
        'auth.basic'       => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'auth.session'     => \Illuminate\Session\Middleware\AuthenticateSession::class,
        'cache.headers'    => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can'              => \Illuminate\Auth\Middleware\Authorize::class,
        'guest'            => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'precognitive'     => \Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests::class,
        'signed'           => \App\Http\Middleware\ValidateSignature::class,
        'throttle'         => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified'         => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,

        // Middleware مخصص للمشروع
        'is.admin'         => \App\Http\Middleware\IsAdmin::class,
        'is.client'        => \App\Http\Middleware\IsClient::class,
    ];
}
