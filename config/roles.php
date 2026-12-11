<?php

return [
    // Role given to every newly registered account
    'default' => env('DEFAULT_ROLE', 'user'),

    // Roles created by `php artisan roles:sync`
    'all' => array_values(array_filter(array_map('trim', explode(',', env('MASTER_ROLES', 'user,master,engineer'))))),

    // Accounts promoted by `php artisan roles:sync` (comma separated emails)
    'engineer_email' => env('ENGINEER_EMAIL'),
    'master_emails' => array_values(array_filter(array_map('trim', explode(',', env('MASTER_EMAILS', ''))))),
];
