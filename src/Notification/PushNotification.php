<?php

declare(strict_types=1);

namespace Chapeaudent\Notification;

class PushNotification extends Notifications
{
    public function envoyer(string $message): void
    {
        echo "[PUSH] {$message}<br>";
    }
}
