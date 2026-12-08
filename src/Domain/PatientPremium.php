<?php

declare(strict_types=1);

namespace Chapeaudent\Domain;

use Override;

class PatientPremium extends PatientTarif
{
    #[Override]
    public function calculerResteACharge(float $tarif): float
    {
        return 0.0;
    }
}
