<?php

namespace Mikecongreve\Notifon\Laravel;

use Mikecongreve\Notifon\Laravel\Jobs\SendNotification;

class QueuedNotifon
{
    public function trigger(string $type, string $message): void
    {
        SendNotification::dispatch($type, $message);
    }
}