<?php

declare(strict_types=1);

use Annuaire\Dao\ContactDao;

require __DIR__ . '/../vendor/autoload.php';

$pdo = require __DIR__ . '/../config/database.php';

$contacts = new ContactDao($pdo);

try {
    $rows = $contacts->findAll();
} catch (Throwable $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo 'Une erreur est survenue. Référence : ' . bin2hex(random_bytes(4));
    exit;
}


?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annuaire des contacts</title>
</head>

<body>

    <h1>Annuaire des contacts</h1>
    <table>
        <caption>Liste des contacts</caption>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['nom'] ?></td>
                    <td><?= $row['prenom'] ?></td>
                    <td><?= $row['email'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>

</html>