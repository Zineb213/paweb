<?php

return [
    'db' => [
        'host' => getenv('BIBPWEB_DB_HOST') ?: '127.0.0.1',
        'port' => getenv('BIBPWEB_DB_PORT') ?: '3306',
        'name' => getenv('BIBPWEB_DB_NAME') ?: 'bibpweb',
        'user' => getenv('BIBPWEB_DB_USER') ?: 'root',
        'pass' => getenv('BIBPWEB_DB_PASS') ?: '',
        'charset' => 'utf8mb4',
    ],
];

