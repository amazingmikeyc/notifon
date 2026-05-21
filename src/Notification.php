<?php

namespace Mikecongreve\Notifon;

abstract class Notification implements NotificationInterface
{
    protected ?Sender $sender = null;
    protected string $notification_type = '';

    public function from(Sender $sender): static
    {
        $clone = clone $this;
        $clone->sender = $sender;

        return $clone;
    }

    public function type(string $type): static
    {
        $this->notification_type = $type;
        return $this;
    }

    abstract public function send(string $message): void;
}