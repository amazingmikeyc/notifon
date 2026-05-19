# Notifon

A clean, extensible PHP notification library. Configure named notification events and dispatch them to one or more channels (Discord, Email, etc.) with a single call.

## Requirements

- PHP 8.4+
- Composer

## Installation

```bash
composer require amazingmikeyc/notifon
```

## Quick start

```php
use Mikecongreve\Notifon\Notifon;
use Mikecongreve\Notifon\Discord;
use Mikecongreve\Notifon\Email;

$notifon = new Notifon([
    'New User'     => Email::class,
    'Urgent Error' => [
        Discord::class => ['webhook_url' => 'https://discord.com/api/webhooks/...'],
        Email::class   => ['from' => 'errors@example.com'],
    ],
]);

$notifon->trigger('New User', 'Mike just signed up');
$notifon->trigger('Urgent Error', 'Database connection failed');
```

## Configuration formats

All three formats are supported and can be mixed:

```php
$notifon = new Notifon([
    // Single channel, no settings
    'deploy' => Discord::class,

    // Multiple channels, no settings
    'info' => [Discord::class, Email::class],

    // Multiple channels, with per-channel settings
    'critical' => [
        Discord::class => ['webhook_url' => 'https://discord.com/api/webhooks/...'],
        Email::class   => ['from' => 'alerts@example.com'],
    ],
]);
```

## Sender

Attach a sender to any notification using the fluent `from()` method. `from()` returns a new instance and does not mutate the original.

```php
use Mikecongreve\Notifon\Sender;
use Mikecongreve\Notifon\Discord;

$sender = new Sender(
    fullName: 'Deploy Bot',
    email:    'bot@example.com',
    image:    'https://example.com/bot.png',
);

$notification = (new Discord())->from($sender);
$notification->send('Deployed v2.0');
```

## Built-in channels

### Discord

Sends messages via a Discord webhook. Requires `webhook_url` in settings.

```php
Discord::class => ['webhook_url' => 'https://discord.com/api/webhooks/...']
```

### Email

Sends email notifications. Requires `from` in settings.

```php
Email::class => ['from' => 'hello@example.com']
```

## Adding a custom channel

Extend `Notification` and implement `send()`. Implement `ConfigurableInterface` if your channel needs settings.

```php
use Mikecongreve\Notifon\Notification;
use Mikecongreve\Notifon\ConfigurableInterface;

class Slack extends Notification implements ConfigurableInterface
{
    private string $webhookUrl = '';

    public function configure(array $settings): void
    {
        $this->webhookUrl = $settings['webhook_url'] ?? '';
    }

    public function send(string $message): void
    {
        // POST to $this->webhookUrl
    }
}
```

Then register it like any other channel:

```php
$notifon = new Notifon([
    'alert' => [Slack::class => ['webhook_url' => 'https://hooks.slack.com/...']],
]);
```

If your channel makes HTTP requests, implement `UsesHttpClientInterface` and a Guzzle `Client` will be injected automatically by `NotificationFactory`.

## Running tests

```bash
composer install
vendor/bin/phpunit
```

## Licence

MIT