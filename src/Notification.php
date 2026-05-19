<?php

namespace Mikecongreve\Notifon;

abstract class Notification implements NotificationInterface
{
    protected ?Sender $sender = null;

    public function from(Sender $sender): static
    {
        $clone = clone $this;
        $clone->sender = $sender;

        return $clone;
    }

    abstract public function send(string $message): void;
}