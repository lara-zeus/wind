<?php

use Illuminate\Support\Facades\Schema;

it('can run wind:install command without running migrations', function () {
    $this->artisan('wind:install')
        ->expectsConfirmation('Do you want to run the migration now?', 'no')
        ->assertSuccessful();
});

it('can run wind:install command with running migrations', function () {
    Schema::dropIfExists('letters');
    Schema::dropIfExists('departments');

    $this->artisan('wind:install')
        ->expectsConfirmation('Do you want to run the migration now?', 'yes')
        ->assertSuccessful();
});

it('can run wind:publish command', function () {
    $this->artisan('wind:publish')
        ->assertSuccessful();
});
