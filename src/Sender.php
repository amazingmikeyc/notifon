<?php

namespace Mikecongreve\Notifon;

class Sender
{
    public function __construct(
        public readonly string $fullName,
        public readonly string $email,
        public readonly string $image,
    ) {}
}