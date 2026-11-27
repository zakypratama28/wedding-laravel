<?php

return [

    'enabled' => env('AI_ENABLED', false),

    'endpoint' => env('AI_ENDPOINT'),

    'api_key' => env('AI_API_KEY'),

    'default_model' => env('AI_DEFAULT_MODEL'),

    'timeout' => env('AI_TIMEOUT', 120),

    'verify_ssl' => env('AI_VERIFY_SSL', true),

    'temperature' => env('AI_TEMPERATURE', 0.7),

    'max_tokens' => env('AI_MAX_TOKENS', 4000),

];
