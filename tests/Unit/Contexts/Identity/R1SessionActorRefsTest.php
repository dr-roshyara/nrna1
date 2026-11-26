<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Identity;

use App\Contexts\Identity\Application\ActingRef;
use App\Contexts\Identity\Application\AuthorityEvidence;
use App\Contexts\Identity\Application\AuthorityEvidenceCheck;
use App\Contexts\Identity\Application\BindingResolution;
use App\Contexts\Identity\Application\ClaimOutcome;
use App\Contexts\Identity\Application\ClaimRefusal;
use App\Contexts\Identity\Application\IdentityUnavailable;
use App\Contexts\Identity\Application\IssueClaim;
use App\Contexts\Identity\Application\IssueClaimCommand;
use App\Contexts\Identity\Application\Ports\AccountDirectory;
use App\Contexts\Identity\Application\Ports\ClaimCodes;
use App\Contexts\Identity\Application\Ports\ClaimStore;
use App\Contexts\Identity\Application\Ports\CurrentAccount;
use App\Contexts\Identity\Application\Ports\IssuedReferences;
use App\Contexts\Identity\Application\Ports\OrganisationBindings;
use App\Contexts\Identity\Application\Ports\RequestTime;
use App\Contexts\Identity\Application\RedemptionOutcome;
use App\Contexts\Identity\Application\ReplaceClaim;
use App\Contexts\Identity\Application\ReplaceClaimCommand;
use App\Contexts\Identity\Application\RevokeClaim;
use App\Contexts\Identity\Application\RevokeClaimCommand;
use App\Contexts\Identity\Domain\AccountId;
use App\Contexts\Identity\Domain\ClaimCode;
use App\Contexts\Identity\Domain\ClaimWindow;
use App\Contexts\Identity\Domain\LocalEntryRef;
use App\Contexts\Identity\Domain\OrganisationPersonRef;
use App\Contexts\Identity\Domain\PersonId;
use App\Contexts\Identity\Infrastructure\R1SessionActorRefs;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-349 I-4 step 3 (D-363 (1), Decision 1 A): R-1 answers the existing I-2 port `SessionActorRefs` (one R-1,
 * no second mechanism). Bound → R; NotBound, Ambiguous, NotSignedIn, AccountNotActive → null (the claim operation
 * refuses as NotActing); Unavailable → IdentityUnavailable. A binding NEVER authorises a claim operation by itself:
 * issue, replace and revoke still need valid Governance `manage-claims` evidence (AuthorityEvidenceCheck).
 * Database-free: vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Identity
 */
final class R1SessionActorRefsTest extends TestCase
{
    private const ACCOUNT = '5f0c3a9e-1d2b-4c6e-8a7f-9b1e2d3c4a5b';
    private const PERSON = '7a1b2c3d-4e5f-4a6b-8c7d-9e0f1a2b3c4d';
    private const O = '11111111-1111-4111-8111-111111111111';
    private const R = '0123456789abcdef0123456789abcdef';
    private const OTHER = 'fedcba9876543210fedcba9876543210';
    private const SUBJECT_REF = 'bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb';
    private const CLAIM = '22222222-2222-4222-8222-222222222222';   // well-formed, so the refusal comes from the evidence

    /** @param list<string> $refs */
    private static function actors(?string $account, ?string $person, array $refs, bool $bindingsDown = false): R1SessionActorRefs
    {
        $current = new class ($account) implements CurrentAccount {
            public function __construct(private ?string $a)
            {
            }

            public function accountId(): ?AccountId
            {
                return $this->a === null ? null : AccountId::fromString($this->a);
            }
        };
        $accounts = new class ($person) implements AccountDirectory {
            public function __construct(private ?string $p)
            {
            }

            public function activePersonOf(AccountId $account): ?PersonId
            {
                return $this->p === null ? null : PersonId::fromString($this->p);
            }
        };
        $bindings = new class ($refs, $bindingsDown) implements OrganisationBindings {
            /** @param list<string> $refs */
            public function __construct(private array $refs, private bool $down)
            {
            }

            public function refsOf(PersonId $person, TenantId $organisation): array
            {
                if ($this->down) {
                    throw new IdentityUnavailable('bindings down');
                }

                return array_map(static fn (string $r): OrganisationPersonRef => OrganisationPersonRef::fromString($r), $this->refs);
            }

            public function organisationsOf(PersonId $person): array
            {
                return [];
            }
        };

        return new R1SessionActorRefs(new ActingRef($current, $accounts, new BindingResolution($bindings)));
    }

