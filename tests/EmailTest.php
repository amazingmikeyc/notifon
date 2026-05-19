<?php

namespace Mikecongreve\Notifon\Tests;

use Mikecongreve\Notifon\Email;
use Mikecongreve\Notifon\Sender;
use PHPUnit\Framework\TestCase;

class EmailTest extends TestCase
{
    public function test_configure_sets_to_address(): void
    {
        $email = new Email();
        $email->configure(['to' => 'hello@example.com']);

        $this->assertSame('hello@example.com', (new \ReflectionProperty(Email::class, 'to'))->getValue($email));
    }

    public function test_configure_sets_subject(): void
    {
        $email = new Email();
        $email->configure(['subject' => 'Welcome!']);

        $this->assertSame('Welcome!', (new \ReflectionProperty(Email::class, 'subject'))->getValue($email));
    }

    public function test_from_returns_new_instance_with_sender(): void
    {
        $sender = new Sender('Mike', 'mike@example.com', 'img.png');
        $email = new Email();
        $withSender = $email->from($sender);

        $this->assertNotSame($email, $withSender);
    }
}