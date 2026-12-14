<?php 

declare(strict_types=1);

$pdo = require __DIR__ . '/../config/database.php';

$nom = "x' OR '1'='1";
$statement = $pdo->prepare("SELECT id, nom FROM contacts WHERE nom = :nom");
$statement->execute(['nom' => $nom]);
$rows = $statement->fetchAll();
echo count($rows), " contact(s) trouvé(s)\n";

//La requête SQL est préparée séparément de la saisie de l'utilisateur, les valeurs sont ensuite transmises avec execute()
// et sont considérées comme de simples données, elles ne peuvent donc pas modifier la structure de la reauête SQL

// 1. findAll retourne un tableau vide
// 2. retour 0 de update = aucune modifications. null findById = aucun correspond a l'id recherché
// 3. pour eviter les injections SQL et protéger la base de données
// 4 . La methode LastInsertId() permet de récupérer l'identifiant du dernier contact créé dans la base de données