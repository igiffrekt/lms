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

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Stripe Payment Gateway
    |--------------------------------------------------------------------------
    |
    | Stripe configuration for payment processing.
    | Google Pay and Apple Pay are automatically enabled with 'card' payment method.
    | For Apple Pay: Verify domain in Stripe Dashboard -> Settings -> Payment methods -> Apple Pay
    | For Google Pay: Automatically available in Stripe Checkout
    |
    */
    'stripe' => [
        'key' => env('STRIPE_PUBLISHABLE_KEY'),
        'secret' => env('STRIPE_SECRET_KEY'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Google OAuth (Social Login)
    |--------------------------------------------------------------------------
    |
    | Google OAuth configuration for social login.
    | Set up credentials in Google Cloud Console:
    | 1. Go to https://console.cloud.google.com/apis/credentials
    | 2. Create OAuth 2.0 Client ID (Web application)
    | 3. Add authorized redirect URI: {APP_URL}/auth/google/callback
    |
    */
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URL', '/auth/google/callback'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Facebook OAuth (Social Login)
    |--------------------------------------------------------------------------
    |
    | Facebook OAuth configuration for social login.
    | Set up credentials in Facebook Developer Portal:
    | 1. Go to https://developers.facebook.com/apps
    | 2. Create an app and add Facebook Login product
    | 3. Add valid OAuth redirect URI: {APP_URL}/auth/facebook/callback
    |
    */
    'facebook' => [
        'client_id' => env('FACEBOOK_CLIENT_ID'),
        'client_secret' => env('FACEBOOK_CLIENT_SECRET'),
        'redirect' => env('FACEBOOK_REDIRECT_URL', '/auth/facebook/callback'),
    ],

];
