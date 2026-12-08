<?php

declare(strict_types=1);

namespace Chapeaudent\Notification;

class EmailNotification extends Notifications
{
    public function envoyer(string $message): void
    {
        echo "[EMAIL] {$message}\n";
    }
}
