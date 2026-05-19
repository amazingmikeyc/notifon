<?php

namespace Mikecongreve\Notifon\Discord;

class ExecuteWebhookQuery
{
    public function __construct(
        public readonly ?bool   $wait           = null,
        public readonly ?string $threadId       = null,
        public readonly ?bool   $withComponents = null,
    ) {}

    public function toArray(): array
    {
        return array_filter([
            'wait'            => $this->wait,
            'thread_id'       => $this->threadId,
            'with_components' => $this->withComponents,
        ], fn ($v) => $v !== null);
    }
}