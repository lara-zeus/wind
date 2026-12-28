<?php

use Filament\Panel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use LaraZeus\Wind\Filament\Resources\DepartmentResource;
use LaraZeus\Wind\Filament\Resources\LetterResource;
use LaraZeus\Wind\Models\Department;
use LaraZeus\Wind\Models\Letter;
use LaraZeus\Wind\Tests\Fixtures\CustomDepartment;
use LaraZeus\Wind\Tests\Fixtures\CustomLetter;
use LaraZeus\Wind\WindPlugin;

it('has expected default config values', function () {
    expect(config('zeus-wind.domain'))->toBeNull()
        ->and(config('zeus-wind.headless'))->toBeFalse()
        ->and(config('zeus-wind.prefix'))->toBe('wind')
        ->and(config('zeus-wind.middleware'))->toBe(['web'])
        ->and(config('zeus-wind.models'))->toBe([
            'Department' => Department::class,
            'Letter' => Letter::class,
        ])
        ->and(config('zeus-wind.uploadDisk'))->toBeNull()
        ->and(config('zeus-wind.uploadDirectory'))->toBeNull()
        ->and(config('zeus-wind.defaultDepartmentId'))->toBe(1)
        ->and(config('zeus-wind.defaultStatus'))->toBe('NEW');
});

it('falls back to config values when plugin options are not explicitly set', function () {
    config()->set('zeus-wind.prefix', 'contact-us');
    config()->set('zeus-wind.middleware', ['web', 'auth']);
    config()->set('zeus-wind.defaultDepartmentId', 3);
    config()->set('zeus-wind.defaultStatus', 'PENDING');

    $plugin = WindPlugin::make();

    expect($plugin->getWindPrefix())->toBe('contact-us')
        ->and($plugin->getMiddleware())->toBe(['web', 'auth'])
        ->and($plugin->getUploadDisk())->toBe('public')
        ->and($plugin->getUploadDirectory())->toBe('logos')
        ->and($plugin->getDefaultDepartmentId())->toBe(3)
        ->and($plugin->getDefaultStatus())->toBe('PENDING');
});

it('preserves backwards-compatible plugin configuration methods', function () {
    $plugin = WindPlugin::make()
        ->windPrefix('support')
        ->windMiddleware(['web', 'verified'])
        ->defaultDepartmentId(7)
        ->defaultStatus('OPEN')
        ->uploadDisk('local')
        ->uploadDirectory('custom-logos')
        ->navigationGroupLabel('Support')
        ->windModels([
            'Department' => CustomDepartment::class,
        ]);

    expect($plugin->getWindPrefix())->toBe('support')
        ->and($plugin->getMiddleware())->toBe(['web', 'verified'])
        ->and($plugin->getDefaultDepartmentId())->toBe(7)
        ->and($plugin->getDefaultStatus())->toBe('OPEN')
        ->and($plugin->getUploadDisk())->toBe('local')
        ->and($plugin->getUploadDirectory())->toBe('custom-logos')
        ->and($plugin->getNavigationGroupLabel())->toBe('Support')
        ->and($plugin->getWindModels())->toBe([
            'Department' => CustomDepartment::class,
        ]);
});

it('supports standard models() and backwards-compatible windModels() in getModel()', function () {
    config()->set('zeus-wind.models', [
        'Department' => Department::class,
        'Letter' => Letter::class,
    ]);

    $plugin = WindPlugin::get();
    $plugin->windModels([
        'Department' => CustomDepartment::class,
    ]);

    expect(WindPlugin::getModel('Department'))->toBe(CustomDepartment::class)
        ->and(WindPlugin::getModel('Letter'))->toBe(Letter::class);

    $plugin->models([
        'Letter' => CustomLetter::class,
    ]);

    expect(WindPlugin::getModel('Department'))->toBe(CustomDepartment::class)
        ->and(WindPlugin::getModel('Letter'))->toBe(CustomLetter::class);

    // Reset plugin state
    $plugin->windModels([]);
    $plugin->models([]);
});

