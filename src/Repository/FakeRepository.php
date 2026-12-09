<?php

declare(strict_types=1);

namespace Chapeaudent\Repository;

use Chapeaudent\Domain\RendezVousData;

class FakeRepository implements RendezVousRepository
{
    public function save(RendezVousData $data)
    {
        echo "Rendez-vous enregistré \n";
    }
}
