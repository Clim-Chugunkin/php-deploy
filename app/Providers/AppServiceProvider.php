<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        //
        // 1. Тяжёлый запрос к БД — только для основного макета app
    View::composer('app', function ($view) {
        $view->with('types', \App\Models\Type::all());
    });

    // 2. Лёгкие данные из конфига — для макета app и всей папки info
    View::composer( 'info.*', function ($view) {
        $view->with('shop', config('shop'));
    });
    }
}
