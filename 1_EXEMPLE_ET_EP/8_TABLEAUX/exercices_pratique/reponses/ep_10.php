<?php
/* === Section 1 : Création === */
// Exercice 1.1
$legumes =  ["carotte", "haricot", "poireau"];
// ^ ^ Votre code ici ^ ^

// Exercice 1.2
echo "Position 0 : " . $legumes[0] . "<br>";
echo "Position 2 : " . $legumes[2];
echo "<hr>";
// ^ ^ Votre code ici ^ ^

/* === Section 2 : Modification === */
// Exercice 2.1
$legumes[1] = "courgette";
print_r($legumes);
echo "<br>";

// ^ ^ Votre code ici ^ ^
echo "<hr>";
// Exercice 2.2
array_push($legumes, "tomates");
array_unshift($legumes, "pomme de terre");
print_r($legumes);
// ^ ^ Votre code ici ^ ^
echo "<hr>";

/* === Section 3 : Suppression === */
// Exercice 3.1 
unset($legumes[1]);
print_r($legumes);
// ^ ^ Votre code ici ^ ^
echo "<hr>";

// Exercice 3.2
unset($legumes);
var_dump(empty($legumes));
// ^ ^ Votre code ici ^ ^
echo "<hr>";

/* === Section 4 : Parcours (Boucles) === */
// Exercice 4.1 
$legumes = ["pomme de terre", "carotte", "courgette", "poireau", "tomate"];
for ($l = 0; $l < count($legumes); $l++) {
    echo $legumes[$l] . "<br>";
}
// ^ ^ Votre code ici ^ ^
echo "<hr>";

// Exercice 4.2 
foreach ($legumes as $legume) {
    echo "J'aime les " . $legume . "<br>";
}
// ^ ^ Votre code ici ^ ^
echo "<hr>";

/* === Section 5 : Pratique guidée === */
// Exercice 5.1 
$notes = [12, 15, 8, 17, 14];
for ($i = 0; $i < 5; $i++) {
    echo "Note " . ($i + 1) . " : " . $notes[$i] . "/20<br>";
}

// ^ ^ Votre code ici ^ ^
echo "<hr>";

// Exercice 5.2 
$somme = 0;
for ($i = 0; $i < 5; $i++) {
    $somme = $somme + $notes[$i];
}
$moyenne = $somme / 5;
echo "Somme : " . $somme . "<br>";
echo " Moyenne : " . $moyenne . "<br>";

// ^ ^ Votre code ici ^ ^
echo "<hr>";

// Exercice 5.3 
for ($i = 0; $i < 5; $i++) {
    if ($notes[$i] >= 10) {
        echo "Note " . ($i + 1) . " : " . $notes[$i] . "/20<br>";
    }
}
// ^ ^ Votre code ici ^  ^ 
echo "<hr>";

/* Section 6 : jeux */
// Exercice 6.1 
$proposition = "salade";
if (in_array($proposition, $legumes)) {
    echo "Oui !";
} else {
    echo "Non...";
}
// ^ ^ Votre code ici ^ ^
echo "<hr>";

// Exercice 6.2 
shuffle($legumes);
print_r($legumes);
// ^^ Votre code ici ^ ^ 
echo "<hr>";
