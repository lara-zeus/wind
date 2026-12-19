<?php

use Illuminate\Broadcasting\PrivateChannel;
use LaraZeus\Wind\Events\LetterSent;
use LaraZeus\Wind\Events\NewLetterSent;
use LaraZeus\Wind\Events\ReplySent;
use LaraZeus\Wind\Models\Department;
use LaraZeus\Wind\Models\Letter;

it('constructs and broadcasts LetterSent, NewLetterSent, and ReplySent events', function () {
    $department = Department::factory()->create();
    $letter = Letter::factory()->create([
        'department_id' => $department->id,
    ]);

    foreach ([LetterSent::class, NewLetterSent::class, ReplySent::class] as $eventClass) {
        $event = new $eventClass($letter);

        expect($event->letter->is($letter))->toBeTrue()
            ->and($event->broadcastOn())->toBeInstanceOf(PrivateChannel::class)
            ->and($event->broadcastOn()->name)->toBe('private-zeus-wind');
    }
});
