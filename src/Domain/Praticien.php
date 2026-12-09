<?php

declare(strict_types=1);

namespace Chapeaudent\Domain;

use Chapeaudent\Contract\Authentificatable;
use Chapeaudent\Contract\Prescripteur;
use Chapeaudent\Contract\SoftDeletable;

class Praticien extends Employe implements Authentificatable, Prescripteur
{
    use SoftDeletable;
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
    public function getCredentials(): array
    {
        return [
            'email' => $this->email,
        ];
    }

    public function prescrire(string $medicament): Ordonnance
    {
        return new Ordonnance($this, $medicament);
    }
}
