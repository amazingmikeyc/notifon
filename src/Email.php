<?php

namespace Mikecongreve\Notifon;

class Email extends Notification implements ConfigurableInterface
{
    private string $to = '';
    private string $subject = '';

    public function configure(array $settings): void
    {
        if (isset($settings['to'])) {
            $this->to = $settings['to'];
        }
        if (isset($settings['subject'])) {
            $this->subject = $settings['subject'];
        }
    }

    public function send(string $message): void
    {
        $from = $this->sender
            ? $this->sender->fullName . ' <' . $this->sender->email . '>'
            : '';

        $headers = $from ? 'From: ' . $from : '';

        mail($this->to, $this->subject, $message, $headers);
    }
}