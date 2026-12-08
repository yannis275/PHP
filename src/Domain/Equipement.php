<?php

declare(strict_types=1);

namespace Chapeaudent\Domain;

class Equipement
{
    public function __construct(
        protected string $numeroSerie,
        protected string $dateAchat,
    ) {}
    public function afficherInfos(): void
    {
        echo "Numéro de série : {$this->numeroSerie}<br>";
        echo " Date d'achat : {$this->dateAchat}<br>";
    }
}
