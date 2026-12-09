<?php 

declare(strict_types=1);

namespace Chapeaudent\Facturation;

interface FactureGenerator {
    public function generer($rdv): void;
}