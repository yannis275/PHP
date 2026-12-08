<?php

declare(strict_types=1);

namespace Chapeaudent\Domain;


class Fauteuil extends Equipement
{

    public function __construct(
        string $numeroSerie,
        string $dateAchat,
        private int $nombrePositions,
    ) {
        parent::__construct($numeroSerie, $dateAchat);
    }

    public function afficherInfos(): void
    {
        parent::afficherInfos();
        echo "Nombre de positions : {$this->nombrePositions}<br>";
    }
}
