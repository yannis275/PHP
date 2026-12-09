<?php

declare(strict_types=1);

namespace Chapeaudent\Logger;

abstract class EvenementLogger
{
    abstract public function  log(string $message): void;

    public function prefixer(string $message): string
    {
        return "[" . date("Y-m-d H:i") . "] " . $message;
    }
}
