<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Queue
    |--------------------------------------------------------------------------
    |
    | When true, trigger() dispatches a queued job instead of sending
    | synchronously. Requires a queue worker to be running.
    |
    */

    'queue' => env('NOTIFON_QUEUE', false),

    /*
    |--------------------------------------------------------------------------
    | Notification Types
    |--------------------------------------------------------------------------
    |
    | Define your named notification types and the channels they should send
    | to. Each type can have an optional sender and per-channel settings.
    |
    */

    'notifications' => [

        // 'New User' => [
        //     'sender' => [
        //         'full_name' => 'Welcome Bot',
        //         'email'     => 'welcome@example.com',
        //         'image'     => '',
        //     ],
        //     \Mikecongreve\Notifon\Email::class => [
        //         'to'      => env('NOTIFON_ADMIN_EMAIL'),
        //         'subject' => 'New user signed up',
        //     ],
        // ],

        // 'Urgent Error' => [
        //     \Mikecongreve\Notifon\Discord::class => [
        //         'webhook_url' => env('DISCORD_WEBHOOK_URL'),
        //     ],
        //     \Mikecongreve\Notifon\Email::class => [
        //         'to'      => env('NOTIFON_ONCALL_EMAIL'),
        //         'subject' => 'Urgent Error',
        //     ],
        // ],

    ],

];