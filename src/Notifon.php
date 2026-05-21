<?php

namespace Mikecongreve\Notifon;

class Notifon implements ChannelResolverInterface
{
    public function __construct(private array $config) {}

    public function trigger(string $type, string $message): void
    {
        ['sender' => $sender, 'channels' => $channels] = $this->channelsForType($type);

        foreach ($channels as $class => $settings) {
            $notification = NotificationFactory::create($class, $type, $settings);

            if ($sender instanceof Sender) {
                $notification = $notification->from($sender);
            }

            $notification->send($message);
        }
    }

    /** @return array{sender: ?Sender, channels: array<class-string<Notification>, array>} */
    public function channelsForType(string $type): array
    {
        if (!array_key_exists($type, $this->config)) {
            throw new \InvalidArgumentException("No notification configured for type '{$type}'.");
        }

        $config = $this->config[$type];

        return [
            'sender'   => is_array($config) ? ($config['sender'] ?? null) : null,
            'channels' => $this->resolveClassesWithSettings($config),
        ];
    }

    /** @return array<class-string<Notification>, array> */
    private function resolveClassesWithSettings(mixed $value): array
    {
        // 'Urgent Error' => Discord::class
        if (is_string($value)) {
            return [$value => []];
        }

        // Strip the reserved 'sender' key before resolving channels
        if (is_array($value)) {
            $value = array_filter($value, fn($k) => $k !== 'sender', ARRAY_FILTER_USE_KEY);
        }

        // 'Urgent Error' => [Discord::class => [...], Email::class => [...]]
        if (array_is_list($value) === false) {
            return $value;
        }

        // 'Urgent Error' => [Discord::class, Email::class]
        return array_fill_keys($value, []);
    }
}