<?php
/*
 * === Exercice 1 : Opérateur `&&` (ET) ===
 */
$aFaim = true;
$aDeLArgent = false;
var_dump($aFaim && $aDeLArgent);

// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 2 : Opérateur `||` (OU) ===
 */
$estEnsoleille = false;
$estPluvieux = true;
var_dump($estEnsoleille || $estPluvieux);
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 3 : Opérateur `!` (NON) ===
 */
$estNuit = true;
var_dump(!$estNuit);
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 4 : Mélange d'opérateurs ===
 */
$aFaim = true;
$aDeLArgent = false;
$restaurantOuvert = true;
var_dump($aFaim && $aDeLArgent || $restaurantOuvert);
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 5 : Opérateurs logiques et de comparaison ===
 */
$age = 24;
$possedePermis = true;
var_dump($age >= 18 && $possedePermis);
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 6 (Bonus) : Complexité accrue ===
 */
$heure = 4;
$estJour = true;
$estFerie = false;
var_dump($estJour && $heure >= 8 && $heure <= 20 || $estFerie);
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
