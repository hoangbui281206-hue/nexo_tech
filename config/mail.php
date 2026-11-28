<?php

return [
    'host' => $_ENV['MAIL_HOST'] ?? 'smtp.gmail.com',

    'port' => (int) ($_ENV['MAIL_PORT'] ?? 587),

    'username' => $_ENV['MAIL_USERNAME'] ?? '',

    'password' => $_ENV['MAIL_PASSWORD'] ?? '',

    'from_email' => trim($_ENV['MAIL_FROM_EMAIL'] ?? ''),

    'from_name' => $_ENV['MAIL_FROM_NAME'] ?? 'NEXO TECH STORE',
];