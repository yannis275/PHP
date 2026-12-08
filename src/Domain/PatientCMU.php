<?php

declare(strict_types=1);

namespace Chapeaudent\Domain;

class PatientCMU extends PatientTarif
{

    public function calculerResteACharge(float $tarif): float
    {
        return 0.0;
    }
}