it('respects both departmentResource(false) and hideResources() during panel registration', function () {
    $panelDefault = Panel::make()->id('test-default');
    WindPlugin::make()->register($panelDefault);
    expect($panelDefault->getResources())->toBe([
        DepartmentResource::class,
        LetterResource::class,
    ]);

    $panelNoDept = Panel::make()->id('test-no-dept');
    WindPlugin::make()->departmentResource(false)->register($panelNoDept);
    expect($panelNoDept->getResources())->toBe([
        LetterResource::class,
    ]);

    $panelHidden = Panel::make()->id('test-hidden');
    WindPlugin::make()->hideResources([LetterResource::class])->register($panelHidden);
    expect($panelHidden->getResources())->toBe([
        DepartmentResource::class,
    ]);
});

it('supports standard filament-plugin-tools concerns on WindPlugin', function () {
    $plugin = WindPlugin::get();

    $plugin->hideNavigationBadges();
    expect(WindPlugin::getNavigationBadgesVisibility(LetterResource::class))->toBeFalse();

    $plugin->showNavigationBadges();
    expect(WindPlugin::getNavigationBadgesVisibility(LetterResource::class))->toBeTrue();

    $plugin->routePrefix('wind.');
    expect($plugin->getRouteNamePrefix())->toBe('wind.');

    $plugin->formActionsAreSticky(true);
    expect($plugin->isFormActionsAreSticky())->toBeTrue();

    expect($plugin->getGlobalAttributes(DepartmentResource::class))
        ->toBe(['name', 'slug', 'desc']);

    $plugin->disableGlobalSearch([DepartmentResource::class]);
    expect($plugin->getGlobalAttributes(DepartmentResource::class))->toBe([]);

    // Reset plugin state
    $plugin->routePrefix(null);
    $plugin->formActionsAreSticky(false);
    $plugin->disableGlobalSearch([]);
});

it('supports navigationSort() with defaults, int, resource map, and closure', function () {
    $plugin = WindPlugin::get();

    // Defaults preserved
    expect(DepartmentResource::getNavigationSort())->toBe(1)
        ->and(LetterResource::getNavigationSort())->toBe(2);

    // Single integer override
    $plugin->navigationSort(10);
    expect(DepartmentResource::getNavigationSort())->toBe(10)
        ->and(LetterResource::getNavigationSort())->toBe(10);

    // Per-resource map (including null and closure values)
    $plugin->navigationSort([
        DepartmentResource::class => 5,
        LetterResource::class => fn (): int => 15,
    ]);
    expect(DepartmentResource::getNavigationSort())->toBe(5)
        ->and(LetterResource::getNavigationSort())->toBe(15);

    // Top-level closure
    $plugin->navigationSort(fn (?string $resource): int => $resource === DepartmentResource::class ? 3 : 7);
    expect(DepartmentResource::getNavigationSort())->toBe(3)
        ->and(LetterResource::getNavigationSort())->toBe(7);

    // Partial map falls back to default for omitted resource
    $plugin->navigationSort([
        DepartmentResource::class => 9,
    ]);
    expect(DepartmentResource::getNavigationSort())->toBe(9)
        ->and(LetterResource::getNavigationSort())->toBe(2);

    // Reset plugin state
    $plugin->navigationSort(null);
    expect(DepartmentResource::getNavigationSort())->toBe(1)
        ->and(LetterResource::getNavigationSort())->toBe(2);
});

it('registers the contact route', function () {
    $route = Route::getRoutes()->getByName('contact');

    expect($route)->not->toBeNull()
        ->and($route->uri())->toBe('wind/{departmentSlug?}')
        ->and($route->gatherMiddleware())->toContain('web');
});

it('registers the wind:install command', function () {
    expect(array_keys(Artisan::all()))->toContain('wind:install');
});
