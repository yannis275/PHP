<?php

declare(strict_types=1);

namespace Chapeaudent\Contract;

interface NotificationSender
{
    public function send(string $destinataire, string $message): bool;
}
