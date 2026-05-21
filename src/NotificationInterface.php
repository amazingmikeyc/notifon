<?php

namespace Mikecongreve\Notifon;

interface NotificationInterface
{
    public function send(string $message): void;

    public function from(Sender $sender): self;

    public function type(string $type): self;
}