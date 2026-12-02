<?php

/* === Section 1 : Fonctions Mathematique de Base === */
// Exercice 1.1 
function addition($a, $b)
{
    $resultat = $a + $b;
    return $resultat;
}
echo addition(5, 3);

echo "<hr>";
// Exercice 1.2 

function moyenne($a, $b, $c)
{
    $resultat = ($a + $b + $c) / 3;
    return $resultat;
}
echo moyenne(10, 20, 30);

echo "<hr>";

// Exercice 1.3
function celciusVersFahrenheit($celcius)
{
    return ($celcius * 9 / 5) + 32;
}
echo celciusVersFahrenheit(25);

echo "<hr>";

/* === Section 2 : Verifications et Comparaisons === */
// Exercice 2.1 
function estPair($nombre)
{
    if ($nombre % 2 == 0) {
        return true;
    } else {
        return false;
    }
}
var_dump(estPair(4));
var_dump(estPair(7));

echo "<hr>";

// Exercice 22
function maxNombre($a, $b)
{
    if ($a > $b) {
        return $a;
    } else {
        return $b;
    }
}
echo maxNombre(8, 15);
echo "<hr>";

/* === Section 3 : Manipulation de Chaînes === */
// Exercice 3.1 
function longueurChaine($texte)
{
    return strlen($texte);
}
echo longueurChaine("Bonjour");
echo "<hr>";

//Exercice 3.2 
function trouverCaractere($texte, $caractere)
{
    $position = strpos($texte, $caractere);
    if ($position !== false) {
        return $position;
    } else {
        return -1;
    }
}
echo trouverCaractere("bonjour", "j");
echo "<hr>";

/* === Section 4 : Exercices Avancés === */
//Exercice 4.1 
function estPalindrone($mot)
{
    if ($mot == strrev($mot)) {
        return true;
    } else {
        return false;
    }
}
var_dump(estPalindrone("kayak"));
var_dump(estPalindrone("bonjour"));
echo "<hr>";

// Exerice 4.2 
function compterMots($phrase)
{
    $mots = explode(" ", $phrase);
    return count($mots);
}
echo compterMots("PHP est super");
echo "<hr>";


/* === Section 5 : Defis combinés === */
// Exercice 5.1 
function calculer($a, $b, $operation)
{
    if ($operation == "+") {
        return $a + $b;
    } elseif ($operation == "-") {
        return $a - $b;
    } elseif ($operation == "*") {
        return $a * $b;
    } elseif ($operation == "/") {
        return $a / $b;
    } else {
        return "Opération invalide";
    }
}
echo calculer(10, 5, "+") . "<br>";
echo calculer(10, 5, "-") . "<br>";
echo calculer(10, 5, "*") . "<br>";
echo calculer(10, 5, "/") . "<br>";
echo calculer(10, 5, "%");
echo "<hr>";

// Exercice 5.2 

function validerEmail($email)
{
    if (
        strpos($email, "@") !== false && strpos($email, ".", strpos($email, "@")) !== false && strlen($email) >= 5
    ) {
        return true;
    } else {
        return false;
    }
}
var_dump(validerEmail("test@gmail.com"));
var_dump(validerEmail("bonjour"));
