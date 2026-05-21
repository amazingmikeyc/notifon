<?php

namespace Mikecongreve\Notifon;

interface ChannelResolverInterface
{
    /** @return array{sender: ?Sender, channels: array<class-string<Notification>, array>} */
    public function channelsForType(string $type): array;
}