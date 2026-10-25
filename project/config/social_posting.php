<?php

return [
    'enabled' => env('SOCIAL_POSTING_ENABLED', false),

    'platforms' => [
        'facebook'  => env('SOCIAL_POST_FACEBOOK', false),
        'instagram' => env('SOCIAL_POST_INSTAGRAM', false),
        'linkedin'  => env('SOCIAL_POST_LINKEDIN', false),
        'twitter'   => env('SOCIAL_POST_TWITTER', false),
    ],

    'facebook' => [
        'page_id'      => env('FACEBOOK_PAGE_ID'),
        'access_token' => env('FACEBOOK_PAGE_ACCESS_TOKEN'),
        'graph_version'=> env('FACEBOOK_GRAPH_VERSION', 'v21.0'),
    ],

    'instagram' => [
        'business_account_id' => env('INSTAGRAM_BUSINESS_ACCOUNT_ID'),
        'access_token'        => env('INSTAGRAM_ACCESS_TOKEN'),
        'graph_version'       => env('FACEBOOK_GRAPH_VERSION', 'v21.0'),
    ],

    'linkedin' => [
        'access_token'   => env('LINKEDIN_ACCESS_TOKEN'),
        'organization_id'=> env('LINKEDIN_ORGANIZATION_ID'),
        'api_version'    => env('LINKEDIN_API_VERSION', '202405'),
    ],

    'twitter' => [
        'api_key'             => env('TWITTER_API_KEY'),
        'api_secret'          => env('TWITTER_API_SECRET'),
        'access_token'        => env('TWITTER_ACCESS_TOKEN'),
        'access_token_secret' => env('TWITTER_ACCESS_TOKEN_SECRET'),
        'bearer_token'        => env('TWITTER_BEARER_TOKEN'),
        'api_version'         => env('TWITTER_API_VERSION', '2'),
    ],

    'queue' => env('SOCIAL_POSTING_QUEUE', 'default'),
];
