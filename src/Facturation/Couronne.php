<?php

declare(strict_types=1);

namespace Chapeaudent\Facturation;

class Couronne extends Acte
{
    public function getTarifSecu(): float
    {
        return 107.50;
    }
}