    private static function o(): TenantId
    {
        return TenantId::fromString(self::O);
    }

    public function test_a_bound_session_answers_the_existing_port_with_os_reference(): void
    {
        $this->assertSame(self::R, self::actors(self::ACCOUNT, self::PERSON, [self::R])->actingRef(self::o())?->value());
    }

    public function test_every_answer_without_exactly_one_reference_is_null_and_the_operation_refuses(): void
    {
        $this->assertNull(self::actors(null, self::PERSON, [self::R])->actingRef(self::o()), 'not signed in');
        $this->assertNull(self::actors(self::ACCOUNT, null, [self::R])->actingRef(self::o()), 'account not active');
        $this->assertNull(self::actors(self::ACCOUNT, self::PERSON, [])->actingRef(self::o()), 'not bound');
        $this->assertNull(self::actors(self::ACCOUNT, self::PERSON, [self::R, self::OTHER])->actingRef(self::o()), 'ambiguous: never one picked');
    }

    public function test_unavailable_bindings_throw_identity_unavailable_never_null(): void
    {
        $this->expectException(IdentityUnavailable::class);
        self::actors(self::ACCOUNT, self::PERSON, [], bindingsDown: true)->actingRef(self::o());
    }

    // --- the claim operations: a binding never bypasses Governance's manage-claims evidence -------------------------

    private static function time(): RequestTime
    {
        return new class implements RequestTime {
            public function requestStart(): \DateTimeImmutable
            {
                return new \DateTimeImmutable('2026-11-26 10:00:00');
            }

            public function currentInstant(): \DateTimeImmutable
            {
                return new \DateTimeImmutable('2026-11-26 10:00:02');
            }
        };
    }

    /** A store that records whether any claim was written. */
    private static function store(): ClaimStore
    {
        return new class implements ClaimStore {
            /** @var list<string> */
            public array $writes = [];

            public function issue(TenantId $organisation, OrganisationPersonRef $ref, string $issuanceId, ClaimCode $code, ClaimWindow $window, string $authorityRequestId): ClaimOutcome
            {
                $this->writes[] = 'issue';

                return ClaimOutcome::alreadyIssued('c-1');
            }

            public function replace(TenantId $organisation, string $oldClaimId, string $newIssuanceId, ClaimCode $code, ClaimWindow $window, string $authorityRequestId): ClaimOutcome
            {
                $this->writes[] = 'replace';

                return ClaimOutcome::alreadyIssued('c-2');
            }

            public function revoke(TenantId $organisation, string $claimId, string $authorityRequestId): ClaimOutcome
            {
                $this->writes[] = 'revoke';

                return ClaimOutcome::revoked($claimId);
            }

            public function redeem(ClaimCode $code, PersonId $person): RedemptionOutcome
            {
                throw new \LogicException('not used');
            }

            public function recordRefusal(TenantId $organisation, ?string $claimId, ClaimRefusal $reason): void
            {
            }
        };
    }

    private static function references(): IssuedReferences
    {
        return new class implements IssuedReferences {
            public function issue(TenantId $organisation, LocalEntryRef $entry): OrganisationPersonRef
            {
                throw new \LogicException('not used');
            }

            public function isIssuedTo(OrganisationPersonRef $ref, TenantId $organisation): bool
            {
                return true;
            }

            public function find(TenantId $organisation, LocalEntryRef $entry): ?OrganisationPersonRef
            {
                return OrganisationPersonRef::fromString('bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb');
            }
        };
    }

