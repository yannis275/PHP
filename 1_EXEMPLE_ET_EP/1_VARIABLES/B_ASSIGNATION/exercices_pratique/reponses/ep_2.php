<?php
/*
 * === Exercice 1 ===
 */
$age = 24;
$age = 25;
$prenom = "Yannis";
$prenom = "JC";
// ^ ^ Écrivez au-dessus ^ ^
echo "<h1>Exercice 1</h1>";
echo "Âge : " . $age . "<br>";
echo "Prénom : " . $prenom . "<br>";
echo "<hr>";

/*
 * === Exercice 2 ===
 */
$prixChaussure = 150;
$prixChaussure = 90;
// ^ ^ Écrivez au-dessus ^ ^
echo "<h1>Exercice 2</h1>";
echo "Prix des chaussures : " . $prixChaussure . " €<br>";
echo "<hr>";

/*
 * === Exercice 3 ===
 */
$indice = "Le meurtre a eu lieu 3 rue des jonquilles à 19h36";
$indice = null;

// ^ ^ Écrivez au-dessus ^ ^
echo "<h1>Exercice 3</h1>";
echo "La police a trouvé l'indice suivant : " . ($indice ?? "Aucun indice trouvé") . "<br>";
echo "<hr>";

/*
 * === Exercice 4 ===
 */
$compteCourant = 374.99;
$compteCourant = 150.99;

// ^ ^ Écrivez au-dessus ^ ^
echo "<h1>Exercice 4</h1>";
echo "Vous avez " . $compteCourant . " € sur votre compte courant !<br>";
echo "<hr>";

/*
 * === Exercice 5 ===
 */
$saison = "hiver";
$saison = "printemps";
$anneeBissextile = true;

// ^ ^ Écrivez au-dessus ^ ^
echo "<h1>Exercice 5</h1>";
echo "Saison : " . $saison . "<br>";
echo "Année bissextile : " . ($anneeBissextile ? "Oui" : "Non") . "<br>";
echo "<hr>";

/*
 * === Exercice 6 (Bonus) ===
 */
$nombre1 = 15;
$nombre2 = 25;
$nombre1 = $nombre2;
// ^ ^ Écrivez au-dessus ^ ^
echo "<h1>Exercice 6</h1>";
echo "Nombre 1 : " . $nombre1 . "<br>";
echo "Nombre 2 : " . $nombre2 . "<br>";
echo "<hr>";

/*
 * === Exercice 7 (Bonus) ===
 */
$ville = "Pîtres";
$ville = "Miami";
// ^ ^ Écrivez au-dessus ^ ^
echo "<h1>Exercice 7</h1>";
echo "Ville : " . $ville . "<br>";
echo "<hr>";
