<?php

declare(strict_types=1);

namespace Chapeaudent\Contract;

interface Authentificatable
{
    public function getCredentials(): array;
}
