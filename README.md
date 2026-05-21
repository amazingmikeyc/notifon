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
use Mikecongreve\Notifon\Sender;

$notifon = new Notifon([
    'New User' => [
        'sender'     => new Sender('Welcome Bot', 'welcome@example.com', ''),
        Email::class => ['to' => 'admin@example.com', 'subject' => 'New user signed up'],
    ],
    'Urgent Error' => [
        'sender'       => new Sender('Error Bot', 'errors@example.com', ''),
        Discord::class => ['webhook_url' => 'https://discord.com/api/webhooks/...'],
        Email::class   => ['to' => 'oncall@example.com', 'subject' => 'Urgent Error'],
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
        Email::class   => ['to' => 'alerts@example.com', 'subject' => 'Critical alert'],
    ],

    // With a named sender
    'announcement' => [
        'sender'       => new Sender('InfoBot', 'info@bot.com', 'https://example.com/bot.png'),
        Discord::class => ['webhook_url' => 'https://discord.com/api/webhooks/...'],
    ],
]);
```

## Sender

A `Sender` attaches a name, email, and avatar image to a notification. Set one per notification type in the config, or attach one directly using the fluent `from()` method:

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

`from()` returns a new instance and does not mutate the original.

## Built-in channels

### Discord

Sends messages via a Discord webhook. Messages are formatted with the notification type name and a timestamp:

```
**Urgent Error**
> Database connection failed
@ _2026-05-20 14:32:00_
```

The username shown in Discord is taken from the `Sender` if one is configured.

| Setting | Required | Description |
|---|---|---|
| `webhook_url` | Yes | Discord webhook URL |

```php
Discord::class => ['webhook_url' => 'https://discord.com/api/webhooks/...']
```

### Email

Sends email via PHP's `mail()`.

| Setting | Required | Description |
|---|---|---|
| `to` | Yes | Recipient address |
| `subject` | No | Email subject line |

```php
Email::class => ['to' => 'hello@example.com', 'subject' => 'Hello!']
```

The `From:` header is populated automatically from the `Sender` if one is configured.

## Laravel

### Installation

The service provider and `Notifon` facade are registered automatically via package auto-discovery.

Publish the config file:

```bash
php artisan vendor:publish --tag=notifon-config
```

This creates `config/notifon.php` where you define your notification types. Use `env()` for secrets:

```php
// config/notifon.php
return [
    'notifications' => [

        'New User' => [
            'sender' => [
                'full_name' => 'Welcome Bot',
                'email'     => 'welcome@example.com',
                'image'     => '',
            ],
            \Mikecongreve\Notifon\Email::class => [
                'to'      => env('NOTIFON_ADMIN_EMAIL'),
                'subject' => 'New user signed up',
            ],
        ],

        'Urgent Error' => [
            \Mikecongreve\Notifon\Discord::class => [
                'webhook_url' => env('DISCORD_WEBHOOK_URL'),
            ],
            \Mikecongreve\Notifon\Email::class => [
                'to'      => env('NOTIFON_ONCALL_EMAIL'),
                'subject' => 'Urgent Error',
            ],
        ],

    ],
];
```

### Usage

Use the facade anywhere in your application:

```php
use Mikecongreve\Notifon\Laravel\Facades\Notifon;

Notifon::trigger('New User', 'Mike just signed up');
Notifon::trigger('Urgent Error', 'Database connection failed');
```

Or inject `Notifon` directly:

```php
use Mikecongreve\Notifon\Notifon;

class UserController extends Controller
{
    public function __construct(private Notifon $notifon) {}

    public function store(Request $request): RedirectResponse
    {
        // ...create user...
        $this->notifon->trigger('New User', $user->email);

        return redirect()->route('dashboard');
    }
}
```

### Queuing

By default notifications are sent synchronously. To dispatch them as background jobs instead, set in your `.env`:

```
NOTIFON_QUEUE=true
```

Or in `config/notifon.php`:

```php
'queue' => true,
```

When enabled, `trigger()` dispatches a `SendNotification` job to your default queue. The call site is identical — no code changes needed. Requires a queue worker to be running:

```bash
php artisan queue:listen
```

---

## Adding a custom channel

Extend `Notification` and implement `send()`. Inside `send()`, `$this->notification_type` holds the trigger name (e.g. `'Urgent Error'`) and `$this->sender` holds the configured `Sender` if one was set.

Implement `ConfigurableInterface` if your channel needs settings, and `UsesHttpClientInterface` if it makes HTTP requests (a Guzzle `Client` will be injected automatically).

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
        // $this->notification_type — e.g. 'Urgent Error'
        // $this->sender?->fullName  — e.g. 'Error Bot'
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

## Running tests

```bash
composer install
vendor/bin/phpunit
```

## Licence

MIT