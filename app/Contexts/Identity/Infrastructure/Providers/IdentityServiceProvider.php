<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Infrastructure\Providers;

use App\Contexts\Identity\Application\Ports\AccountDirectory;
use App\Contexts\Identity\Application\Ports\BootstrapClaimsPermitted;
use App\Contexts\Identity\Application\Ports\BootstrapClaimStore;
use App\Contexts\Identity\Infrastructure\EnvironmentBootstrapClaimsPermitted;
use App\Contexts\Identity\Application\Ports\ContextPersonRefs;
use App\Contexts\Identity\Application\Ports\CurrentAccount;
use App\Contexts\Identity\Application\Ports\ClaimCodes;
use App\Contexts\Identity\Application\Ports\ClaimStore;
use App\Contexts\Identity\Application\Ports\IssuedReferences;
use App\Contexts\Identity\Application\Ports\RequestTime;
use App\Contexts\Identity\Application\Ports\RedemptionThrottle;
use App\Contexts\Identity\Application\Ports\SessionActorRefs;
use App\Contexts\Identity\Infrastructure\LaravelCurrentAccount;
use App\Contexts\Identity\Infrastructure\Outbox\BindingRefusedHydrator;
use App\Contexts\Identity\Infrastructure\Outbox\ClaimRedeemedHydrator;
use App\Contexts\Identity\Infrastructure\PostgresRedemptionThrottle;
use App\Contexts\Shared\Infrastructure\Outbox\EventHydratorRegistry;
use App\Contexts\Identity\Application\Ports\OrganisationBindings;
use App\Contexts\Identity\Infrastructure\PostgresOrganisationBindings;
use App\Contexts\Identity\Infrastructure\R1SessionActorRefs;
use App\Contexts\Identity\Infrastructure\PostgresClaims;
use App\Contexts\Identity\Infrastructure\PostgresIssuedReferences;
use App\Contexts\Identity\Infrastructure\RandomClaimCodes;
use App\Contexts\Identity\Infrastructure\SystemRequestTime;
use App\Contexts\Identity\Infrastructure\PostgresAccountDirectory;
use App\Contexts\Identity\Infrastructure\PostgresContextPersonRefs;
use App\Contexts\Identity\Infrastructure\Http\RedemptionEntryPermitted;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

/**
 * Identity's ports (D-225 IG-1 … IG-3; bound in PBDIGIT-346 G-4f, deferred from G-0). The CENTRAL (default)
 * connection: Identity is central (D-222: Laravel's default connection stays central).
 */
final class IdentityServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CurrentAccount::class, static fn (): LaravelCurrentAccount => new LaravelCurrentAccount(Auth::guard()));
        $this->app->bind(AccountDirectory::class, static fn (): PostgresAccountDirectory => new PostgresAccountDirectory(DB::connection()));
        $this->app->bind(ContextPersonRefs::class, static fn (): PostgresContextPersonRefs => new PostgresContextPersonRefs(DB::connection()));
        // PBDIGIT-349 I-1 (I-TDD-02 §4; P-I2 = L1)
        $this->app->bind(IssuedReferences::class, static fn (): PostgresIssuedReferences => new PostgresIssuedReferences(DB::connection()));
        // PBDIGIT-349 I-2 (I-TDD-02 §6.2, §10.1). Since I-4 (D-363 (1)) the session's own R comes from R-1
        // (R1SessionActorRefs → ActingRef → BindingResolution), replacing NoActingRefYet. A reference authorises
        // nothing: every claim operation still checks Governance's manage-claims evidence.
        $this->app->bind(ClaimStore::class, static fn (): PostgresClaims => new PostgresClaims(DB::connection()));
        $this->app->bind(ClaimCodes::class, RandomClaimCodes::class);
        // PBDIGIT-419 S-6a (I-6, D-429 DD-5 (1)): the bootstrap claim. The store is the same PostgresClaims (one lock
        // protocol for every claim kind, INV-CLM-6); the production lock is never permissive in `production`.
        $this->app->bind(BootstrapClaimStore::class, static fn (): PostgresClaims => new PostgresClaims(DB::connection()));
        $this->app->bind(BootstrapClaimsPermitted::class, static fn ($app): EnvironmentBootstrapClaimsPermitted => new EnvironmentBootstrapClaimsPermitted(
            (string) $app->environment(), (bool) config('identity.bootstrap_claims.enabled')));
        $this->app->bind(RequestTime::class, SystemRequestTime::class);
        $this->app->bind(SessionActorRefs::class, R1SessionActorRefs::class);
        // PBDIGIT-349 I-4 (I-TDD-02 §7, §18; D-363 (2)): Identity's read of its own bindings, incl. merged Persons
        $this->app->bind(OrganisationBindings::class, static fn (): PostgresOrganisationBindings => new PostgresOrganisationBindings(DB::connection()));
        // PBDIGIT-349 I-3 (I-TDD-02 §14, INV-ID-9). Limits from config/identity.php (values [TU], to be confirmed).
        $this->app->bind(RedemptionThrottle::class, static fn (): PostgresRedemptionThrottle => new PostgresRedemptionThrottle(DB::connection(),
            (int) config('identity.redemption_throttle.per_code'), (int) config('identity.redemption_throttle.per_client'),
            (int) config('identity.redemption_throttle.window_seconds'), self::throttleSecret()));
        // PBDIGIT-419 S-6d (D-244, D-327): the redemption page's lock, read per request (environment and switch)
        $this->app->bind(RedemptionEntryPermitted::class, static fn ($app): RedemptionEntryPermitted => new RedemptionEntryPermitted(
            (string) $app->environment(), (bool) config('identity.redemption_entry.enabled')));
    }

    /**
     * Review R-2: the client-key HMAC secret. The dedicated setting if present, else derived from APP_KEY (a separate,
     * purpose-bound key: HMAC of a fixed label under APP_KEY, so APP_KEY itself is never used directly). Empty if
     * neither exists: the throttle then refuses every redemption (fail closed).
     */
    private static function throttleSecret(): string
    {
        $dedicated = (string) config('identity.redemption_throttle.client_key_secret');
        if ($dedicated !== '') {
            return $dedicated;
        }
        $appKey = (string) config('app.key');

        return $appKey === '' ? '' : hash_hmac('sha256', 'pbdigit349-identity-redemption-throttle-client-key', $appKey);
    }

    public function boot(): void
    {
        // PBDIGIT-349 I-3: the published events Identity writes to its own outbox, identity_outbox_events (C-I3, C-I6)
        $registry = $this->app->make(EventHydratorRegistry::class);
        $registry->register(new ClaimRedeemedHydrator());
        $registry->register(new BindingRefusedHydrator());
        // PBDIGIT-419 S-6d (plan §15.4): the claim-redemption page (closed outside local / testing, and off by default)
        $this->loadRoutesFrom(dirname(__DIR__) . '/Http/routes.php');
    }
}
