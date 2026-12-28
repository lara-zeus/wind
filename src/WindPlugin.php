<?php

namespace LaraZeus\Wind;

use Closure;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Concerns\EvaluatesClosures;
use LaraZeus\FilamentPluginTools\Concerns\CanDisableBadges;
use LaraZeus\FilamentPluginTools\Concerns\CanGloballySearch;
use LaraZeus\FilamentPluginTools\Concerns\CanHideResources;
use LaraZeus\FilamentPluginTools\Concerns\CanStickyActions;
use LaraZeus\FilamentPluginTools\Concerns\HasModels;
use LaraZeus\FilamentPluginTools\Concerns\HasNavigationGroupLabel;
use LaraZeus\FilamentPluginTools\Concerns\HasNavigationSort;
use LaraZeus\FilamentPluginTools\Concerns\HasResources;
use LaraZeus\FilamentPluginTools\Concerns\HasRouteNamePrefix;
use LaraZeus\FilamentPluginTools\Concerns\HasUploads;
use LaraZeus\Wind\Filament\Resources\DepartmentResource;
use LaraZeus\Wind\Filament\Resources\LetterResource;
use LaraZeus\Wind\Models\Department;
use LaraZeus\Wind\Models\Letter;
use UnitEnum;

final class WindPlugin implements Plugin
{
    use CanDisableBadges;
    use CanGloballySearch;
    use CanHideResources;
    use CanStickyActions;
    use Configuration;
    use EvaluatesClosures;
    use HasModels;
    use HasNavigationGroupLabel;
    use HasNavigationSort;
    use HasResources;
    use HasRouteNamePrefix;
    use HasUploads;

    protected Closure | string | UnitEnum | null $navigationGroupLabel = 'Wind';

    public function __construct()
    {
        $this->uploadDirectory = 'logos';
    }

    public array $defaultGloballySearchableAttributes = [
        DepartmentResource::class => ['name', 'slug', 'desc'],
        LetterResource::class => ['name', 'email', 'title', 'message'],
    ];

    public function getId(): string
    {
        return 'zeus-wind';
    }

    public function register(Panel $panel): void
    {
        $defaultResources = [
            'Department' => [DepartmentResource::class, $this->hasDepartmentResource()],
            'Letter' => [LetterResource::class, true],
        ];

        $resources = [];

        foreach ($defaultResources as $key => [$defaultResource, $enabled]) {
            if (! $enabled) {
                continue;
            }

            $resource = $this->resolveResource($key) ?? $defaultResource;

            if (! in_array($resource, $this->getHiddenResources() ?? [], true)) {
                $resources[] = $resource;
            }
        }

        if ($resources !== []) {
            $panel->resources($resources);
        }
    }

    public static function make(): static
    {
        return new self;
    }

    public static function get(): static
    {
        // @phpstan-ignore-next-line
        return filament('zeus-wind');
    }

    public static function getModel(string $model): string
    {
        $plugin = self::get();

        return array_merge(
            [
                'Department' => Department::class,
                'Letter' => Letter::class,
            ],
            config('zeus-wind.models', []),
            $plugin->getWindModels(),
            $plugin->getModels(),
        )[$model];
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
