<?php

declare(strict_types=1);

return new PDO(
    sprintf(
        'mysql:host=%s;dbname=%s;charset=utf8mb4',
        getenv('DB_HOST') ?: 'mariadb-dev',
        getenv('DB_NAME') ?: 'main-database'
    ),
    getenv('DB_USER') ?: 'contacts_user',
    getenv('DB_PASSWORD') ?: 'SecurePass2024!',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);
