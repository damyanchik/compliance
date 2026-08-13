<?php

declare(strict_types=1);

namespace App\Component\Tariff\Infrastructure\Provider;

use App\Component\Tariff\Application\Port\TariffCodeRepository;
use App\Component\Tariff\Infrastructure\Persistence\Eloquent\Repository\EloquentTariffCodeRepository;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class TariffServiceProvider extends ServiceProvider
{
    /** Register any application services. */
    public function register(): void
    {
        $this->app->bind(
            TariffCodeRepository::class,
            EloquentTariffCodeRepository::class,
        );
    }

    /** Bootstrap any application services.*/
    public function boot(): void
    {
        Route::middleware('api')
            ->prefix('api')
            ->group(
                app_path('Component/Tariff/Presentation/Http/routes.php')
            );
    }
}
