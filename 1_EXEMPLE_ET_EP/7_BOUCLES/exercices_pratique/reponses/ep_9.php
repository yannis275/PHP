<?php
/*
 * === Exercice 1 : Boucle `for` simple ===
 */
for ($nombre = 1; $nombre <= 10; $nombre++) {
    echo $nombre . "<br>";
}
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 2 : Boucle `while` simple ===
 */
$compteur = 0;
while ($compteur <= 5) {
    echo $compteur . "<br>";
    $compteur++;
}
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 3 : Boucle `for` avec incrémentation personnalisée ===
 */
for ($n = 0; $n <= 20; $n += 2) {
    echo $n . "<br>";
}
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 4 : Boucle `while` avec décrémentation ===
 */
$compteur = 10;
while ($compteur >= 1) {
    echo $compteur . "<br>";
    $compteur--;
}
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 5 : Boucle `for` avec conditions ===
 */
for ($n = 1; $n <= 20; $n++) {
    if ($n % 2 == 0) {
        echo $n . "<br>";
    }
}
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 6 : Boucle `while` avec concaténation ===
 */
$message = "Compteur : ";
$compteur = 1;
while ($compteur <= 5) {
    $message = $message . $compteur . " ";
    $compteur++;
}
echo $message;
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 7 : Boucle `for` avec conditions multiples ===
 */
for ($n = 1; $n <= 30; $n++) {
    if ($n % 3 == 0) {
        echo "Fizz<br>";
    } elseif ($n % 5 == 0) {
        echo "Buzz<br>";
    } elseif ($n % 3 == 0 && $n % 5 == 0) {
        echo "FizzBuzz<br>";
    } else {
        echo $n . "<br>";
    }
}
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 8 : Boucle `while` avec conditions et concaténation ===
 */
$resultat = "nombre impairs : ";
$compteur = 1;
while ($compteur <= 10) {
    if ($compteur % 2 != 0) {
        $resultat = $resultat . $compteur . " ";
    }
    $compteur++;
}
echo $resultat;
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 9 : Boucle `for` avec opérateurs logiques ===
 */
for ($n = 1; $n <= 15; $n++) {
    if ($n > 5 && $n < 10) {
        echo $n . "<br>";
    }
}
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 10 : Boucle `while` avec conditions imbriquées ===
 */
$nombre = 1;
while ($nombre <= 20) {
    if ($nombre % 2 == 0) {
        echo  "Pair : " . $nombre . "<br>";
    } else {
        echo "Impair : " . $nombre . "<br>";
    }
    $nombre++;
}
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 11 (Bonus) : Boucle `for` avec plusieurs conditions ===
 */
for ($n = 1; $n <= 50; $n++) {
    if ($n % 2 == 0) {
        echo "Foo<br>";
    } elseif ($n % 7 == 0) {
        echo "Bar<br>";
    } elseif ($n % 2 == 0 && $n % 7 == 0) {
        echo "Foobar<br>";
    } else {
        echo $n . "<br>";
    }
}
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
/*
 * === Exercice 12 (Bonus) : Boucle `while` avec plusieurs notions ===
 */
$texte = "Résultat : ";
$nombre = 1;
while ($nombre <= 25) {
    if ($nombre <= 10) {
        $texte = $texte . "A ";
    } elseif ($nombre <= 20) {
        $texte = $texte . "B ";
    } else {
        $texte = $texte . "C ";
    }
    $nombre++;
}
echo $texte;
// ^ ^ Écrivez au-dessus ^ ^
echo "<hr>";
