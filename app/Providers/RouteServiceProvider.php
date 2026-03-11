<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Namespace aplicado aos controllers.
     *
     * @var string
     */
    protected $namespace = 'App\Http\Controllers';

    /**
     * Caminho para a "home" do sistema.
     */
    public const HOME = '/dash';

    /**
     * Inicialização do provider.
     */
    public function boot()
    {
        parent::boot();
    }

    /**
     * Define as rotas da aplicação.
     */
  public function map()
{
    $this->mapApiRoutes();
    $this->mapWebRoutes();
    $this->mapAdminRoutes(); // <- se dash estiver no admin.php, precisa disso
}

    /**
     * Rotas web (site público).
     */
    protected function mapWebRoutes()
    {
        Route::middleware('web')
            ->namespace($this->namespace)
            ->group(base_path('routes/web.php'));
    }

    /**
     * Rotas do painel admin.
     */
    protected function mapAdminRoutes()
    {
        Route::prefix('admin') // todas começam com /admin
            ->middleware(['web']) // adiciona 'auth' se quiser restringir
            ->namespace($this->namespace . '\Admin')
            ->group(base_path('routes/admin.php'));
    }

    /**
     * Rotas API (stateless).
     */
    protected function mapApiRoutes()
    {
        Route::prefix('api')
            ->middleware('api')
            ->namespace($this->namespace)
            ->group(base_path('routes/api.php'));
    }
}