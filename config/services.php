<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'native_auth' => [
        'redirect_uris' => array_values(array_filter(array_map('trim', explode(',', env('NATIVE_AUTH_REDIRECT_URIS', 'gamerlogue://auth/callback'))))),

        /*
         * Digital Asset Links, served at /.well-known/assetlinks.json so that Android can verify
         * the App Link that replaces the private-use scheme above. Empty means the route 404s.
         *
         * One entry per application, because debug and release are separate packages and each
         * needs its own statement — a single statement with both fingerprints would not verify
         * either. Declared as `package:FINGERPRINT[:FINGERPRINT...]`, semicolon separated, with
         * fingerprints as uppercase colon-separated SHA-256 of the signing certificate.
         *
         * @var array<int, array{package: string, fingerprints: list<string>}>
         */
        'android_apps' => array_values(array_filter(array_map(
            static function (string $app): ?array {
                [$package, $fingerprints] = array_pad(explode('=', trim($app), 2), 2, null);

                if (! is_string($package) || $package === '' || ! is_string($fingerprints) || $fingerprints === '') {
                    return null;
                }

                return [
                    'package' => $package,
                    'fingerprints' => array_values(array_filter(array_map('trim', explode(',', $fingerprints)))),
                ];
            },
            array_filter(explode(';', (string) env('NATIVE_AUTH_ANDROID_APPS'))),
        )))
    ],

    'igdb_proxy' => [
        'rate_limit' => (int) env('IGDB_PROXY_RATE_LIMIT', 100),
        'event_cache_lifetime' => (int) env('IGDB_PROXY_EVENT_CACHE_LIFETIME', 5),
        'event_stale_lifetime' => (int) env('IGDB_PROXY_EVENT_STALE_LIFETIME', 10),
    ],

    /*
     * Xbox Game Pass and PlayStation Plus, read by SyncGameSubscriptions. Microsoft rotates sigl
     * ids when it reshapes a tier and Sony rotates the store's persisted query hash with its web
     * client, so both live here: keeping up with either is a change to this file, not to code.
     */
    'game_subscriptions' => [
        // The markets a snapshot is built for, as ISO 3166-1 alpha-2 => the language to ask in.
        'markets' => [
            'IT' => 'it',
            'US' => 'en',
        ],

        // The market a request outside that list falls back to.
        'default_market' => 'US',

        'xbox' => [
            'catalog_url' => 'https://catalog.gamepass.com',

            // Titles of the products the catalog lists by id alone, for the name fallback.
            'display_catalog_url' => 'https://displaycatalog.mp.microsoft.com',

            'sigls' => [
                'console' => 'f6f1f99f-9b49-4ccd-b3bf-4d9767a77f5e',
                'pc' => 'fdd9e2a7-0fee-49f6-ad69-4354098401ff',
                'ultimate' => '29a81209-df6f-41fd-a528-2ae6b91f719c',
                'ea_play' => 'b8900d09-a491-44cc-916e-32b5acae621b',
                'premium' => '09a72c0d-c466-426a-9580-b78955d8173a',
                'essential' => '34031711-5a70-4196-bab7-45757dc2294e',
            ],
        ],

        'playstation' => [
            'categories' => [
                'catalog' => '3a7006fe-e26f-49fe-87e5-4473d7ed0fb2',
                'classics' => '8056ad23-7f30-485c-a628-b99f9d5aec5d',
            ],

            'persisted_query_hash' => '4ce7d410a4db2c8b635a48c1dcec375906ff63b19dadd87e073f8fd0c0481d35',
        ],

        /*
         * IsThereAnyDeal covers the PC subscriptions that publish no catalogue of their own. It is
         * keyed by game rather than by catalogue, so it is looked up per request instead of in the
         * daily snapshot; without a key those services are simply left out.
         */
        'itad' => [
            'api_key' => env('ITAD_API_KEY'),

            'base_url' => 'https://api.isthereanydeal.com',

            // ITAD's own shop id for Steam, from GET /service/shops/v1.
            'steam_shop_id' => 61,

            /*
             * The subscriptions ITAD names, and the service and tiers each one means. Premium
             * carries Classics and EA Play Pro carries EA Play, so the cheaper tier's games count
             * for the dearer one too. Anything else ITAD reports, Game Pass included, is ignored.
             *
             * @var array<string, array{service: string, tiers: list<string>}>
             */
            'subscriptions' => [
                'Ubisoft+ Classics' => ['service' => 'ubisoft_plus', 'tiers' => ['classics', 'premium']],
                'Ubisoft+ Premium' => ['service' => 'ubisoft_plus', 'tiers' => ['premium']],
                'EA Play' => ['service' => 'ea_play', 'tiers' => ['play', 'pro']],
                'EA Play Pro' => ['service' => 'ea_play', 'tiers' => ['pro']],
            ],
        ],
    ],

    'opencritic' => [
        // The official API through RapidAPI; without a key the review scores leave OpenCritic out.
        'rapidapi_key' => env('OPENCRITIC_RAPIDAPI_KEY'),
    ],

    'oidc' => [
        // The identity provider's page where users change their picture, exposed as picture_edit_url.
        'picture_edit_url' => env('OIDC_PICTURE_EDIT_URL'),
    ],

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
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
