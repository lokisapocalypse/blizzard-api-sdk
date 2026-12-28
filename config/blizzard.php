<?php

declare(strict_types=1);

/*
 * Settings for the ServiceFactory that Laravel builds. An option left out, null or empty uses its default.
 */
return [

    // From https://community.developer.battle.net/access/clients. Both are required.
    'client_id' => env('BLIZZARD_CLIENT_ID'),
    'client_secret' => env('BLIZZARD_CLIENT_SECRET'),

    // The locale names come back in, e.g. en_US, or null for an object of every translation.
    'locale' => env('BLIZZARD_LOCALE'),

    // The version of the game to get data for: retail, classic, classic-anniversary, classic-era or forever.
    'game_version' => env('BLIZZARD_GAME_VERSION', 'retail'),

    // Seconds a request may take in total, and seconds to wait for a connection, before it fails.
    'timeout' => env('BLIZZARD_TIMEOUT', 10),
    'connect_timeout' => env('BLIZZARD_CONNECT_TIMEOUT', 5),

    // How many times to send a request again after a 429 or a temporary server error, or 0 to never retry.
    'max_retries' => env('BLIZZARD_MAX_RETRIES', 0),

    // The store in config/cache.php that keeps tokens, and responses if they're cached. Null is the default store.
    'cache_store' => env('BLIZZARD_CACHE_STORE'),

    // Whether to cache game data, such as items and realms, and for how many seconds. A time of 0 doesn't cache that
    // kind of data. Static data changes only with patches. Dynamic data, such as auctions, changes between them.
    'cache_responses' => env('BLIZZARD_CACHE_RESPONSES', false),
    'static_ttl' => env('BLIZZARD_STATIC_TTL', 86400),
    'dynamic_ttl' => env('BLIZZARD_DYNAMIC_TTL', 3600),

];
