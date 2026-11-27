<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure;

use App\Contexts\Organisation\Application\Calendar\Ports\EstablishedExistenceRepository;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationClock;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationTimeZoneRepository;
use App\Contexts\Organisation\Application\Calendar\Ports\ZoneRules;
use App\Contexts\Organisation\Infrastructure\Calendar\OrganisationDatabaseClock;
use App\Contexts\Organisation\Infrastructure\Calendar\PhpIanaZoneRules;
use App\Contexts\Organisation\Infrastructure\Calendar\RoutedEstablishedExistenceRepository;
use App\Contexts\Organisation\Infrastructure\Calendar\RoutedOrganisationTimeZoneRepository;
use Illuminate\Support\ServiceProvider;

/**
 * PL-13 P2 (plan Rev 2.3 §3 P2 "Bindings"): the wiring of the Organisation context (its first Infrastructure).
 *
 * - The calendar ports → the ROUTED PostgreSQL adapters (the routed organisation's own database only; D-233, D-339),
 *   PHP's IANA zone rules, and the organisation DATABASE's clock (D-418).
 * - `OrganisationCalendarQuery` (published) is not bound explicitly: the container autowires it from these bindings
 *   (review P2-10 a; the provider test proves it resolves).
 * - **`CalendarAuthority` is NOT bound** (D-376, D-416): the calendar commands cannot be wired outside tests until the
 *   calendar-recording authority (planned with S-6) is decided and built.
 * - Development and test only (D-288), like the Governance organisational provider; production is locked.
 * S-3 (the Organisation person record) adds its own bindings here later.
 */
final class OrganisationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(OrganisationTimeZoneRepository::class, RoutedOrganisationTimeZoneRepository::class);
        $this->app->bind(EstablishedExistenceRepository::class, RoutedEstablishedExistenceRepository::class);
        $this->app->bind(ZoneRules::class, PhpIanaZoneRules::class);
        $this->app->bind(OrganisationClock::class, OrganisationDatabaseClock::class);
    }
}
