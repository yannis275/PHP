<?php

declare(strict_types=1);

namespace Chapeaudent\Domain;


class Radiographie extends Equipement
{
    public function __construct(
        string $numeroSerie,
        string $dateAchat,
        private string $marque,
        private string $dateDernierEtalonnage,
    ) {
        parent::__construct($numeroSerie, $dateAchat);
    }
    public function afficherInfos(): void
    {

        echo "Marque :  {$this->marque}<br>";
        echo "Date du dernier étalonnage : {$this->dateDernierEtalonnage}<br>";
    }
}
