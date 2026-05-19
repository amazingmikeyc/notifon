<?php

namespace Mikecongreve\Notifon\Tests;

use Mikecongreve\Notifon\Notification;
use Mikecongreve\Notifon\Notifon;
use PHPUnit\Framework\TestCase;

class NotifonTest extends TestCase
{
    public function test_trigger_sends_to_single_class(): void
    {
        $spy = new SpyNotification();

        $notifon = new Notifon(['alert' => $spy::class]);
        $notifon->trigger('alert', 'Hello');

        $this->assertSame(['Hello'], SpyNotification::$sent);
    }

    public function test_trigger_sends_to_multiple_classes(): void
    {
        SpyNotification::$sent = [];
        AnotherSpyNotification::$sent = [];

        $notifon = new Notifon([
            'alert' => [SpyNotification::class, AnotherSpyNotification::class],
        ]);
        $notifon->trigger('alert', 'Hello');

        $this->assertSame(['Hello'], SpyNotification::$sent);
        $this->assertSame(['Hello'], AnotherSpyNotification::$sent);
    }

    public function test_trigger_passes_settings_to_configurable(): void
    {
        ConfigurableSpyNotification::$receivedSettings = [];

        $notifon = new Notifon([
            'alert' => [ConfigurableSpyNotification::class => ['key' => 'value']],
        ]);
        $notifon->trigger('alert', 'Hello');

        $this->assertSame(['key' => 'value'], ConfigurableSpyNotification::$receivedSettings);
    }

    public function test_trigger_applies_sender_to_notifications(): void
    {
        $sender = new \Mikecongreve\Notifon\Sender('InfoBot', 'info@bot.com', '');

        $notifon = new Notifon([
            'info' => [
                'sender' => $sender,
                SenderSpyNotification::class => [],
            ],
        ]);
        $notifon->trigger('info', 'Hello');

        $this->assertSame($sender, SenderSpyNotification::$receivedSender);
    }

    public function test_trigger_throws_for_unknown_type(): void
    {
        $notifon = new Notifon([]);

        $this->expectException(\InvalidArgumentException::class);
        $notifon->trigger('unknown', 'Hello');
    }

    protected function setUp(): void
    {
        SpyNotification::$sent = [];
        AnotherSpyNotification::$sent = [];
        ConfigurableSpyNotification::$receivedSettings = [];
        SenderSpyNotification::$receivedSender = null;
    }
}

class SpyNotification extends Notification
{
    public static array $sent = [];

    public function send(string $message): void
    {
        self::$sent[] = $message;
    }
}

class AnotherSpyNotification extends Notification
{
    public static array $sent = [];

    public function send(string $message): void
    {
        self::$sent[] = $message;
    }
}

class SenderSpyNotification extends Notification
{
    public static ?\Mikecongreve\Notifon\Sender $receivedSender = null;

    public function send(string $message): void
    {
        self::$receivedSender = $this->sender;
    }
}

class ConfigurableSpyNotification extends Notification implements \Mikecongreve\Notifon\ConfigurableInterface
{
    public static array $receivedSettings = [];

    public function configure(array $settings): void
    {
        self::$receivedSettings = $settings;
    }

    public function send(string $message): void {}
}