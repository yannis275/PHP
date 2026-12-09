<?php

declare(strict_types=1);

namespace Chapeaudent\Domain;

class Ordonnance
{
    public function __construct(
        private Praticien $praticien,
        private string $medicament,
        private \DateTimeImmutable $date = new \DateTimeImmutable(),
    ) {
    }

    public function getPraticien(): Praticien
    {
        return $this->praticien;
    }

    public function getMedicament(): string
    {
        return $this->medicament;
    }

    public function getDate(): \DateTimeImmutable
    {
        return $this->date;
    }
}