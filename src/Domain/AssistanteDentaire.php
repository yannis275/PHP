<?php

declare(strict_types=1);

namespace Chapeaudent\Domain;

class AssistanteDentaire extends Employe
{
    public function assister(Praticien $p): void
    {
        echo "{$this->prenom} assiste le praticien {$p->getNomComplet()}.\n";
    }
}
