<?php

declare(strict_types=1);

namespace Chapeaudent\Facturation;


class SoinCarie extends Acte
{
    public function __construct(
        private float $tarif
    ) {
        if ($tarif < 26.97 || $tarif > 49.77) {
            throw new \InvalidArgumentException("Le tarif doit être compris entre 26.97 et 49.77");
        }
    }

    public function getTarifSecu(): float
    {
        return $this->tarif;
    }
}
