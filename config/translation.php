<?php

return [
    'driver' => env(
        'TRANSLATION_DRIVER',
        'disabled'
    ),

    'source_locale' => env(
        'TRANSLATION_SOURCE_LOCALE',
        'id'
    ),

    'target_locales' => [
        'en',
        'es',
        'de',
        'ja',
        'ar',
    ],

    'libretranslate' => [
        'url' => env(
            'LIBRETRANSLATE_URL',
            'https://libretranslate.com/translate'
        ),

        'api_key' => env(
            'LIBRETRANSLATE_API_KEY'
        ),
    ],
];