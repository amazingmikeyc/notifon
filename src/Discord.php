<?php

namespace Mikecongreve\Notifon;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Promise\Utils;
use Mikecongreve\Notifon\Discord\ExecuteWebhookPayload;

class Discord extends Notification implements UsesHttpClientInterface, UsesWebhookInterface, ConfigurableInterface
{

    private Client $client;
    private string $webhookUrl = '';

    public function send(string $message): void
    {
        $type      = $this->notification_type;
        $timestamp = date('Y-m-d H:i:s');
        $content   = <<<EOT
            **{$type}**
            > {$message}
            @ _{$timestamp}_
            EOT;

        $payLoad = new ExecuteWebhookPayload(
            content: $content,
            username: $this->sender?->fullName,
        );

        $postOptions = [
            'json'    => $payLoad->toArray(),
            'headers' => ['Accept' => 'application/json'],
        ];

        $this->getHttpClient()
            ->postAsync($this->getWebhookUrl(), $postOptions)
            ->otherwise(function (GuzzleException $e): void {
                error_log('Notifon Discord error: ' . $e->getMessage());
            });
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