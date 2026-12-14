<?php

declare(strict_types=1);

return new PDO(
    'mysql:host=mariadb-dev;dbname=main-database;charset=utf8mb4',
    'contacts_user',
    'SecurePass2024!',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
