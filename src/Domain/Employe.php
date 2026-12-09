<?php

declare(strict_types=1);

namespace Chapeaudent\Domain;

use Chapeaudent\Contract\SoftDeletable;

class Employe
{
    use SoftDeletable;
    public function __construct(
        protected string $nom,
        protected string $prenom,
        protected string $email,
    ) {}

    public function seConnecter(): void
    {
        echo "[{$this->email}] {$this->prenom} {$this->nom} connecté.\n";
    }
    public function getNom(): string
    {
        return $this->nom;
    }
    public function getNomComplet(): string {
        return "{$this->prenom}{$this->nom}";
    }
}
