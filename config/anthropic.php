<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Anthropic API Key
    |--------------------------------------------------------------------------
    |
    | Your Anthropic API key for accessing Claude API
    |
    */

    'api_key' => env('ANTHROPIC_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | API Base URL
    |--------------------------------------------------------------------------
    |
    | The base URL for Anthropic API
    |
    */

    'api_url' => env('ANTHROPIC_API_URL', 'https://api.anthropic.com/v1'),

    /*
    |--------------------------------------------------------------------------
    | Default Model
    |--------------------------------------------------------------------------
    |
    | The default Claude model to use
    | Available models:
    | - claude-sonnet-4-5-20250929 (Claude Sonnet 4.5 - Latest)
    | - claude-3-7-sonnet-20250219 (Claude 3.7 Sonnet)
    | - claude-3-5-sonnet-20241022 (Claude 3.5 Sonnet)
    | - claude-3-opus-20240229 (Claude 3 Opus)
    | - claude-3-haiku-20240307 (Claude 3 Haiku)
    |
    */

    'default_model' => env('ANTHROPIC_MODEL', 'claude-sonnet-4-5-20250929'),

    /*
    |--------------------------------------------------------------------------
    | Default Max Tokens
    |--------------------------------------------------------------------------
    |
    | Maximum number of tokens to generate
    |
    */

    'max_tokens' => env('ANTHROPIC_MAX_TOKENS', 4096),

    /*
    |--------------------------------------------------------------------------
    | API Version
    |--------------------------------------------------------------------------
    |
    | Anthropic API version header
    |
    */

    'api_version' => env('ANTHROPIC_API_VERSION', '2023-06-01'),

];
