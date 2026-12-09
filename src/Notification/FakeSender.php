<?php

declare(strict_types=1);

namespace Chapeaudent\Notification;

use Chapeaudent\Contract\NotificationSender;

class FakeSender implements NotificationSender
{
    public function send(string $destinataire, string $message): bool
    {
        echo "Notifications envoyée à :  $destinataire\n";
        echo "Message : $message\n";
        return true;
    }
}
