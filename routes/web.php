<?php

use Illuminate\Support\Facades\Route;
use LaraZeus\Wind\Livewire\ContactsForm;
use LaraZeus\Wind\WindPlugin;

$prefix = config('zeus-wind.prefix', 'wind');
$middleware = config('zeus-wind.middleware', ['web']);

if (! defined('__PHPSTAN_RUNNING__') && app()->bound('filament') && app('filament')->hasPlugin('zeus-wind')) {
    $plugin = WindPlugin::get();
    $prefix = $plugin->getWindPrefix();
    $middleware = $plugin->getMiddleware();
}

Route::domain(config('zeus-wind.domain'))
    ->middleware($middleware)
    ->prefix($prefix)
    ->group(function () {
        Route::get('{departmentSlug?}', ContactsForm::class)
            ->name('contact');
    });
