<?php

namespace Mikecongreve\Notifon\Discord;

class ExecuteWebhookPayload
{
    public function __construct(
        public readonly ?string $content        = null,
        public readonly ?string $username       = null,
        public readonly ?string $avatarUrl      = null,
        public readonly ?bool   $tts            = null,
        public readonly ?array  $embeds         = null,
        public readonly ?array  $allowedMentions = null,
        public readonly ?array  $components     = null,
        public readonly ?array  $attachments    = null,
        public readonly ?string $threadName     = null,
        public readonly ?array  $appliedTags    = null,
        public readonly ?int    $flags          = null,
    ) {}

    public function toArray(): array
    {
        return array_filter([
            'content'          => $this->content,
            'username'         => $this->username,
            'avatar_url'       => $this->avatarUrl,
            'tts'              => $this->tts,
            'embeds'           => $this->embeds,
            'allowed_mentions' => $this->allowedMentions,
            'components'       => $this->components,
            'attachments'      => $this->attachments,
            'thread_name'      => $this->threadName,
            'applied_tags'     => $this->appliedTags,
            'flags'            => $this->flags,
        ], fn ($v) => $v !== null);
    }
}