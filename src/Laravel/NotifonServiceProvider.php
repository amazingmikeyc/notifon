<?php

namespace Mikecongreve\Notifon\Laravel;

use Illuminate\Support\ServiceProvider;
use Mikecongreve\Notifon\Notifon;
use Mikecongreve\Notifon\Sender;
use Mikecongreve\Notifon\Laravel\QueuedNotifon;

class NotifonServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/notifon.php', 'notifon');

        $this->app->singleton(\Mikecongreve\Notifon\ChannelResolverInterface::class, Notifon::class);

        $this->app->singleton(Notifon::class, function () {
            $notifications = config('notifon.notifications', []);

            return new Notifon($this->resolveConfig($notifications));
        });

        if (config('notifon.queue', false)) {
            $this->app->singleton(QueuedNotifon::class, fn () => new QueuedNotifon($this->app->make(\Mikecongreve\Notifon\ChannelResolverInterface::class)));
            $this->app->alias(QueuedNotifon::class, 'notifon');
        } else {
            $this->app->alias(Notifon::class, 'notifon');
        }
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../../config/notifon.php' => $this->app->configPath('notifon.php'),
            ], 'notifon-config');
        }
    }

    /**
     * Convert any sender arrays in the config to Sender objects.
     */
    private function resolveConfig(array $notifications): array
    {
        foreach ($notifications as $type => $config) {
            if (is_array($config) && isset($config['sender']) && is_array($config['sender'])) {
                $notifications[$type]['sender'] = new Sender(
                    fullName: $config['sender']['full_name'] ?? '',
                    email:    $config['sender']['email'] ?? '',
                    image:    $config['sender']['image'] ?? '',
                );
            }
        }

        return $notifications;
    }

    public function provides(): array
    {
        return [Notifon::class, 'notifon'];
    }
}