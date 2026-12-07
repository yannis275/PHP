<?php

declare(strict_types=1);

class Patient
{
    public function __construct(
        public string $prenom,
        public string $nom,
        public string $email,
        public string $dateNaissance
    ) {}
    public function getNomComplet(): string
    {
        return $this->prenom . " " . $this->nom;
    }

    public function getAge(): int
    {
        $dateNaissance = new \DateTime($this->dateNaissance);
        $aujourdhui = new \DateTime();
        return $dateNaissance->diff($aujourdhui)->y;
    }

    public function peutPrendreRendezVous(): bool
    {
        return $this->getAge() >= 0 && $this->email !== "";
    }
}

$alice = new Patient("Alice", "Dupont", "alice@gmail.com", "1994-06-15");
$bob = new Patient("Bob", "Martin", "bob@gmail.com", "1981-03-22");
$lea = new Patient("Léa", "Bernard", "lea@gmail.com", "2000-11-08");

echo $alice->getNomComplet();
echo "<br>";
echo $alice->getAge();
echo "<br>";
var_dump($alice->peutPrendreRendezVous());
