<?php

declare(strict_types=1);

namespace Chapeaudent\Domain;

class Ordinateur extends Equipement
{
    public function __construct(
        string $numeroSerie,
        string $dateAchat,
        private string $osVersion,
    ) {
        parent::__construct($numeroSerie, $dateAchat);
    }

    public function afficherInfos(): void
    {
        parent::afficherInfos();
        echo "Version du système : {$this->osVersion}<br>";
    }
}
