<?php

namespace App\Providers;

use Illuminate\Contracts\Debug\ExceptionHandler;
use App\Exceptions\Handler as AppExceptionHandler;
use Illuminate\Support\ServiceProvider;


class AppServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        $this->app->singleton(ExceptionHandler::class, AppExceptionHandler::class);
    }

    public function boot(): void {}
}
