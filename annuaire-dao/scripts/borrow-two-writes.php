<?php

declare(strict_types=1);

use Annuaire\Dao\ItemDao;
use Annuaire\Dao\LoanDao;

require __DIR__ . '/../vendor/autoload.php';

$pdo = require __DIR__ . '/../config/database.php';

$items = new ItemDao($pdo);
$loans = new LoanDao($pdo);