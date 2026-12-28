---
title: Configuration
weight: 3
---

## Configuration

to configure the plugin Wind, you can pass the configuration to the plugin in `adminPanelProvider`

these all the available configuration, and their defaults values

```php
WindPlugin::make()
    ->windPrefix('contact-us')
    ->windMiddleware(['web'])
    ->defaultDepartmentId(1)
    ->defaultStatus('NEW')
    ->departmentResource()
    ->windModels([
        'Department' => \LaraZeus\Wind\Models\Department::class,
        'Letter' => \LaraZeus\Wind\Models\Letter::class,
    ])
    ->uploadDisk('public')
    ->uploadDirectory('logos')
    ->navigationGroupLabel('Wind')
    ->navigationSort([
        \LaraZeus\Wind\Filament\Resources\DepartmentResource::class => 1,
        \LaraZeus\Wind\Filament\Resources\LetterResource::class => 2,
    ]),
```

### Navigation Sort

You can customize the navigation sort order of Wind resources using `->navigationSort(...)`. It accepts an `int`, an array map keyed by resource class (values may be `int`, `Closure`, or `null`), or a `Closure`:

```php
// Set a single sort order for all resources
WindPlugin::make()
    ->navigationSort(10);

// Set sort order per resource
WindPlugin::make()
    ->navigationSort([
        \LaraZeus\Wind\Filament\Resources\DepartmentResource::class => 10,
        \LaraZeus\Wind\Filament\Resources\LetterResource::class => 20,
    ]);

// Resolve dynamically with a Closure
WindPlugin::make()
    ->navigationSort(fn (?string $resource) => match ($resource) {
        \LaraZeus\Wind\Filament\Resources\DepartmentResource::class => 5,
        default => 10,
    });
```
