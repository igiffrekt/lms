---
phase: 04
plan: 02
subsystem: authentication
tags: [sso, oauth, socialite, google, facebook]
dependency-graph:
  requires: []
  provides: [social-login, oauth-infrastructure]
  affects: [future-bo-integration]
tech-stack:
  added: [laravel/socialite]
  patterns: [oauth-redirect-callback, find-or-create-user]
key-files:
  created:
    - app/Http/Controllers/Auth/SocialAuthController.php
  modified:
    - composer.json
    - config/services.php
    - routes/auth.php
    - resources/views/auth/login.blade.php
    - resources/views/auth/register.blade.php
    - .env.example
decisions:
  - id: sso-user-creation
    choice: Create users with role=student and verified email
    rationale: Social providers verify email, new users default to student role
  - id: sso-matching
    choice: Match existing users by email only
    rationale: Simple approach, prevents duplicate accounts
  - id: sso-button-visibility
    choice: Show buttons only when provider is configured
    rationale: Clean UX when OAuth not yet set up
metrics:
  duration: 8min
  completed: 2026-01-28
---

# Phase 04 Plan 02: SSO Preparation (Google/Facebook) Summary

**One-liner:** Laravel Socialite integration with Google/Facebook OAuth buttons on login/register pages, conditional display based on configuration.

## What Was Built

### 1. Socialite Package Integration
- Added `laravel/socialite ^5.12` to composer.json
- Package enables OAuth flows with minimal configuration

### 2. OAuth Provider Configuration
```php
// config/services.php
'google' => [
    'client_id' => env('GOOGLE_CLIENT_ID'),
    'client_secret' => env('GOOGLE_CLIENT_SECRET'),
    'redirect' => env('GOOGLE_REDIRECT_URL', '/auth/google/callback'),
],
'facebook' => [
    'client_id' => env('FACEBOOK_CLIENT_ID'),
    'client_secret' => env('FACEBOOK_CLIENT_SECRET'),
    'redirect' => env('FACEBOOK_REDIRECT_URL', '/auth/facebook/callback'),
],
```

### 3. Social Auth Controller
`app/Http/Controllers/Auth/SocialAuthController.php`:
- `redirect($provider)` - Initiates OAuth flow to provider
- `callback($provider)` - Handles OAuth callback, creates/finds user
- Provider validation (only google|facebook allowed)
- Configuration check before redirect
- Error handling with user-friendly messages

### 4. Auth Routes
```php
// routes/auth.php
Route::get('auth/{provider}', [SocialAuthController::class, 'redirect'])
    ->name('auth.social.redirect')
    ->where('provider', 'google|facebook');

Route::get('auth/{provider}/callback', [SocialAuthController::class, 'callback'])
    ->name('auth.social.callback')
    ->where('provider', 'google|facebook');
```

### 5. UI Integration
- Login page: "Or login with" section with Google/Facebook buttons
- Register page: "Or sign up with" section with same buttons
- Buttons styled with official brand colors (Google multi-color, Facebook blue)
- SVG icons for crisp rendering at any size
- Conditional display: buttons only shown when `config('services.{provider}.client_id')` is set

## Key Implementation Details

### User Matching Logic
```php
$user = User::where('email', $socialUser->getEmail())->first();

if (!$user) {
    $user = User::create([
        'name' => $socialUser->getName(),
        'email' => $socialUser->getEmail(),
        'password' => bcrypt(Str::random(32)),
        'role' => 'student',
        'status' => 1,
        'email_verified_at' => now(),
    ]);
}
```
- Existing users: Log in without modification
- New users: Created with student role, verified email, random password

### Configuration Check
```php
protected function isProviderConfigured(string $provider): bool
{
    $clientId = config("services.{$provider}.client_id");
    $clientSecret = config("services.{$provider}.client_secret");
    return !empty($clientId) && !empty($clientSecret);
}
```
- Prevents redirect to unconfigured providers
- Shows user-friendly error message

## Setup Requirements

To enable social login, admin must:

1. **Google OAuth:**
   - Go to https://console.cloud.google.com/apis/credentials
   - Create OAuth 2.0 Client ID (Web application)
   - Add authorized redirect URI: `{APP_URL}/auth/google/callback`
   - Set environment variables:
     ```
     GOOGLE_CLIENT_ID=your_client_id
     GOOGLE_CLIENT_SECRET=your_client_secret
     ```

2. **Facebook OAuth:**
   - Go to https://developers.facebook.com/apps
   - Create app and add Facebook Login product
   - Add valid OAuth redirect URI: `{APP_URL}/auth/facebook/callback`
   - Set environment variables:
     ```
     FACEBOOK_CLIENT_ID=your_app_id
     FACEBOOK_CLIENT_SECRET=your_app_secret
     ```

3. **Install Socialite:**
   ```bash
   composer install  # or composer update
   ```

## Files Created/Modified

| File | Change |
|------|--------|
| composer.json | Added laravel/socialite ^5.12 |
| config/services.php | Added google and facebook config arrays |
| .env.example | Added OAuth environment variables |
| app/Http/Controllers/Auth/SocialAuthController.php | New - OAuth handling |
| routes/auth.php | Added social auth routes |
| resources/views/auth/login.blade.php | Added social login buttons |
| resources/views/auth/register.blade.php | Added social login buttons |

## Verification Checklist

- [x] laravel/socialite in composer.json
- [x] config/services.php has google entry with GOOGLE_CLIENT_ID
- [x] config/services.php has facebook entry with FACEBOOK_CLIENT_ID
- [x] SocialAuthController has redirect() and callback() methods
- [x] Routes auth/{provider} and auth/{provider}/callback registered
- [x] Login view has social login buttons
- [x] Register view has social login buttons
- [x] Buttons link to route('auth.social.redirect', 'google')
- [x] User::where('email') pattern in callback
- [x] Auth::login() called after successful OAuth

## Deviations from Plan

None - plan executed exactly as written.

## Next Phase Readiness

Social login infrastructure is ready. When OAuth credentials are configured:
- Buttons will automatically appear on login/register pages
- Users can sign in/up with one click
- Prepares for future BO integration (single sign-on)

## Notes

- Buttons hidden until configured: Clean UX for fresh installs
- Random password for social users: They use social login, not password
- Email verified automatically: Social providers already verify email
- Logging enabled: Track social login attempts and new user creation
