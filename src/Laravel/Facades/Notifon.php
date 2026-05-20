<?php

namespace Mikecongreve\Notifon\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static void trigger(string $type, string $message)
 */
class Notifon extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Mikecongreve\Notifon\Notifon::class;
    }
}