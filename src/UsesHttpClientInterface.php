<?php

namespace Mikecongreve\Notifon;

use GuzzleHttp\Client;

interface UsesHttpClientInterface
{
    public function setHttpClient(Client $client): static;

    public function getHttpClient(): Client;
}