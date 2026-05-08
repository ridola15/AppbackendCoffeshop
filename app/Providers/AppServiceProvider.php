<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        //
    }

    public function boot(): void
{
View::share('routes', [

    [
        'label' => 'Dashboard',
        'route_name' => 'dashboard',
        'route_active' => 'dashboard',
        'icon' => 'fas fa-home',
        'is_dropdown' => false
    ],

    [
        'label' => 'Master Data',
        'icon' => 'fas fa-database',
        'route_active' => 'master-data.*',
        'is_dropdown' => true,

        'dropdown' => [

            [
                'label' => 'Kategori',
                'route_name' => 'master-data.kategori.index',
                'route_active' => 'master-data.kategori.*',
                'icon' => 'fas fa-tags'
            ]

        ]

    ]

]);
}
}