<?php

declare(strict_types=1);

namespace Chapeaudent\Facturation;

abstract class Acte
{
    protected string $codeNGAP;
    abstract public function getTarifSecu(): float;
    public function getRemboursement(): float
    {
        return $this->getTarifSecu() * 0.7;
    }
}
