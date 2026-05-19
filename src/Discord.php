<?php

namespace Mikecongreve\Notifon;

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Response;
use Mikecongreve\Notifon\Discord\ExecuteWebhookPayload;

class Discord extends Notification implements UsesHttpClientInterface, UsesWebhookInterface, ConfigurableInterface
{

    private Client $client;
    private string $webhookUrl = '';

    public function send(string $message): void
    {
        $payLoad = new ExecuteWebhookPayload(
            content: $message,
            username: $this->sender?->fullName,

        );

        $this->getHttpClient()->postAsync($this->getWebhookUrl(), $payLoad->toArray());
    }

    public function setHttpClient(Client $client): static
    {
        $this->client = $client;
        return $this;
    }

    public function getHttpClient(): Client
    {
        if ($this->client === null) {
            throw new \RuntimeException('No HTTP client set.');
        }
        return $this->client;
    }

    public function setWebhookUrl(string $webhookUrl): static
    {
        $this->webhookUrl = $webhookUrl;
        return $this;
    }

    public function getWebhookUrl(): string
    {
        if ($this->webhookUrl === '') {
            throw new \RuntimeException('No webhook URL set.');
        }
        return $this->webhookUrl;
    }

    public function configure(array $settings): void
    {
        if (isset($settings['webhook_url'])) {
            $this->setWebhookUrl($settings['webhook_url']);
        }
    }
}