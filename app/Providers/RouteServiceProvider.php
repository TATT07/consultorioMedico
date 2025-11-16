<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * El home al que se redirige después del login.
     */
    public const HOME = '/dashboard';

    /**
     * Configuración de rutas del sistema.
     */
    public function boot(): void
    {
        // Límite de peticiones API
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Registro de rutas
        $this->routes(function () {

            // Rutas API
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // Rutas web principales
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            // Rutas de autenticación Breeze (register, login, reset)
            Route::middleware('web')
                ->group(base_path('routes/auth.php'));
        });
    }
}
