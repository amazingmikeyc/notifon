<?php

namespace Mikecongreve\Notifon\Tests;

use Mikecongreve\Notifon\Discord;
use Mikecongreve\Notifon\Email;
use Mikecongreve\Notifon\Notification;
use Mikecongreve\Notifon\NotificationFactory;
use PHPUnit\Framework\TestCase;

class NotificationFactoryTest extends TestCase
{
    public function test_creates_discord_instance(): void
    {
        $this->assertInstanceOf(Discord::class, NotificationFactory::create(Discord::class));
    }

    public function test_creates_email_instance(): void
    {
        $this->assertInstanceOf(Email::class, NotificationFactory::create(Email::class));
    }

    public function test_throws_for_non_notification_class(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        NotificationFactory::create(\stdClass::class);
    }

    public function test_throws_for_base_notification_class(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        NotificationFactory::create(Notification::class);
    }

    public function test_passes_settings_to_configurable_notification(): void
    {
        $discord = NotificationFactory::create(Discord::class, ['webhook_url' => 'https://discord.com/webhook/123']);

        $this->assertSame('https://discord.com/webhook/123', $discord->getWebhookUrl());
    }

    public function test_injects_http_client_into_discord(): void
    {
        $discord = NotificationFactory::create(Discord::class);

        $this->assertInstanceOf(\GuzzleHttp\Client::class, $discord->getHttpClient());
    }
}