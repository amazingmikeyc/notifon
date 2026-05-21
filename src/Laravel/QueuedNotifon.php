<?php

namespace Mikecongreve\Notifon\Laravel;

use Mikecongreve\Notifon\ChannelResolverInterface;
use Mikecongreve\Notifon\Laravel\Jobs\SendNotification;

class QueuedNotifon
{
    public function __construct(private ChannelResolverInterface $resolver) {}

    public function trigger(string $type, string $message): void
    {
        ['sender' => $sender, 'channels' => $channels] = $this->resolver->channelsForType($type);

        foreach ($channels as $class => $settings) {
            SendNotification::dispatch($class, $settings, $type, $message, $sender);
        }
    }
}