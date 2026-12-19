<?php

use Filament\Panel;
use Illuminate\Support\Facades\Event;
use LaraZeus\Wind\Events\NewLetterSent;
use LaraZeus\Wind\Events\ReplySent;
use LaraZeus\Wind\Filament\Resources\DepartmentResource;
use LaraZeus\Wind\Filament\Resources\DepartmentResource\Pages\CreateDepartment;
use LaraZeus\Wind\Filament\Resources\DepartmentResource\Pages\EditDepartment;
use LaraZeus\Wind\Filament\Resources\DepartmentResource\Pages\ListDepartments;
use LaraZeus\Wind\Filament\Resources\LetterResource;
use LaraZeus\Wind\Filament\Resources\LetterResource\Pages\CreateLetter;
use LaraZeus\Wind\Filament\Resources\LetterResource\Pages\EditLetter;
use LaraZeus\Wind\Filament\Resources\LetterResource\Pages\ListLetters;
use LaraZeus\Wind\Models\Department;
use LaraZeus\Wind\Models\Letter;
use LaraZeus\Wind\Tests\Fixtures\User;
use LaraZeus\Wind\WindPlugin;
use Livewire\Livewire;

beforeEach(function () {
    $user = User::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
    ]);

    $this->actingAs($user);
});

it('can boot WindPlugin', function () {
    $plugin = WindPlugin::make();
    $plugin->boot(Panel::make()->id('boot-test'));

    expect($plugin->getId())->toBe('zeus-wind');
});

it('renders and manages DepartmentResource pages and metadata', function () {
    $department = Department::factory()->create([
        'name' => 'Support',
        'slug' => 'support',
        'ordering' => 1,
        'is_active' => true,
    ]);

    expect(DepartmentResource::getNavigationBadge())->toBe('1')
        ->and(DepartmentResource::getNavigationGroup())->toBe('Wind')
        ->and(DepartmentResource::getLabel())->toBe(__('zeus-wind::wind.department_1'))
        ->and(DepartmentResource::getPluralLabel())->toBe(__('zeus-wind::wind.departments'))
        ->and(DepartmentResource::getNavigationLabel())->toBe(__('zeus-wind::wind.departments'));

    WindPlugin::get()->hideNavigationBadges(false, DepartmentResource::class);
    expect(DepartmentResource::getNavigationBadge())->toBeNull();
    WindPlugin::get()->showNavigationBadges(true, DepartmentResource::class);

    Livewire::test(ListDepartments::class)
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$department]);

    Livewire::test(CreateDepartment::class)
        ->assertSuccessful()
        ->fillForm([
            'name' => 'Sales Team',
            'ordering' => 2,
            'is_active' => true,
            'desc' => 'Sales inquiries',
        ])
        ->assertFormSet([
            'slug' => 'sales-team',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Department::where('slug', 'sales-team')->exists())->toBeTrue();

    Livewire::test(EditDepartment::class, ['record' => $department->getRouteKey()])
        ->assertSuccessful()
        ->assertActionExists('Open')
        ->fillForm([
            'name' => 'Customer Support',
            'slug' => 'support',
        ])
        ->assertFormSet([
            'slug' => 'support',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($department->fresh()->name)->toBe('Customer Support');
});

it('renders and manages LetterResource pages and metadata', function () {
    Event::fake([NewLetterSent::class, ReplySent::class]);

    $department = Department::factory()->create();
    $letter = Letter::factory()->create([
        'department_id' => $department->id,
        'status' => 'NEW',
        'reply_message' => null,
    ]);
    $readLetter = Letter::factory()->create([
        'department_id' => $department->id,
        'status' => 'READ',
        'reply_message' => null,
    ]);
    $repliedLetter = Letter::factory()->create([
        'department_id' => $department->id,
        'status' => 'REPLIED',
        'reply_message' => 'Done',
    ]);

    expect(LetterResource::getNavigationBadge())->toBe('1')
        ->and(LetterResource::getNavigationGroup())->toBe('Wind')
        ->and(LetterResource::getLabel())->toBe(__('zeus-wind::wind.letter'))
        ->and(LetterResource::getPluralLabel())->toBe(__('zeus-wind::wind.letters'))
        ->and(LetterResource::getNavigationLabel())->toBe(__('zeus-wind::wind.letters'));

    WindPlugin::get()->hideNavigationBadges(false, LetterResource::class);
    expect(LetterResource::getNavigationBadge())->toBeNull();
    WindPlugin::get()->showNavigationBadges(true, LetterResource::class);

    Livewire::test(ListLetters::class)
        ->assertSuccessful()
        ->assertCanSeeTableRecords([$letter, $readLetter, $repliedLetter]);

    Livewire::test(CreateLetter::class)
        ->assertSuccessful()
        ->fillForm([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'department_id' => $department->id,
            'title' => 'Outbound',
            'message' => 'Hello from admin',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    Event::assertDispatched(NewLetterSent::class);
    expect(Letter::where('email', 'john@example.com')->first()->status)->toBe('SENT');

    Livewire::test(EditLetter::class, ['record' => $letter->getRouteKey()])
        ->assertSuccessful()
        ->fillForm([
            'reply_message' => 'We got your message.',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($letter->fresh()->status)->toBe('REPLIED');
    Event::assertDispatched(ReplySent::class);
});
