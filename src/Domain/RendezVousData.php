<?php

declare(strict_types=1);

namespace Chapeaudent\Domain;

class RendezVousData
{

    public function __construct(
        public \DateTimeImmutable $debut,
        public int $dureeMinutes,
        public Patient $patient,
        public Praticien $praticien,
    ) {}
    public function getEmail(): string
    {
        return $this->patient->getEmail();
    }
}
