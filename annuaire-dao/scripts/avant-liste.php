<?php
declare(strict_types=1);

$pdo = new PDO(
'mysql:host=mariadb-dev;dbname=main-database;charset=utf8mb4',
'contacts_user',
'SecurePass2024!',
[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
$statement = $pdo->prepare('SELECT id, nom, email FROM contacts ');
$statement->execute();
$rows = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $row) {
echo $row['nom'] . ' - ' . $row['email'] . "\n";
}

// Affiche tout les contacts