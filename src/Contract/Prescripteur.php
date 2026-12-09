<?php

declare(strict_types=1);

namespace Chapeaudent\Contract;

use Chapeaudent\Domain\Ordonnance;

interface Prescripteur
{
    public function prescrire(string $medicament): Ordonnance;
}