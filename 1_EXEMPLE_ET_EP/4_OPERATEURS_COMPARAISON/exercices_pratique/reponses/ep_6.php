<?php
/*
 * === Exercice 1 : Comparaisons simples ===
 */
var_dump(10 == 10);
echo "<br>";
var_dump(10 === 10);
echo "<br>";
var_dump("hello" != "HELLO");
echo "<br>";
var_dump("hello" !== "HELLO");
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 2 : Assignation et comparaison ===
 */
$nombre1 = 10;
$nombre2 = 20;
var_dump($nombre1 < $nombre2);

// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 3 : Comparaison de chaînes de caractères ===
 */
$texte1 = "Bonjour";
$texte2 = "bonjour";
var_dump($texte1 == $texte2);
echo "<br>";
var_dump($texte1 === $texte2);
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 4 : Comparaison avec des booléens ===
 */
$estVrai = true;
$nombre = 1;
var_dump($estVrai == $nombre);
echo "<br>";
var_dump($estVrai === $nombre);
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 5 : Comparaison de nombres décimaux ===
 */
$prix1 = 15.99;
$prix2 = 20.50;
var_dump($prix1 <= $prix2);

// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 6 : Comparaison avec `null` ===
 */
$valeur = null;
$nombre = 0;
var_dump($valeur == $nombre);
echo "<br>";
var_dump($valeur === $nombre);
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 7 (Bonus) : Comparaison complexe ===
 */
$a = 10;
$b = "10";
var_dump($a == $b);
echo "<br>";
var_dump($a === $b);
echo "<br>";
var_dump($a != $b);
echo "<br>";
var_dump($a !== $b);

// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
