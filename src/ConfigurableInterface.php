<?php

namespace Mikecongreve\Notifon;

interface ConfigurableInterface
{
    public function configure(array $settings): void;
}