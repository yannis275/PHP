<?php

declare(strict_types=1);

namespace Chapeaudent\Domain;

use Chapeaudent\Contract\Authentificatable;


class Secretaire extends Employe implements Authentificatable
{
    public function seConnecter(): void
    {
        parent::seConnecter();
        echo "-> Planning chargé. \n";
    }

    public function getCredentials(): array
    {
        return [
            'email => $this->email,'
        ];
    }
}
