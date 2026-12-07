<?php

declare(strict_types=1);
class Praticien
{
    public function __construct(
        public string $nom,
        public string $specialite,
    ) {}
}

$lambert = new Praticien("Lambert", "Orthodontie");
$petit   = new Praticien("Petit", "Parodontie");
