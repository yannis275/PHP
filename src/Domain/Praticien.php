<?php

declare(strict_types=1);

namespace Chapeaudent\Domain;

class Praticien extends Employe
{
    public function __construct(
        string $nom,
        string $prenom,
        string $email,
        private string $specialite,
    ) {
        parent::__construct($nom, $prenom, $email);
    }
    public function getSpecialite(): string
    {
        return $this->specialite;
    }
    public function prescrire(string $medicament): void
    {
        echo "Dr {$this->nom} prescrit {$medicament}. \n";
    }
}
