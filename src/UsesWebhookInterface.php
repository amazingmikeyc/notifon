<?php

namespace Mikecongreve\Notifon;

interface UsesWebhookInterface
{
    public function setWebhookUrl(string $webhookUrl): static;
    public function getWebhookUrl(): string;
}