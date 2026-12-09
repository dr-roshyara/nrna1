<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure;

use App\Contexts\Organisation\Application\Calendar\Ports\CalendarAuthority;
use App\Contexts\Organisation\Application\Calendar\Ports\EstablishedExistenceRepository;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationClock;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationTimeZoneRepository;
use App\Contexts\Organisation\Application\Calendar\Ports\ZoneRules;
use App\Contexts\Organisation\Infrastructure\Calendar\GovernanceFoundingRegistrarCalendarAuthority;
use App\Contexts\Organisation\Infrastructure\Calendar\OrganisationDatabaseClock;
use App\Contexts\Organisation\Infrastructure\Calendar\PhpIanaZoneRules;
use App\Contexts\Organisation\Infrastructure\Calendar\RoutedEstablishedExistenceRepository;
use App\Contexts\Organisation\Infrastructure\Calendar\RoutedOrganisationTimeZoneRepository;
use App\Contexts\Organisation\Application\People\Ports\PersonEntryGenerator;
use App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository;
use App\Contexts\Organisation\Application\People\Ports\PersonReferences;
use App\Contexts\Organisation\Infrastructure\People\IdentityPersonReferences;
use App\Contexts\Organisation\Infrastructure\People\RoutedPersonRecordRepository;
use App\Contexts\Organisation\Infrastructure\People\UuidPersonEntryGenerator;
use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\Import\Ports\PackageFingerprint;
use App\Contexts\Organisation\Infrastructure\Import\JcsPackageFingerprint;
use App\Contexts\Organisation\Infrastructure\Import\RoutedImportStore;
use App\Contexts\Organisation\Application\Import\Ports\FailureClassifier;
use App\Contexts\Organisation\Application\Import\Ports\ImportLock;
use App\Contexts\Organisation\Application\Import\Ports\ImportRunStore;
use App\Contexts\Organisation\Infrastructure\Import\PostgresSessionImportLock;
use App\Contexts\Organisation\Infrastructure\Import\RoutedImportRunStore;
use App\Contexts\Organisation\Infrastructure\Import\SqlStateFailureClassifier;
use App\Contexts\Organisation\Application\Import\PersonRecordNumberHoldings;
use App\Contexts\Organisation\Application\Import\Ports\NumberHoldings;
use App\Contexts\Organisation\Application\Import\Ports\AttestationReads;
use App\Contexts\Organisation\Infrastructure\Import\GovernanceAttestationReads;
use App\Contexts\Organisation\Application\Import\Ports\ImportRowStore;
use App\Contexts\Organisation\Infrastructure\Import\RoutedImportRowStore;
use App\Contexts\Organisation\Application\Import\Ports\AttestedMembershipRecorder;
use App\Contexts\Organisation\Infrastructure\Import\MembershipAttestedMembershipRecorder;
use App\Contexts\Organisation\Application\Audience\Ports\MembershipCoveragePort;
use App\Contexts\Organisation\Infrastructure\Audience\MembershipCoverageAdapter;
use Illuminate\Support\ServiceProvider;

