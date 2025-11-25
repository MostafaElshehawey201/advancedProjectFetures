<?php

namespace App\Providers;

use App\Interfaces\Admin\AdminCreateInterface;
use App\interfaces\Auth\AuthLoginInterface;
use App\Interfaces\Auth\AuthUpdateProfileInterface;
use App\Interfaces\Auth\AuthVerifyOtpInterface;
use App\Repositories\Admin\AdminCreateRepository;
use App\Repositories\Auth\AuthLoginRepository;
use App\Repositories\Auth\AuthOtp\AuthVerifyOtpRepository;
use App\Repositories\Auth\AuthUpdateProfileRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            AuthLoginInterface::class,
            AuthLoginRepository::class,
        );
        $this->app->bind(
            AuthVerifyOtpInterface::class,
            AuthVerifyOtpRepository::class,
        );
        $this->app->bind(
            AuthUpdateProfileInterface::class,
            AuthUpdateProfileRepository::class,
        );
        $this->app->bind(
            AdminCreateInterface::class, 
            AdminCreateRepository::class,
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
