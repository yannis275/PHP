<?php

declare(strict_types=1);

require_once __DIR__ . '/Praticien.php';


class Cabinet
{
    public function __construct(
        public string $nom,
        public string $adresse,
        public array $listePraticiens = [],
    ) {}
    public function ajouterPraticien(Praticien $p): void
    {
        $this->listePraticiens[] = $p;
    }

    public function nombrePraticiens(): int
    {
        return count($this->listePraticiens);
    }

    public function praticienParSpecialite(string $specialite): array
    {
        $resultat = [];
        foreach ($this->listePraticiens as $praticien) {
            if ($praticien->specialite === $specialite) {
                $resultat[] = $praticien;
            }
        }
        return $resultat;
    }
}

$cabinet = new Cabinet("Cabinet ChapeauDent", "Rouen", []);
$cabinet->ajouterPraticien($lambert);
$cabinet->ajouterPraticien($petit);

echo $cabinet->nombrePraticiens();
echo "<br>";
var_dump($cabinet->praticienParSpecialite("Dentaire"));
