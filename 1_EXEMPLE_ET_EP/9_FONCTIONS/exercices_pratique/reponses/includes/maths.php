<?php
/* === Thématique 1 : Comparaisons numériques === */

function maxNombre($a, $b)
{
    if ($a > $b) {
        return $a;
    } else {
        return $b;
    }
}

function estPair($nombre)
{
    if ($nombre % 2 == 0) {
        return true;
    } else {
        return false;
    }
}

function moyenne($a, $b, $c)
{
    return ($a + $b + $c) / 3;
}
