<?php

namespace Mikecongreve\Notifon;

use GuzzleHttp\Client;

class NotificationFactory
{


    public static function create(string $class, string $type, array $settings = []): Notification
    {
        if (!is_subclass_of($class, Notification::class)) {
            throw new \InvalidArgumentException("{$class} must extend " . Notification::class);
        }

        $object = new $class();
        $object->type($type);

        if ($object instanceof UsesHttpClientInterface) {
            $object->setHttpClient(new Client());
        }

        if ($object instanceof ConfigurableInterface) {
            $object->configure($settings);
        }

        return $object;
    }
}