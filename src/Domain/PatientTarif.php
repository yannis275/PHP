<?php

declare(strict_types=1);

namespace Chapeaudent\Domain;

class PatientTarif
{
    public function __construct(
        protected string $nom,
        protected string $prenom,
    ) {}
    public function calculerResteACharge(float $tarif): float
    {
        return $tarif;
    }
}
