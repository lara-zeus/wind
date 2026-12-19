<?php

use Illuminate\Support\Facades\Route;
use LaraZeus\Wind\Livewire\ContactsForm;

Route::domain(config('zeus-wind.domain'))
    ->middleware(config('zeus-wind.middleware', ['web']))
    ->prefix(config('zeus-wind.prefix', 'wind'))
    ->group(function () {
        Route::get('{departmentSlug?}', ContactsForm::class)
            ->name('contact');
    });
