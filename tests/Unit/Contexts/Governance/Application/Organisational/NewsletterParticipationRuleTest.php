<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\BoundaryReading;
use App\Contexts\Governance\Application\Organisational\KnowledgeBoundaryQuery;
use App\Contexts\Governance\Application\Organisational\NewsletterParticipationRule;
use App\Contexts\Governance\Application\Organisational\ParticipationRuleAsAt;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceKnowledge;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\ParticipationRuleAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\ParticipationVerdict;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-447 G-1b (plan Rev 2.8 §4 G-1b, §4a, §8a; D-551 Q-G1-2 (a), Q-G1-5 (c), Q-G1-7 (a); D-552 GO-3): the
 * Newsletter participation entry `NewsletterParticipationRule::forDay(TenantId, int $day)`, delegating to K-7
 * (`ParticipationRuleAsAt`), and D-368's F5 (an explicit verdict; the day kept in a refusal) and F6 (D-161's labels,
 * their mapping to Membership's facts, belonging/scope is the consumer's).
 * Database-free: vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance
 */
final class NewsletterParticipationRuleTest extends TestCase
{
    /** @var list<string> organisations asked, in order */
    private array $asked = [];

    private static function a(): TenantId
    {
        return TenantId::fromString('11111111-1111-4111-8111-111111111111');
    }

    private static function b(): TenantId
    {
        return TenantId::fromString('22222222-2222-4222-8222-222222222222');
    }

    /** @param array<string, BoundaryReading> $readings per organisation */
    private function entry(array $readings): NewsletterParticipationRule
    {
        $asked = &$this->asked;
        $knowledge = new class ($readings, $asked) implements GovernanceKnowledge {
            /** @param array<string, BoundaryReading> $readings */
            public function __construct(private readonly array $readings, private array &$asked)
            {
            }

            public function closeThenRead(TenantId $organisation): BoundaryReading
            {
                $this->asked[] = $organisation->value();

                return $this->readings[$organisation->value()];
            }
        };

        return new NewsletterParticipationRule(new ParticipationRuleAsAt(new KnowledgeBoundaryQuery($knowledge)));
    }

    /** G-T3: the entry answers what K-7 answers, for the day asked, with the verdict `answered`. */
    public function test_g_t3_the_entry_answers_k7s_answer_for_the_day_with_an_explicit_verdict(): void
    {
        $answer = $this->entry([self::a()->value() => new BoundaryReading(1_000, 1_005)])->forDay(self::a(), 25);

        $this->assertSame(ParticipationVerdict::Answered, $answer->verdict);
        $this->assertTrue($answer->isAnswered());
        $this->assertNull($answer->reason);
        $this->assertSame(1_005, $answer->closedThrough);
        $this->assertSame(25, $answer->day);
        $this->assertSame('platform-default-d161', $answer->source);
        $this->assertSame('platform default (D-161)', $answer->label);
        $this->assertSame('in-force-and-not-suspended', $answer->toReceiveNewsletters);
        $this->assertSame([self::a()->value()], $this->asked, 'one close per question');
    }

    /** G-T3 (F5): a refusal states its verdict and keeps the day asked. */
    public function test_g_t3_a_refusal_states_its_verdict_and_keeps_the_day_asked(): void
    {
        $answer = $this->entry([self::a()->value() => new BoundaryReading(1_000, 999)])->forDay(self::a(), 25);

        $this->assertSame(ParticipationVerdict::Refused, $answer->verdict);
        $this->assertFalse($answer->isAnswered());
        $this->assertSame('boundary-not-closed', $answer->reason);
        $this->assertSame(999, $answer->closedThrough);
        $this->assertSame(25, $answer->day, 'F5: the day asked is kept in a refusal');
        $this->assertNull($answer->toReceiveNewsletters, 'GQ-2: never the default by absence');
    }

    /** G-T3 (F5) on K-7 itself: ParticipationRuleAsAt keeps the day in its refusal (declared inverted behaviour: it was null). */
    public function test_g_t3_k7_keeps_the_day_in_its_own_refusal(): void
    {
        $knowledge = new class () implements GovernanceKnowledge {
            public function closeThenRead(TenantId $organisation): BoundaryReading
            {
                return new BoundaryReading(1_000, null);
            }
        };

        $answer = (new ParticipationRuleAsAt(new KnowledgeBoundaryQuery($knowledge)))->forOrganisation(self::a(), Day::of(40));

        $this->assertSame(ParticipationVerdict::Refused, $answer->verdict);
        $this->assertSame(40, $answer->day);
        $this->assertNull($answer->closedThrough);
    }

    /**
     * G-T2 (Q-G1-7 (a); G1P-8, G1P-9): a malformed day throws \InvalidArgumentException BEFORE any read, with no
     * input value in the message.
     *
     * @return iterable<string, array{int}>
     */
    public static function malformedDays(): iterable
    {
        yield 'negative' => [-1];
        yield 'beyond 9999-12-31' => [3_652_059];
        yield 'far beyond' => [987_654_321];
    }

