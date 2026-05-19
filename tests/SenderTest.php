<?php

namespace Mikecongreve\Notifon\Tests;

use Mikecongreve\Notifon\Sender;
use PHPUnit\Framework\TestCase;

class SenderTest extends TestCase
{
    public function test_stores_properties(): void
    {
        $sender = new Sender('Mike Congreve', 'mike@example.com', 'https://example.com/avatar.png');

        $this->assertSame('Mike Congreve', $sender->fullName);
        $this->assertSame('mike@example.com', $sender->email);
        $this->assertSame('https://example.com/avatar.png', $sender->image);
    }

    public function test_properties_are_readonly(): void
    {
        $sender = new Sender('Mike', 'mike@example.com', 'img.png');

        $this->expectException(\Error::class);
        $sender->fullName = 'Changed';
    }
}