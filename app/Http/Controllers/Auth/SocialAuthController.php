<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

/**
 * Social Authentication Controller
 *
 * Handles OAuth-based login/registration via Google and Facebook.
 * Part of SSO preparation for future BO integration (ALA-05).
 */
class SocialAuthController extends Controller
{
    /**
     * Supported OAuth providers.
     *
     * @var array
     */
    protected $providers = ['google', 'facebook'];

    /**
     * Redirect to OAuth provider for authentication.
     *
     * @param string $provider
     * @return \Illuminate\Http\RedirectResponse
     */
    public function redirect(string $provider)
    {
        $this->validateProvider($provider);

        // Check if provider is configured
        if (!$this->isProviderConfigured($provider)) {
            return redirect()->route('login')
                ->with('error', get_phrase('Social login is not configured. Please contact administrator.'));
        }

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Handle OAuth callback from provider.
     *
     * @param string $provider
     * @return \Illuminate\Http\RedirectResponse
     */
    public function callback(string $provider)
    {
        $this->validateProvider($provider);

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            Log::warning('Social login failed', [
                'provider' => $provider,
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('login')
                ->with('error', get_phrase('Social login failed. Please try again.'));
        }

        // Validate that we got an email (required for user lookup/creation)
        if (empty($socialUser->getEmail())) {
            return redirect()->route('login')
                ->with('error', get_phrase('Email address is required. Please allow email access in your social account settings.'));
        }

        // Find existing user by email or create new one
        $user = $this->findOrCreateUser($socialUser, $provider);

        // Check if user account is active
        if ($user->status != 1) {
            return redirect()->route('login')
                ->with('error', get_phrase('Your account is inactive. Please contact administrator.'));
        }

        // Log the user in
        Auth::login($user, true);

        Log::info('User logged in via social auth', [
            'user_id' => $user->id,
            'provider' => $provider,
        ]);

        return redirect()->intended('/dashboard');
    }

    /**
     * Find existing user by email or create a new one.
     *
     * @param \Laravel\Socialite\Contracts\User $socialUser
     * @param string $provider
     * @return \App\Models\User
     */
    protected function findOrCreateUser($socialUser, string $provider): User
    {
        $user = User::where('email', $socialUser->getEmail())->first();

        if ($user) {
            // Existing user - update social provider info if needed
            // Could store provider_id for future use, but not required for basic SSO
            return $user;
        }

        // Create new user
        $user = User::create([
            'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? 'User',
            'email' => $socialUser->getEmail(),
            'password' => bcrypt(Str::random(32)), // Random password - user uses social login
            'role' => 'student', // Default role for social signups
            'status' => 1, // Active by default
            'email_verified_at' => now(), // Social accounts have verified emails
        ]);

        Log::info('New user created via social auth', [
            'user_id' => $user->id,
            'email' => $user->email,
            'provider' => $provider,
        ]);

        return $user;
    }

    /**
     * Validate that the provider is supported.
     *
     * @param string $provider
     * @return void
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException
     */
    protected function validateProvider(string $provider): void
    {
        if (!in_array($provider, $this->providers)) {
            abort(404);
        }
    }

    /**
     * Check if a provider has been configured with credentials.
     *
     * @param string $provider
     * @return bool
     */
    protected function isProviderConfigured(string $provider): bool
    {
        $clientId = config("services.{$provider}.client_id");
        $clientSecret = config("services.{$provider}.client_secret");

        return !empty($clientId) && !empty($clientSecret);
    }
}
