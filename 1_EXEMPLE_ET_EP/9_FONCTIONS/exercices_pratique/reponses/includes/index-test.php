<?php

/* === Thématique 1 : Comparaisons numériques === */

require_once 'maths.php';
require_once 'textes.php';
require_once 'calculs.php';
require_once 'verifications.php';


echo " Le plus grand nombre est : " . maxNombre(10, 20) . "\n"; // Affiche 20
echo "<br>";
echo estPair(10) ? "Le nombre est pair" : "Le nombre n'est pas pair";
echo "<br>";
echo moyenne(10, 20, 30) . "\n"; // Affiche 20

echo "<hr>";

/* === Thématique 2 : Manipulation de texte === */

$phrase = "Bonjour le monde";
echo " nombre de mots : " . compterMots($phrase);
echo "<br>";
echo " phrase inversée : " . inverserChaine($phrase);
echo "<br>";
echo " première lettre en majuscule : " . premiereLettreMajuscule($phrase);

echo "<hr>";

/* === Thématique 3 : Calculs utiles === */

echo " 50% de 200 est : " . calculerPourcerntage(50, 200) ; // Affiche 100
echo "<br>";
echo "10 euros en dollars  : " . eurosEnDollars(10, 1.2); // Affiche 12
echo "<br>";
echo "3.14159 arrondis à 2 décimales : " . arrondirNombre(3.14159, 2); // Affiche 3.14

echo "<hr>";

/* === Thématique 4 : Vérifications === */
if (validerEmail("test@example.com")) {
    echo "L'email est valide.";
} else {
    echo "L'email n'est pas valide.";
}
echo "<br>";

if (motDePasseSecurise("motdepasse123")) {
    echo "Le mot de passe est sécurisé.";
} else {
    echo "Le mot de passe n'est pas sécurisé.";
}

echo "<br>";

IF (dateFuture("2026-12-15")) {
    echo "La date est dans le futur.";
} else {
    echo "La date n'est pas dans le futur.";
}