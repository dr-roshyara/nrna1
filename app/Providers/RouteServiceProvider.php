<?php

namespace App\Providers;

use App\Services\Voting\VoterSlugRouteLookup;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

/**
 * Senior Architect Note:
 * This provider handles the critical 'vslug' route model binding.
 * It differentiates between production VoterSlugs and DemoVoterSlugs dynamically,
 * validates expiration, and applies rate limiting.
 */
class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     * Used by Laravel authentication to redirect users after login.
     */
    public const HOME = '/dashboard/roles';

    /**
     * Define your route model bindings, pattern filters, etc.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        // ✅ Election binding now uses scopeBindings() in routes — no custom override needed
        $this->registerVoterSlugBinding();

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // PBDIGIT-383 S-12 (D-283): the unauthenticated Governance API v1 (routes/api/governance_v1.php) is retired.
            // Governance S3 publishes accepted read contracts (P-14). LegacyCommitteeRetiredTest guards it.

            // ============================================================
            // GOVERNANCE API ROUTES (session auth, NO Inertia rendering)
            // Registered here to bypass Inertia middleware from web.php
            // ============================================================
            Route::middleware(['web', 'auth', 'verified', 'ensure.organisation'])
                ->prefix('organisations/{organisation:slug}/api/governance')
                ->name('api.governance.')
                ->group(base_path('routes/governance-api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }


    /**
     * Register the {vslug} route model binding with support for both real and demo slugs.
     *
     * This binding:
     * 1. Detects route context (demo vs production)
     * 2. Resolves to correct model (DemoVoterSlug or VoterSlug) via VoterSlugRouteLookup: no model events
     *    during the lookup (PBDIGIT-274), only the 'tenant' scope removed, SoftDeletes kept
     * 3. Does NOT evaluate expiry: VerifyVoterSlug does, after ownership (PBDIGIT-274, plan section 7)
     * 4. Applies rate limiting to prevent slug guessing attacks
     * 5. Returns 404 for unknown, replaced or soft-deleted slugs (indistinguishable) with security logging
     */
    protected function registerVoterSlugBinding(): void
    {
        Route::bind('vslug', function (string $value) {
            // Rate limit slug lookups to prevent brute force attacks
            $this->throttleSlugLookup();

            // Determine if this is a demo route by checking current route name
            $routeName = request()->route()?->getName();
            $isDemo = $routeName && str_contains($routeName, 'demo');

            // Select appropriate model based on route context
            $modelClass = $isDemo
                ? \App\Models\DemoVoterSlug::class
                : \App\Models\VoterSlug::class;

            $voterSlug = app(VoterSlugRouteLookup::class)->find($modelClass, $value);

            if (!$voterSlug) {
                Log::warning('Invalid voting slug lookup', [
                    'slug_prefix' => substr($value, 0, 10),
                    'ip' => request()->ip(),
                    'user_id' => auth()->id(),
                    'is_demo_route' => $isDemo,
                ]);
                abort(404, 'Voting link not found.');
            }

            return $voterSlug;
        });
    }

    /**
     * Throttle slug lookup attempts to prevent brute force attacks.
     * Allows 15 attempts per 60 seconds per IP address.
     */
    private function throttleSlugLookup(): void
    {
        $key = 'slug-lookup:' . request()->ip();

        if (RateLimiter::tooManyAttempts($key, 15)) {
            Log::warning('Slug lookup rate limit exceeded', [
                'ip' => request()->ip(),
                'user_id' => auth()->id(),
            ]);
            abort(429, 'Too many attempts. Please wait.');
        }

        RateLimiter::hit($key, 60);
    }

    /**
     * Configure the rate limiters for the application.
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('governance', function (Request $request) {
            $tenantId = session('current_organisation_id', 'guest');
            return Limit::perMinute(100)->by((string) $tenantId);
        });
    }
}
