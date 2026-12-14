<?php

declare(strict_types=1);

use Annuaire\Dao\ContactDao;

require __DIR__ . '/../vendor/autoload.php';
/** @var PDO $pdo */
$pdo = require __DIR__ . '/../config/database.php';
$contacts = new ContactDao($pdo);
echo 'findById(1)   : ', json_encode($contacts->findById(1)), PHP_EOL;
echo 'findById(999) : ', json_encode($contacts->findById(999)), PHP_EOL;

// 1 = Acces aux donnees, logique metier et affichage
// 2 = on evite de repeter le SQL et le code est mieux organisé
// 3 = null pour un identifiant inconnu signifie qu'aucun contact ne correspond a l'identifiant recherché
// 4 = autoload permet de charger automatiquement les classes PHP sans devoir les inclures manuellement 

// Création d'un contact
$idAlice = $contacts->create('Alice', 'Dupont', 'alice@example.test');
echo 'create Alice : ', $idAlice, PHP_EOL; //  un identifiant

// Modification avec les mêmes valeurs
echo 'update Alice : ',
$contacts->update($idAlice, 'Alice', 'Dupont', 'alice@example.test'),
PHP_EOL;                              // 0

// Modification d'un contact inexistant
echo 'update 999 : ',
$contacts->update(999, 'X', 'Inconnu', 'x@example.test'),
PHP_EOL;                              // 0

// Suppression d'Alice
echo 'delete Alice : ', $contacts->delete($idAlice), PHP_EOL;
// 1
// Deuxième suppression d'Alice
echo 'delete Alice une deuxième fois : ',
$contacts->delete($idAlice),
PHP_EOL;                                // 0