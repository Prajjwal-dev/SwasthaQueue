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
        // QueueService binding
        $this->app->bind(\App\Services\QueueService::class, function () {
            return new \App\Services\QueueService(
                new \App\Services\PredictionEngine()
            );
        });

        // PredictionEngine binding
        $this->app->singleton(\App\Services\PredictionEngine::class, function () {
            return new \App\Services\PredictionEngine();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register model observers
        \App\Models\Appointment::observe(\App\Observers\AppointmentObserver::class);
    }
}
