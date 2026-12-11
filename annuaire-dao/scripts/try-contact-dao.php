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
// 2 = on evite de repeter le SQL et le code est mieux organiser
// 3 = null pour un identifiant inconnu signifie qu'aucun contact ne correspond a l'identifiant rechercher
// 4 = autoload permet de charger automatiquement les classes PHP sans devoir les inclures manuellement 