<?php

declare(strict_types=1);

namespace Chapeaudent\Notification;

abstract class Notifications
{
    abstract public function envoyer(string $message): void;
}
