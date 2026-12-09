<?php
/*
 * === Exercice 1 : Condition simple (`if`) ===
 */
$age = 24;
if ($age >= 18) {
    echo "Vous êtes majeur";
}

// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 2 : Condition avec `else` ===
 */
$heure = 17;
if ($heure < 12) {
    echo "Bonjour !";
} else {
    echo "Bon après-midi !";
}
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 3 : Condition avec `elseif` ===
 */
$note = 11;
if ($note >= 16) {
    echo "Excellent !";
} elseif ($note >= 14) {
    echo "Très bien !";
} elseif ($note >= 12) {
    echo "Bien!";
} elseif ($note >= 10) {
    echo "Passable.";
} else {
    echo "Insuffisant";
}
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 4 : Mélange de conditions et d'opérateurs logiques ===
 */
$estConnecte = true;
$estAdmin = false;
if ($estConnecte && $estAdmin) {
    echo "Bienvenue, administrateur !";
} elseif ($estConnecte && !$estAdmin) {
    echo "Bienvenue, utilisateur !";
} else {
    echo "Veuillez vous connecter";
}
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 5 : Conditions complexes ===
 */
$meteo = "neige";
$temperature = 2;
if ($meteo == "pluie" && $temperature > 5) {
    echo "Prenez un parapluie !";
} elseif ($meteo == "neige" || $temperature < 0) {
    echo "Mettez un manteau";
} else {
    echo "Profitez du soleil !";
}
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 6 (Bonus) : Conditions imbriquées ===
 */
$age = 19;
$possedePermis = false;
if ($age >= 18 && $possedePermis) {
    echo "Vous pouvez conduire.";
} elseif ($age >= 18 && !$possedePermis) {
    echo "Vous ne pouvez pas conduire";
} else {
    echo "Vous êtes trop jeune pour conduire";
}
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
