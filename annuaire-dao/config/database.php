<?php
declare(strict_types=1);

return new PDO(
'mysql:host=mariadb-dev;dbname=annuaire;charset=utf8mb4',
'app',
'secret',
[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);