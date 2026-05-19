<?php

namespace Mikecongreve\Notifon\Tests;

use Mikecongreve\Notifon\Discord;
use Mikecongreve\Notifon\Sender;
use PHPUnit\Framework\TestCase;

class DiscordTest extends TestCase
{
    public function test_configure_sets_webhook_url(): void
    {
        $discord = new Discord();
        $discord->configure(['webhook_url' => 'https://discord.com/webhook/123']);

        $this->assertSame('https://discord.com/webhook/123', $discord->getWebhookUrl());
    }

    public function test_get_webhook_url_throws_if_not_set(): void
    {
        $this->expectException(\RuntimeException::class);
        (new Discord())->getWebhookUrl();
    }

    public function test_from_returns_new_instance_with_sender(): void
    {
        $sender = new Sender('Mike', 'mike@example.com', 'img.png');
        $discord = new Discord();
        $withSender = $discord->from($sender);

        $this->assertNotSame($discord, $withSender);
    }

    public function test_from_does_not_mutate_original(): void
    {
        $sender = new Sender('Mike', 'mike@example.com', 'img.png');
        $discord = new Discord();
        $discord->from($sender);

        $reflection = new \ReflectionProperty(Discord::class, 'sender');
        $this->assertNull($reflection->getValue($discord));
    }
}