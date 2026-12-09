<?php

/* === Thématique 2 : Manipulation de texte === */

function compterMots($phrase)
{
   $mots = explode(" ", $phrase);
    return count($mots);
}

function inverserChaine($texte)
{
    return strrev($texte); // strrev() inverse une chaîne de caractères
}
function premiereLettreMajuscule($texte)
{
    return ucfirst($texte); // ucfirst() met en majuscule la première lettre d'une chaîne de caractères
}