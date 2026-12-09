<?php

declare(strict_types=1);

namespace Chapeaudent\Facturation;

class FakeFactureGenerator implements FactureGenerator
{
    public function generer($rdv): void
    {
        echo "Facture générée \n";
    }
}