    #[DataProvider('malformedDays')]
    public function test_g_t2_a_malformed_day_throws_before_any_read_without_the_value(int $day): void
    {
        $entry = $this->entry([]);
        try {
            $entry->forDay(self::a(), $day);
            $this->fail('expected \InvalidArgumentException');
        } catch (\InvalidArgumentException $e) {
            $this->assertStringNotContainsString((string) $day, $e->getMessage(), 'value-free message');
            $this->assertSame('The day is outside the Governance day range.', $e->getMessage(),
                "G1bR-6: the entry's own check, not Day::of's");
        }
        $this->assertSame([], $this->asked, 'no read before the input check');
    }

    /** G-T2: the boundary days 0 and 3 652 058 (9999-12-31) are well formed. */
    public function test_g_t2_the_first_and_last_governance_days_are_well_formed(): void
    {
        $entry = $this->entry([self::a()->value() => new BoundaryReading(1_000, 1_005)]);

        $this->assertSame(0, $entry->forDay(self::a(), 0)->day);
        $this->assertSame(3_652_058, $entry->forDay(self::a(), 3_652_058)->day);
    }

    /** G-T6 (Rule 9; G1P-15): K-7's answer and refusal are per tenant — each organisation's own boundary. */
    public function test_g_t6_the_answer_and_the_refusal_are_per_tenant(): void
    {
        $entry = $this->entry([
            self::a()->value() => new BoundaryReading(1_000, 1_005),
            self::b()->value() => new BoundaryReading(2_000, 1_999),
        ]);

        $a = $entry->forDay(self::a(), 25);
        $b = $entry->forDay(self::b(), 25);

        $this->assertSame([ParticipationVerdict::Answered, 1_005], [$a->verdict, $a->closedThrough]);
        $this->assertSame([ParticipationVerdict::Refused, 1_999, 'boundary-not-closed'], [$b->verdict, $b->closedThrough, $b->reason]);
        $this->assertSame([self::a()->value(), self::b()->value()], $this->asked, 'each question closes its own organisation');
    }

    /** G-T4 (F6; Q-G1-2 (a); G1P-7): D-161's labels; the documented mapping; belonging/scope is the consumer's. */
    public function test_g_t4_labels_mapping_and_the_belonging_statement_are_documented(): void
    {
        $doc = (string) (new \ReflectionClass(ParticipationRuleAnswer::class))->getDocComment();

        $this->assertStringContainsString('in-force-and-not-suspended', $doc);
        $this->assertStringContainsString('belonging', $doc);
        $this->assertStringContainsString('InForceUnrestricted', $doc, 'F6: the mapping to the consumer-computed vocabulary');
        $this->assertStringContainsString('K-4', $doc, 'F6: belonging/scope is applied by the consumer through K-4');
        $this->assertMatchesRegularExpression('/standing only/i', $doc);
        $this->assertStringNotContainsString('history-not-kept', $doc, 'F7: that refusal cannot occur');
        $this->assertMatchesRegularExpression("/`belonging` = [^\n]*Organisation's belonging/", $doc,
            "G1bR-1 (CH-32): belonging is Organisation's fact (K-4/T-2), not a Membership fact");
        $this->assertStringContainsString('T-2', $doc, 'G1bR-1: the belonging fact travels through K-4/T-2');
    }

    /** G1bR-5: the entry's last day is GovernanceDays' last day (the constant is private there, copied in the entry). */
    public function test_g1br5_the_entry_range_equals_the_governance_days_range(): void
    {
        $this->assertSame([9999, 12, 31], GovernanceDays::dateOf(3_652_058));
        try {
            GovernanceDays::dateOf(3_652_059);
            $this->fail('GovernanceDays must reject 3 652 059');
        } catch (\InvalidArgumentException) {
        }
        $this->assertSame(3_652_058, $this->entry([self::a()->value() => new BoundaryReading(1_000, 1_005)])->forDay(self::a(), 3_652_058)->day);
    }

    /** F5/X-2: the published factories take primitives; an unknown standing is a programming error. */
    public function test_the_factories_take_primitives_and_validate_the_standings(): void
    {
        $signature = static fn (string $method): array => array_map(
            static fn (\ReflectionParameter $p): string => $p->getName() . ':' . $p->getType(),
            (new \ReflectionMethod(ParticipationRuleAnswer::class, $method))->getParameters(),
        );
        $this->assertSame(['closedThrough:int', 'day:int', 'source:string', 'label:string', 'toReceiveNewsletters:string', 'toPost:string', 'toRead:string'],
            $signature('answered'), 'X-2/RC-8: primitives only; names match the properties');
        $this->assertSame(['closedThrough:?int', 'day:int', 'reason:string'], $signature('refused'), 'F5: the day asked is part of a refusal');

        $answer = ParticipationRuleAnswer::answered(7, 3, 'src', 'label', 'in-force-and-not-suspended', 'in-force-and-not-suspended', 'belonging');
        $this->assertSame([ParticipationVerdict::Answered, 3, 'belonging'], [$answer->verdict, $answer->day, $answer->toRead]);

        $refused = ParticipationRuleAnswer::refused(null, 3, 'boundary-not-closed');
        $this->assertSame([ParticipationVerdict::Refused, 3, null], [$refused->verdict, $refused->day, $refused->closedThrough]);

        $this->expectException(\InvalidArgumentException::class);
        ParticipationRuleAnswer::answered(7, 3, 'src', 'label', 'members-in-good-standing', 'in-force-and-not-suspended', 'belonging');
    }
}
