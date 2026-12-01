<?php
/*
 * === Exercice 1 : Concaténation simple sans variables ===
 */
$bonjour =  "Bonjour";
$monde = " le monde,";
$messageFinale1 = $bonjour . $monde;
echo $messageFinale1;

// ^ ^ Écrivez au-dessus ^ ^

/*
 * === Exercice 2 : Concaténation avec des variables ===
 */
$prenom = "Yannis";
$nom = "Abdelaziz";
echo " je m'appelle " . $prenom . " " . $nom . ", enchanté !";

// ^ ^ Écrivez au-dessus ^ ^

/*
 * === Exercice 3 : Concaténation avec des nombres ===
 */
$age = 24;
echo " J'ai " . $age . " ans,";

// ^ ^ Écrivez au-dessus ^ ^

/*
 * === Exercice 4 : Assignation et concaténation ===
 */
$message = " j'ai acheté ";
$quantite = 4;
$produit = "stylos.";
echo $message . $quantite . " " . $produit;

// ^ ^ Écrivez au-dessus ^ ^

/*
 * === Exercice 5 : Concaténation avec des opérations ===
 */
$nombre1 = 10;
$nombre2 = 20;
$resultat = $nombre1 + $nombre2;
echo " La somme de " . $nombre1 . " et " . $nombre2 . " est " . $resultat;

// ^ ^ Écrivez au-dessus ^ ^

/*
 * === Exercice 6 : Concaténation complexe ===
 */
$ville = "Rouen";
$pays = "France";
echo " je vis à " . $ville . ", en " . $pays . ". ";

// ^ ^ Écrivez au-dessus ^ ^
