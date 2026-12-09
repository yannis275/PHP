<?php

declare(strict_types=1);

namespace Chapeaudent\Facturation;


class Consultation extends Acte
{

    public function getTarifSecu(): float
    {
        return 23.00;
    }
}
