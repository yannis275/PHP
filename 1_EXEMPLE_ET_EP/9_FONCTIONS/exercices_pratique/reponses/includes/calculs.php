<?php 

/* === Thématique 3 : Calculs utiles === */

function calculerPourcerntage($pourcentage, $nombre)
{
    return ($nombre * $pourcentage) / 100;
}

function eurosEnDollars($euros, $tauxChange)
{
    return $euros * $tauxChange;
}

function arrondirNombre($nombre, $decimales)
{
    return round($nombre, $decimales);
}