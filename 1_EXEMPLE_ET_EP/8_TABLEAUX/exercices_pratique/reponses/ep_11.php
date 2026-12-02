<?php
/* === Exercice 1 : Tableaux Associatifs Simple === */
// Exercice 1.1 
$etudiant = [

    'nom' => 'Alice',
    'age' => 20,
    'notes' => [12, 15, 18],

];
echo $etudiant["nom"] . " a " . count($etudiant["notes"]) . " notes";
// ^ ^ Code ^ ^
echo "<hr>";
// Ewercice 1.2
$etudiant["age"] = 21;
$etudiant["ville"] = "Paris";
echo "<pre>";
print_r($etudiant);
echo "<pre>";
// ^ ^ Code ^ ^
echo "<hr>";

/* === Exercice 2 : Manipulation de Tableaux === */

// Exercice 2.1 
echo "Nom : "  . $etudiant["nom"] . " | ";
echo " Age : " . $etudiant["age"] . " | ";
echo " Ville : " . $etudiant["ville"] . " | ";
echo " Notes : ";
for ($i = 0; $i < count($etudiant["notes"]); $i++) {
    echo $etudiant["notes"][$i] . " ";
}
// ^ ^ Code ^ ^
echo "<hr>";

// Exercice 2.2 
if (isset($etudiant["notes"])) {
    echo "Le tableau contient des notes";
} else {
    echo "Pas de notes";
}
// ^ ^ Code ^ ^

/* === Exercice 3 : Tableaux Multidimensionnels === */
// Exercice 3.1
$classe = [
    "Alice" => [

        "notes" => [12, 15]
    ],
    "Bob" => [
        "notes" => [10, 14]
    ]
];
// ^ ^ Code ici ^ ^ 
echo "<hr>";

// Exercice 3.2
echo " Deuxieme note d'Alice : " . $classe["Alice"]["notes"][1] . "<br>";
if (isset($classe["Bob"]["age"])) {
    echo $classe["Bob"]["age"];
} else {
    echo " Age non renseigné";
}
// ^ ^ Code ici ^ ^ 
echo "<hr>";

/* === Exercice 4 : Opérations Avancées === */
// Exercice 4.1
$classe["Clara"] = [
    "notes" => [16]
];
foreach ($classe as $nom => $etudiant) {
    echo $nom . "<br>";
}
// ^ ^ Code ici ^ ^ 
echo "<hr>";

// Exercice 4.2
unset($classe["Alice"]["notes"]);
if (isset($classe["Alice"]["notes"])) {
    echo "Les notes exisent encore";
} else {
    echo "Les notes sont bien suprimées";
}
// ^ ^ Code ici ^ ^
echo "<hr>";
/* === Exercice 5 : Boucles Complexes === */
// Exercice 5.1
echo "Alice : ";
if (isset($classe["Alice"]["notes"])) {
    for ($i = 0; $i < count($classe["Alice"]["notes"]); $i++) {
        echo $classe["Alice"]["notes"][$i] . ",";
    }
}
echo " | Bob : ";
for ($i = 0; $i < count($classe["Bob"]["notes"]); $i++) {
    echo $classe["Bob"]["notes"][$i] . ",";
}
echo " | Clara : " . $classe["Clara"]["notes"][0];
// ^ ^ Code ici ^ ^ 
echo "<hr>";

// Exercice 5.2
foreach ($classe as $nom => $infos) {
    if (isset($infos["notes"])) {
        $somme = 0;
        for ($i = 0; $i < count($infos["notes"]); $i++) {
            $somme = $somme + $infos["notes"][$i];
        }
        $moyenne = $somme / count($infos["notes"]);
        echo $nom . " : " . $moyenne . "/20 | ";
    } else {
        echo $nom . " : Aucune note | ";
    }
}
// ^ ^ Code ici ^ ^ 
echo "<hr>";

/* === Exercice 6 : Applications Concrètes === */
// Exercice 6.1
$bibliotheque = [
    "Harry Potter" => [
        "auteur" => "JK Rowling",
        "disponible" => true
    ],
    "Le Seigneur des Anneaux" => [
        "auteur" => "JRR Tolkien",
        "disponible" => false
    ]

];
foreach ($bibliotheque as $titre => $livre) {
    if ($livre["disponible"] == true) {
        echo $titre . " : " . $livre["auteur"] . "<br>";
    }
}
// ^ ^ Code ici ^ ^ 
echo "<hr>";

// Exercice 6.2
$menu = [
    "Entrées" => [
        "Salade" => 5,
        "Soupe" => 4
    ],
    "Plats" => [
        "Poulet" => 12,
        "Poisson" => 15
    ]
];
foreach ($menu as $categorie => $plats) {
    echo $categorie . " : ";
    foreach ($plats as $nom => $prix) {
        echo $nom . " (" . $prix . "€) ";
    }
    echo "<br>";
}
// ^ ^ Code ici ^ ^ 
echo "<hr>";
