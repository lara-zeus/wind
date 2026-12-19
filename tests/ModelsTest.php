<?php

use Illuminate\Support\Facades\Storage;
use LaraZeus\Wind\Models\Department;
use LaraZeus\Wind\Models\Letter;

it('configures Department model relationships, scopes, route key, and image', function () {
    Storage::fake('public');

    $active = Department::factory()->create([
        'slug' => 'support',
        'is_active' => true,
        'ordering' => 1,
        'logo' => 'logos/support.png',
    ]);

    $inactive = Department::factory()->create([
        'slug' => 'hidden',
        'is_active' => false,
        'ordering' => 2,
        'logo' => 'https://example.com/logo.png',
    ]);

    $noLogo = Department::factory()->create([
        'slug' => 'no-logo',
        'is_active' => true,
        'ordering' => 3,
        'logo' => null,
    ]);

    $letter = Letter::factory()->create([
        'department_id' => $active->id,
    ]);

    expect($active->getRouteKeyName())->toBe('slug')
        ->and($active->letters)->toHaveCount(1)
        ->and($active->letters->first()->is($letter))->toBeTrue()
        ->and($active->image())->toBe(Storage::disk('public')->url('logos/support.png'))
        ->and($inactive->image())->toBe('https://example.com/logo.png')
        ->and($noLogo->image())->toBeNull()
        ->and(Department::departments()->pluck('slug')->all())->toBe(['support', 'no-logo']);
});

it('configures Letter model department relationship and reply title attribute', function () {
    $department = Department::factory()->create();

    $letter = Letter::factory()->create([
        'department_id' => $department->id,
        'title' => 'Hello',
        'reply_title' => null,
    ]);

    expect($letter->department->is($department))->toBeTrue()
        ->and($letter->reply_title)->toBe(__('zeus-wind::wind.re') . ': Hello');
});
