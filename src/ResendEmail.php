<?php

namespace Mikecongreve\Notifon;

class ResendEmail extends Notification implements ConfigurableInterface
{
    private string $apiKey  = '';
    private string $to      = '';
    private string $from    = '';
    private string $subject = '';

    public function configure(array $settings): void
    {
        $this->apiKey  = $settings['api_key']  ?? '';
        $this->to      = $settings['to']       ?? '';
        $this->from    = $settings['from']      ?? '';
        $this->subject = $settings['subject']   ?? '';
    }

    public function send(string $message): void
    {
        $client = \Resend::client($this->apiKey);

        $from = $this->sender
            ? $this->sender->fullName . ' <' . $this->sender->email . '>'
            : $this->from;

        $client->emails->send([
            'from'    => $from,
            'to'      => [$this->to],
            'subject' => $this->subject ?: $this->notification_type,
            'text'    => $message,
        ]);
    }
}