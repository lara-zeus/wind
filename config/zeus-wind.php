<?php

use LaraZeus\Wind\Models\Department;
use LaraZeus\Wind\Models\Letter;

return [
    /**
     * set the default domain.
     */
    'domain' => null,

    /**
     * disable all wind frontend routes.
     */
    'headless' => false,

    /**
     * set the default path for the contact form homepage.
     */
    'prefix' => 'wind',

    /**
     * the middleware you want to apply on the contact routes.
     */
    'middleware' => ['web'],

    /**
     * you can overwrite any model and use your own.
     * you can also configure the model per panel in your panel provider using:
     * ->models([ ... ])
     */
    'models' => [
        'Department' => Department::class,
        'Letter' => Letter::class,
    ],

    /**
     * you can set a default department to receive all messages, if the user didn't choose one.
     */
    'defaultDepartmentId' => 1,

    /**
     * set the default status that all messages will have when received.
     */
    'defaultStatus' => 'NEW',
];
