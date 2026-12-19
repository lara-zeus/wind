<?php

use Illuminate\Support\Facades\Event;
use LaraZeus\Wind\Events\LetterSent;
use LaraZeus\Wind\Livewire\ContactsForm;
use LaraZeus\Wind\Models\Department;
use LaraZeus\Wind\Models\Letter;
use LaraZeus\Wind\WindPlugin;
use Livewire\Livewire;

it('renders the contact form page via HTTP with and without department slug', function () {
    $department = Department::factory()->create([
        'slug' => 'support',
        'is_active' => true,
    ]);

    $this->get(route('contact'))
        ->assertSuccessful()
        ->assertSeeLivewire(ContactsForm::class);

    $this->get(route('contact', ['departmentSlug' => $department->slug]))
        ->assertSuccessful()
        ->assertSeeLivewire(ContactsForm::class);
});

it('mounts ContactsForm with default department and when departmentResource is disabled', function () {
    $department = Department::factory()->create([
        'id' => 1,
        'slug' => 'general',
        'is_active' => true,
    ]);

    Livewire::test(ContactsForm::class)
        ->assertSet('department.id', $department->id)
        ->assertSet('status', 'NEW');

    WindPlugin::get()->departmentResource(false);

    Livewire::test(ContactsForm::class)
        ->assertSet('department', null);

    WindPlugin::get()->departmentResource(true);
});

it('submits ContactsForm, creates a Letter, and dispatches LetterSent', function () {
    Event::fake([LetterSent::class]);

    $department = Department::factory()->create([
        'id' => 1,
        'is_active' => true,
    ]);

    Livewire::test(ContactsForm::class, ['departmentSlug' => $department->slug])
        ->fillForm([
            'department_id' => $department->id,
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'title' => 'Need help',
            'message' => 'Please assist me with my order.',
        ])
        ->call('store')
        ->assertSet('sent', true);

    expect(Letter::count())->toBe(1)
        ->and(Letter::first()->email)->toBe('jane@example.com');

    Event::assertDispatched(LetterSent::class);
});
