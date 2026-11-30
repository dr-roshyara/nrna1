<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Infrastructure;

use App\Contexts\Governance\Application\Organisational\BoundaryReading;
use App\Contexts\Governance\Application\Organisational\FoundingRegistrarQuery;
use App\Contexts\Governance\Application\Organisational\KnowledgeBoundaryQuery;
use App\Contexts\Governance\Application\Organisational\Ports\FiledDocuments;
use App\Contexts\Governance\Application\Organisational\Ports\FoundingRegistrarRepository;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceKnowledge;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\FoundingRegistrar;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Organisation\Application\Calendar\Ports\CalendarAct;
use App\Contexts\Organisation\Application\Calendar\Ports\ZoneRules;
use App\Contexts\Organisation\Application\Calendar\Ports\ZoneRulesUnusable;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Organisation\Domain\Calendar\ZoneId;
use App\Contexts\Organisation\Infrastructure\Calendar\GovernanceFoundingRegistrarCalendarAuthority;
use App\Contexts\Organisation\Infrastructure\Calendar\PhpIanaZoneRules;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Organisation\Calendar\CalendarFixtures as F;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\SpyLogger;

/**
 * S-6e (PBDIGIT-419; D-433 Q-1, Q-6; D-452 Q-E1 … Q-E3, D-S2; plan Rev 2.1 §5.3, §5.4, §7.2): Organisation's ONE
 * production CalendarAuthority. R (the ActorId value) is the Governance PersonRef; the authority day is the calendar
 * date of the handler's instant in Etc/GMT+12 (UTC−12), computed only through ZoneRules (the named exception of
 * D-452 Q-E2), then a Governance day; Governance's published FoundingRegistrarQuery answers. Failures propagate.
 */
final class GovernanceFoundingRegistrarCalendarAuthorityTest extends TestCase
{
    private const REGISTRAR = 'R-registrar-0123456789abcdef';

    /** @var list<string> organisations Governance was asked about */
    private array $asked = [];

    private ?\Throwable $registrarFailure = null;

    private ZoneRules $zones;

    protected function setUp(): void
    {
        $this->zones = new PhpIanaZoneRules(new SpyLogger());
    }

    private function query(): FoundingRegistrarQuery
    {
        $asked = &$this->asked;
        $test = $this;
        $knowledge = new class implements GovernanceKnowledge {
            public function closeThenRead(TenantId $organisation): BoundaryReading
            {
                return new BoundaryReading(1_000, 1_005);
            }
        };
        $registrars = new class ($asked, $test) implements FoundingRegistrarRepository {
            /** @param list<string> $asked */
            public function __construct(private array &$asked, private GovernanceFoundingRegistrarCalendarAuthorityTest $test)
            {
            }

            public function findFoundingRegistrar(TenantId $organisation): ?FoundingRegistrar
            {
                $this->asked[] = $organisation->value();
                $this->test->maybeFail();

                // organisation A's registrar commences on 2026-01-10 (a civil date, no zone: D-148)
                return $organisation->value() === F::ORG_A
                    ? FoundingRegistrar::recordFromEvidence($organisation, PositionId::fromString('registrar-office'),
                        PersonRef::fromString('R-registrar-0123456789abcdef'), Day::of(GovernanceDays::dayOf(2026, 1, 10)), 'statutes', 'naming')
                    : null;
            }
        };
        $filed = new class implements FiledDocuments {
            public function isFiled(TenantId $organisation, string $documentRef): bool
            {
                return true;
            }
        };

        return new FoundingRegistrarQuery(new KnowledgeBoundaryQuery($knowledge), $registrars, $filed);
    }

    public function maybeFail(): void
    {
        if ($this->registrarFailure !== null) {
            throw $this->registrarFailure;
        }
    }

    private function authority(): GovernanceFoundingRegistrarCalendarAuthority
    {
        return new GovernanceFoundingRegistrarCalendarAuthority($this->query(), $this->zones);
    }

    private function may(string $isoUtc, string $actor = self::REGISTRAR, CalendarAct $act = CalendarAct::EstablishTimeZone, ?TenantId $org = null): bool
    {
        return $this->authority()->mayRecord($org ?? F::orgA(), ActorId::fromString($actor), $act, F::at($isoUtc));
    }

    public function test_the_registrar_is_authorised_once_the_utc_minus_12_date_reaches_commencement(): void
    {
        $this->assertTrue($this->may('2026-01-10T12:00:00Z'), 'UTC−12 date = 2026-01-10 = commencement');
        $this->assertTrue($this->may('2026-03-01T00:00:00Z'));
    }

    public function test_one_second_earlier_the_utc_minus_12_date_is_the_day_before_and_the_act_is_refused(): void
    {
        $this->assertFalse($this->may('2026-01-10T11:59:59Z'), 'UTC−12 date = 2026-01-09: before commencement somewhere on Earth');
    }

    public function test_the_refusal_window_after_local_commencement_in_utc_plus_14_is_26_hours(): void
    {
        // 2026-01-10 00:00 in Pacific/Kiritimati (UTC+14) is 2026-01-09T10:00:00Z: commencement has begun there
        $localStart = F::micros('2026-01-09T10:00:00Z');
        $this->assertFalse($this->may('2026-01-09T10:00:00Z'));
        $this->assertFalse($this->may('2026-01-10T11:59:59Z'));
        $this->assertTrue($this->may('2026-01-10T12:00:00Z'));
        $this->assertSame(26 * 3600 * 1_000_000, F::micros('2026-01-10T12:00:00Z') - $localStart, 'D-452 Q-E2: the accepted delay is at most 26 hours');
    }

