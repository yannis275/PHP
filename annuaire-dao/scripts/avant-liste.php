<?php
declare(strict_types=1);

$pdo = new PDO(
'mysql:host=mariadb-dev;dbname=annuaire;charset=utf8mb4',
'app',
'secret',
[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
$statement = $pdo->prepare('SELECT id, name, email FROM contacts ');
$statement->execute();
$rows = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $row) {
echo $row['name'] . ' - ' . $row['email'] . "\n";
}

// Affiche tout les contacts