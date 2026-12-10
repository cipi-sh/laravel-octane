<?php

return [

    /*
    |--------------------------------------------------------------------------
    | The edition of the Cipi Blog
    |--------------------------------------------------------------------------
    |
    | The same blog exists on eight stacks. These lines say which one this is:
    | the footer of every page and the Runtime card of the admin show them.
    |
    */

    'stack' => [
        'name' => 'Laravel Octane',
        'tagline' => 'This edition is Laravel Octane on FrankenPHP: the application boots once and stays in memory, with PHP-FPM ready behind it while Octane restarts at every deploy.',
        'repository' => 'https://github.com/cipi-sh/laravel-octane',
        'benchmark' => false,
    ],

];