    private static function codes(): ClaimCodes
    {
        return new class implements ClaimCodes {
            public function generate(): ClaimCode
            {
                return (new \App\Contexts\Identity\Infrastructure\RandomClaimCodes())->generate();
            }
        };
    }

    /** @param array<string, string> $subject */
    private static function evidence(array $subject, string $outcome = 'authorised', string $actor = self::R): AuthorityEvidence
    {
        return new AuthorityEvidence(self::o(), OrganisationPersonRef::fromString($actor), 'manage-claims', $subject, 'req-' . bin2hex(random_bytes(4)),
            $outcome, '2026-11-26', new \DateTimeImmutable('2026-11-26 10:00:01'), 'asserted', ['ruleRef' => 'art. 7']);
    }

    public function test_a_bound_officer_without_valid_manage_claims_evidence_issues_replaces_and_revokes_nothing(): void
    {
        $actors = self::actors(self::ACCOUNT, self::PERSON, [self::R]);
        $issueSubject = ['entryRef' => 'e-1', 'personRef' => self::SUBJECT_REF, 'issuanceId' => 'iss-1'];
        foreach ([
            'not authorised' => ['not-authorised', self::R, ClaimRefusal::EvidenceOutcome],
            'another actor\'s answer' => ['authorised', self::OTHER, ClaimRefusal::EvidenceActor],
        ] as $name => [$outcome, $actor, $refusal]) {
            $store = self::store();
            $issue = (new IssueClaim($actors, self::references(), $store, self::codes(), self::time(), new AuthorityEvidenceCheck()))
                ->issue(new IssueClaimCommand(self::o(), LocalEntryRef::fromString('e-1'), 'iss-1', null, self::evidence($issueSubject, $outcome, $actor)));
            $replace = (new ReplaceClaim($actors, $store, self::codes(), self::time(), new AuthorityEvidenceCheck()))
                ->replace(new ReplaceClaimCommand(self::o(), self::CLAIM, 'iss-2', null, self::evidence(['claimId' => self::CLAIM, 'newIssuanceId' => 'iss-2'], $outcome, $actor)));
            $revoke = (new RevokeClaim($actors, $store, self::time(), new AuthorityEvidenceCheck()))
                ->revoke(new RevokeClaimCommand(self::o(), self::CLAIM, self::evidence(['claimId' => self::CLAIM], $outcome, $actor)));

            $this->assertSame([$refusal, $refusal, $refusal], [$issue->refusal, $replace->refusal, $revoke->refusal], $name);
            $this->assertSame([], $store->writes, "{$name}: nothing written");
        }
    }

    public function test_with_valid_evidence_the_bound_officer_passes_the_former_placeholder(): void
    {
        $store = self::store();
        $issueSubject = ['entryRef' => 'e-1', 'personRef' => self::SUBJECT_REF, 'issuanceId' => 'iss-1'];

        (new IssueClaim(self::actors(self::ACCOUNT, self::PERSON, [self::R]), self::references(), $store, self::codes(), self::time(), new AuthorityEvidenceCheck()))
            ->issue(new IssueClaimCommand(self::o(), LocalEntryRef::fromString('e-1'), 'iss-1', null, self::evidence($issueSubject)));

        $this->assertSame(['issue'], $store->writes, 'D-363 (1): the binding plus valid evidence reaches the store');
    }

    public function test_an_unbound_session_is_refused_as_not_acting_before_any_evidence_is_read(): void
    {
        $store = self::store();
        $issueSubject = ['entryRef' => 'e-1', 'personRef' => self::SUBJECT_REF, 'issuanceId' => 'iss-1'];

        $out = (new IssueClaim(self::actors(self::ACCOUNT, self::PERSON, []), self::references(), $store, self::codes(), self::time(), new AuthorityEvidenceCheck()))
            ->issue(new IssueClaimCommand(self::o(), LocalEntryRef::fromString('e-1'), 'iss-1', null, self::evidence($issueSubject)));

        $this->assertSame(ClaimRefusal::NotActing, $out->refusal);
        $this->assertSame([], $store->writes);
    }
}
