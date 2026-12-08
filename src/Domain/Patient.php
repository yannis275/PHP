<?php

declare(strict_types=1);

namespace Chapeaudent\Domain;

class Patient
{
    public function __construct(
        private string $prenom,
        private string $nom,
        private string $email,
        private string $dateNaissance
    ) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException("Email invalide");
        }
        if (!\DateTime::createFromFormat('Y-m-d', $dateNaissance)) {
            throw new \InvalidArgumentException("Date invalide (attendu YYYY-MM-DD)");
        }
    }

    public function getNom(): string
    {
        return $this->nom;
    }
    public function getPrenom(): string
    {
        return $this->prenom;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function getDateNaissance(): string
    {
        return $this->dateNaissance;
    }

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