/**
 * PL-13 P2 (plan Rev 2.3 §3 P2 "Bindings"): the wiring of the Organisation context (its first Infrastructure).
 *
 * - The calendar ports → the ROUTED PostgreSQL adapters (the routed organisation's own database only; D-233, D-339),
 *   PHP's IANA zone rules, and the organisation DATABASE's clock (D-418).
 * - `OrganisationCalendarQuery` (published) is not bound explicitly: the container autowires it from these bindings
 *   (review P2-10 a; the provider test proves it resolves).
 * - **S-6e (PBDIGIT-419; D-452):** `CalendarAuthority` → `GovernanceFoundingRegistrarCalendarAuthority`, the ONE
 *   production authority (Governance's published FoundingRegistrarQuery; OrganisationCalendarAuthorityBindingTest).
 *   The published query autowires from Governance's own bindings. The calendar commands still have NO production caller
 *   until the page or S-6c-2b is authorised (D-452 Q-E4; OrganisationCalendarCallerTest).
 * - Development and test only (D-288), like the Governance organisational provider; production is locked.
 * - **S-3 (PBDIGIT-427; D-446):** the person-record ports → the ROUTED PostgreSQL store, Identity's IssueReference behind
 *   Organisation's own PersonReferences port (Q-S3-5), and the opaque `person:<uuid>` entry generator (S3P-13). The
 *   published `PersonContactQuery` autowires from these. The S-3 handlers have NO actor-facing caller until S-5
 *   (Q-S3-9; guarded by OrganisationPersonRecordCallerTest).
 * - **S-5 Step 3.2 (PBDIGIT-433; D-459):** the fingerprint port → `JcsPackageFingerprint`; the import store → the ROUTED
 *   PostgreSQL store. Bindings only: the S-5 handlers still have NO production caller (D-455: in-process, test-proven).
 * - **S-5 Step 3.3 (D-460):** the run lock → `PostgresSessionImportLock` (session advisory lock on the routed connection),
 *   the run history → the ROUTED store, the failure classifier → `SqlStateFailureClassifier`. Bindings only.
 * - **S-5 Step 3.4 (D-465):** the number holdings → `PersonRecordNumberHoldings` (Organisation's own person records
 *   through the routed S-3 port). A binding only; no production caller (D-455).
 * - **S-5 Step 4, slice 4.1 (D-473):** the attestation reads → `GovernanceAttestationReads`, over Governance's
 *   PUBLISHED C-1 and GB-4 (which autowire from Governance's own bindings). A binding only; no production caller (D-455).
 * - **S-5 Step 5, slice 5.1 (D-491):** the import rows (write-ahead intents and row results) → the ROUTED PostgreSQL
 *   store. A binding only; no production caller (D-455).
 * - **S-5 Step 5, slice 5.2 (D-494):** the recorder → `MembershipAttestedMembershipRecorder`, over Membership's
 *   PUBLISHED S-4 (whose handler autowires from Membership's own bindings). A binding only; no production caller (D-455).
 * - **PBDIGIT-445 K-4a.1 (D-536, D-539):** the membership-coverage port → `MembershipCoverageAdapter`, over Membership's
 *   PUBLISHED C2 `CoverageKnownAt` (which autowires from Membership's own routed bindings). A binding only; its first
 *   caller is K-4a.2's `MembersOfScopeAsAt`.
 */
final class OrganisationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(OrganisationTimeZoneRepository::class, RoutedOrganisationTimeZoneRepository::class);
        $this->app->bind(EstablishedExistenceRepository::class, RoutedEstablishedExistenceRepository::class);
        $this->app->bind(ZoneRules::class, PhpIanaZoneRules::class);
        $this->app->bind(OrganisationClock::class, OrganisationDatabaseClock::class);
        $this->app->bind(CalendarAuthority::class, GovernanceFoundingRegistrarCalendarAuthority::class);

        $this->app->bind(PersonRecordRepository::class, RoutedPersonRecordRepository::class);
        $this->app->bind(PersonReferences::class, IdentityPersonReferences::class);
        $this->app->bind(PersonEntryGenerator::class, UuidPersonEntryGenerator::class);

        $this->app->bind(PackageFingerprint::class, JcsPackageFingerprint::class);
        $this->app->bind(ImportStore::class, RoutedImportStore::class);
        $this->app->bind(ImportLock::class, PostgresSessionImportLock::class);
        $this->app->bind(ImportRunStore::class, RoutedImportRunStore::class);
        $this->app->bind(FailureClassifier::class, SqlStateFailureClassifier::class);
        $this->app->bind(NumberHoldings::class, PersonRecordNumberHoldings::class);
        $this->app->bind(AttestationReads::class, GovernanceAttestationReads::class);
        $this->app->bind(ImportRowStore::class, RoutedImportRowStore::class);
        $this->app->bind(AttestedMembershipRecorder::class, MembershipAttestedMembershipRecorder::class);

        $this->app->bind(MembershipCoveragePort::class, MembershipCoverageAdapter::class);
    }
}
