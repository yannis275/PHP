<?php

declare(strict_types=1);

namespace Chapeaudent\Facturation;

class Detartrage extends Acte
{
    public function getTarifSecu(): float
    {
        return 28.92;
    }
}
