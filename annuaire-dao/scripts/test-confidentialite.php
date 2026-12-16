<?php 

declare(strict_types=1); 

use Annuaire\Dao\LoanDao;

require __DIR__ . '/../vendor/autoload.php';

$pdo = require __DIR__ . '/../config/database.php';

$loans = new LoanDao($pdo);

echo "Emprunts de l'utilisateur 1 :\n";
var_dump($loans->findAllForUser(1));

echo "Emprunts de l'utilisateur 2 :\n";
var_dump($loans->findAllForUser(2));

echo "Emprunt 1 demandé par l'utilisateur 1 :\n";
var_dump($loans->findByIdForUser(1, 1));

echo "Emprunt 1 demandé par l'utilisateur 2 :\n";
var_dump($loans->findByIdForUser(1, 2));