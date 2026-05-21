<?php

namespace Mikecongreve\Notifon\Laravel\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Mikecongreve\Notifon\NotificationFactory;
use Mikecongreve\Notifon\Sender;

class SendNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public readonly string  $class,
        public readonly array   $settings,
        public readonly string  $type,
        public readonly string  $message,
        public readonly ?Sender $sender = null,
    ) {}

    public function handle(): void
    {
        $notification = NotificationFactory::create($this->class, $this->type, $this->settings);

        if ($this->sender instanceof Sender) {
            $notification = $notification->from($this->sender);
        }

        $notification->send($this->message);
    }
}