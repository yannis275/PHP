<?php

declare(strict_types=1);

namespace Chapeaudent\Facturation;

function totalFacture(array $actes): float
{
    $total = 0.0;

    foreach ($actes as $acte) {
        $total += $acte->getTarifSecu();
    }
    return $total;
}
