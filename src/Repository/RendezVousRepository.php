<?php 

declare(strict_types=1);

namespace Chapeaudent\Repository;

use Chapeaudent\Domain\RendezVousData;

interface RendezVousRepository
{
    public function save(RendezVousData $data);
}