<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
        public function boot(): void
    {
        // Подключаем пакет Spatie Health
        // Убедитесь, что вы выполнили: composer require spatie/laravel-health
        if (class_exists(\Spatie\Health\Facades\Health::class)) {
            \Spatie\Health\Facades\Health::checks([
                \Spatie\Health\Checks\Checks\DatabaseCheck::new(),
                \Spatie\Health\Checks\Checks\CacheCheck::new(),
                \Spatie\Health\Checks\Checks\UsedDiskSpaceCheck::new()
                    ->warnWhenUsedSpaceIsAbovePercentage(70)
                    ->failWhenUsedSpaceIsAbovePercentage(90),
            ]);
        }
    }
}