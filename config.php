<?php
return [
    'db' => [
        'host' => '127.0.0.1',
        'name' => 'impacto_db',
        'user' => 'root',
        'pass' => ''
    ],
    'app' => [
        'base_url' => 'http://localhost/impacto-fe',
        'site_name' => 'Rádio Impacto da Fé',
        'stream_url' => 'https://example.com/stream.mp3'
    ],
    'security' => [
        'session_name' => 'impactofe_sess',
        'csrf_key' => 'impactofe_csrf'
    ]
];
