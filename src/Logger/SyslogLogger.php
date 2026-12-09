<?php

declare(strict_types=1);

namespace Chapeaudent\Logger;

class SyslogLogger extends EvenementLogger
{
    public function log(string $message): void
    {
        echo $this->prefixer($message) . "<br>";
    }
}