    public function test_another_person_is_refused(): void
    {
        $this->assertFalse($this->may('2026-03-01T00:00:00Z', 'R-someone-else'));
    }

    /** @return iterable<string, array{CalendarAct}> */
    public static function bothActs(): iterable
    {
        yield 'establish time zone' => [CalendarAct::EstablishTimeZone];
        yield 'record established existence' => [CalendarAct::RecordEstablishedExistence];
    }

    #[DataProvider('bothActs')]
    public function test_both_calendar_acts_are_answered_by_the_same_rule_and_the_same_day(CalendarAct $act): void
    {
        $this->assertTrue($this->may('2026-01-10T12:00:00Z', act: $act), 'D-452 Q-E3 (a), D-381');
        $this->assertFalse($this->may('2026-01-10T11:59:59Z', act: $act), 'the same UTC−12 rule for both acts (D-452 Q-E2)');
        $this->assertFalse($this->may('2026-01-10T12:00:00Z', 'R-someone-else', $act));
    }

    /**
     * S6EI-2 (D-453): the adapter answers ONLY the two decided acts (D-381; D-452 Q-E3). The enum is pinned here, so a
     * third CalendarAct cannot be added without revisiting this authority; and the adapter matches its acts
     * exhaustively, so an unhandled act fails closed (an \UnhandledMatchError propagates) instead of being authorised.
     */
    public function test_the_calendar_acts_are_exactly_the_two_decided_acts(): void
    {
        $this->assertSame([CalendarAct::EstablishTimeZone, CalendarAct::RecordEstablishedExistence], CalendarAct::cases(),
            'a new CalendarAct needs its own authority decision before this adapter may answer it (D-381, D-452 Q-E3)');
    }

    public function test_the_adapter_matches_its_acts_exhaustively(): void
    {
        $code = (string) file_get_contents(dirname(__DIR__, 6) . '/app/Contexts/Organisation/Infrastructure/Calendar/GovernanceFoundingRegistrarCalendarAuthority.php');

        $this->assertMatchesRegularExpression('/match\s*\(\s*\$act\s*\)\s*\{\s*CalendarAct::EstablishTimeZone\s*,\s*CalendarAct::RecordEstablishedExistence\s*=>/', $code,
            'S6EI-2: the decided acts are named explicitly; there is no default arm');
        $this->assertDoesNotMatchRegularExpression('/\bdefault\s*=>/', $code);
    }

    public function test_the_same_tenant_is_asked_and_the_registrar_of_a_is_refused_for_b(): void
    {
        $this->assertFalse($this->may('2026-03-01T00:00:00Z', org: F::orgB()));
        $this->assertSame([F::ORG_B], $this->asked, 'only the organisation of the act is asked');
    }

    public function test_the_day_comes_only_from_zone_rules_called_once_with_etc_gmt_plus_12_and_the_handlers_instant(): void
    {
        $spy = new class implements ZoneRules {
            /** @var list<array{string, int}> */
            public array $calls = [];

            public function isKnown(ZoneId $zone): bool
            {
                return true;
            }

            public function localDateOf(ZoneId $zone, Instant $instant): CalendarDate
            {
                $this->calls[] = [$zone->value(), $instant->epochMicros()];

                return CalendarDate::of(2030, 1, 1);   // sentinel: this date alone must decide the day
            }
        };
        $this->zones = $spy;

        // an instant long before commencement: only the sentinel date (after commencement) can make this true
        $this->assertTrue($this->may('2020-01-01T00:00:00Z'));
        $this->assertSame([['Etc/GMT+12', F::micros('2020-01-01T00:00:00Z')]], $spy->calls);
    }

    /** @return iterable<string, array{\Throwable}> */
    public static function operationalAndIntegrityFailures(): iterable
    {
        yield 'store failure (D-S2 (a))' => [new \RuntimeException('store down')];
        yield 'tenant mismatch (D-S2 (b))' => [new NotTheRoutedOrganisation('not the routed organisation')];
    }

    #[DataProvider('operationalAndIntegrityFailures')]
    public function test_failures_from_governance_propagate_and_never_become_an_answer(\Throwable $failure): void
    {
        $this->registrarFailure = $failure;
        $this->expectExceptionObject($failure);
        $this->may('2026-03-01T00:00:00Z');
    }

    public function test_unusable_zone_rules_propagate_and_never_become_an_answer(): void
    {
        $this->zones = new class implements ZoneRules {
            public function isKnown(ZoneId $zone): bool
            {
                return false;
            }

            public function localDateOf(ZoneId $zone, Instant $instant): CalendarDate
            {
                throw new ZoneRulesUnusable('zone no longer known');
            }
        };

        $this->expectException(ZoneRulesUnusable::class);
        $this->may('2026-03-01T00:00:00Z');
    }

    /** @return iterable<string, array{string}> */
    public static function refusedPersonRefs(): iterable
    {
        yield 'empty' => [''];
        yield 'spaces' => ['   '];
    }

    #[DataProvider('refusedPersonRefs')]
    public function test_row_5_is_unreachable_an_actor_id_refuses_what_a_person_ref_refuses(string $value): void
    {
        $this->expectException(\DomainException::class);   // ActorId refuses first; the adapter can never pass it on
        ActorId::fromString($value);
    }
}
