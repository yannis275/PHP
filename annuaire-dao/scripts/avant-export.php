<?php

declare(strict_types=1);
$pdo = new PDO(
    'mysql:host=mariadb-dev;dbname=main-database;charset=utf8mb4',
    'contacts_user',
    'SecurePass2024!',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
$statement = $pdo->query('SELECT id, nom, email FROM contacts ');
$contacts = $statement->fetchAll(PDO::FETCH_ASSOC);
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="contacts.csv"');
$output = fopen('php://output', 'w');
fputcsv($output, ['id', 'nom', 'email']);

foreach ($contacts as $row) {
    fputcsv($output, $row);
}
fclose($output);

// Question : combien de fois la chaîne de connexion apparaît-elle ? Que se passe-t-il si le mot de passe change ?

// Elle apparait 3 fois et si le mot de passe change on doit modifier le mot de passe dans les 3 fichiers 