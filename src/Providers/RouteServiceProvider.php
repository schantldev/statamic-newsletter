<?php

namespace SchantlDev\Newsletter\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;

final class RouteServiceProvider extends ServiceProvider
{
    protected $namespace = '\SchantlDev\Newsletter\Http\Controllers';

    private $newsletter_middleware = [
        \App\Http\Middleware\EncryptCookies::class,
        \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \Illuminate\Routing\Middleware\SubstituteBindings::class,
    ];

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerMiddlewareGroup();
        parent::boot();
    }


    /**
     * Define the routes for the application.
     *
     * @return void
     */
    public function map()
    {
        Route::middleware('schantldev.newsletter')
            ->namespace($this->namespace)
            ->group(__DIR__ . '/../../routes/newsletter.php');
    }

    private function registerMiddlewareGroup()
    {
        $this->app->make(Router::class)->middlewareGroup('schantldev.newsletter', $this->newsletter_middleware);
    }
}
