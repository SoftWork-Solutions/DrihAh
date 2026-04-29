<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
        'token' => env('POSTMARK_API_TOKEN', env('POSTMARK_API_KEY')),
        'endpoint' => env('POSTMARK_API_ENDPOINT', 'https://api.postmarkapp.com/email'),
        'from_address' => env('POSTMARK_FROM_ADDRESS', env('MAIL_FROM_ADDRESS')),
        'to_address' => env('POSTMARK_TO_ADDRESS', env('MAIL_FROM_ADDRESS')),
        'subject' => env('POSTMARK_SUBJECT', 'Hello from Postmark'),
        'html_body' => env('POSTMARK_HTML_BODY', '<strong>Hello</strong> dear Postmark user.'),
        'text_body' => env('POSTMARK_TEXT_BODY', 'Hello dear Postmark user.'),
        'tag' => env('POSTMARK_TAG', 'example-email-tag'),
        'track_opens' => env('POSTMARK_TRACK_OPENS', true),
        'track_links' => env('POSTMARK_TRACK_LINKS', 'None'),
        'message_stream' => env('POSTMARK_MESSAGE_STREAM', 'outbound'),
        'reply_to' => env('POSTMARK_REPLY_TO'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
