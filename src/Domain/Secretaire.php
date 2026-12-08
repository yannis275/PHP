<?php

declare(strict_types=1);

namespace Chapeaudent\Domain;


class Secretaire extends Employe
{
    public function seConnecter(): void
    {
        parent::seConnecter();
        echo "-> Planning chargé. \n";
    }
}
