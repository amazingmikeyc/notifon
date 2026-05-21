<?php

namespace Mikecongreve\Notifon\Laravel\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Mikecongreve\Notifon\Notifon;

class SendNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public readonly string $type,
        public readonly string $message,
    ) {}

    public function handle(Notifon $notifon): void
    {
        $notifon->trigger($this->type, $this->message);
    }
}