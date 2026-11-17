<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Adapters\Governance;

use App\Contexts\Membership\Application\Organisational\Push\PushedCompetence;
use App\Contexts\Membership\Application\Organisational\Push\PushedPart;
use App\Contexts\Membership\Application\Organisational\Push\PushedPartKind;
use App\Contexts\Membership\Application\Organisational\Push\PushedGroup;
use App\Contexts\Membership\Application\Organisational\Push\PushedRemedy;
use App\Contexts\Membership\Application\Organisational\Push\PushedRenewalItem;
use App\Contexts\Membership\Domain\Organisational\TimePoint;
use App\Contexts\Membership\Application\Organisational\Push\RejectedPart;
use App\Contexts\Membership\Domain\Organisational\CompetenceKind;
use App\Contexts\Membership\Domain\Organisational\Instant;
use App\Contexts\Membership\Infrastructure\Organisational\DateOrdinal;

/**
 * PBDIGIT-354 S2-6a: the inbound parser of the D-257 contract v1 (`publicdigit.governance.membership-part`), JSON →
 * Membership's own PushedPart. Part of Membership's anti-corruption layer towards Governance: no Governance class is
 * used; this IS the consumer's reading of the Published Language.
 *
 * - Unidentifiable (no organisation, no part id, unknown kind) → UnidentifiablePart: nothing can be recorded.
 * - Identifiable but unreadable → RejectedPart: `unsupported-version` (schema or version), `malformed` (anything else,
 *   including a content fingerprint that does not match).
 * - The content fingerprint (contract §3, made precise here): SHA-256 over the payload WITHOUT `contentFingerprint`,
 *   as canonical JSON (object keys sorted recursively; lists keep their order; compact; slashes and Unicode
 *   unescaped), written `sha256:<64 lowercase hex>`.
 * - Dates are calendar dates (`YYYY-MM-DD`); instants are RFC 3339 in UTC (`…Z`), microseconds optional.
 * - An unknown competence kind is carried as none, so the part is not applicable (authority-not-established).
 */
final class GovernanceMembershipPartPayload
{
    public const SCHEMA = 'publicdigit.governance.membership-part';
    public const VERSION = 1;

    /** @param array<string, mixed> $payload */
    public static function parse(array $payload): PushedPart|RejectedPart
    {
        $organisation = self::text($payload['organisationId'] ?? null);
        $partId = self::text($payload['partId'] ?? null);
        $kind = is_string($payload['kind'] ?? null) ? PushedPartKind::tryFrom($payload['kind']) : null;
        if ($organisation === null || $partId === null || $kind === null) {
            throw new UnidentifiablePart('A delivered part without an organisation, a part id or a known kind cannot be recorded.');
        }
        $given = self::text($payload['contentFingerprint'] ?? null);
        $computed = self::fingerprint($payload);
        $reject = static fn (string $reason): RejectedPart => new RejectedPart($organisation, $partId, $given ?? $computed, $kind, $reason);

        if (($payload['schema'] ?? null) !== self::SCHEMA || ($payload['version'] ?? null) !== self::VERSION) {
            return $reject('unsupported-version');
        }
        if ($given === null || !hash_equals($computed, $given)) {
            return $reject('malformed');
        }
        try {
            return self::part($payload, $organisation, $partId, $kind, $given);
        } catch (\InvalidArgumentException|\UnexpectedValueException) {
            return $reject('malformed');
        }
    }

    /** @param array<string, mixed> $payload the payload; `contentFingerprint` is ignored */
    public static function fingerprint(array $payload): string
    {
        unset($payload['contentFingerprint']);

        return 'sha256:' . hash('sha256', json_encode(self::canonical($payload), JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }

    private static function canonical(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        if (array_is_list($value)) {
            return array_map(self::canonical(...), $value);
        }
        ksort($value, SORT_STRING);

        return array_map(self::canonical(...), $value);
    }

    /** @param array<string, mixed> $p */
    private static function part(array $p, string $organisation, string $partId, PushedPartKind $kind, string $fingerprint): PushedPart
    {
        $organ = self::object($p['organ'] ?? null);
        $c = self::object($p['competence'] ?? null);
        $subject = self::object($p['subject'] ?? null);
        $competence = new PushedCompetence(
            self::required($c['outcome'] ?? null),
            is_string($c['kind'] ?? null) ? CompetenceKind::tryFrom($c['kind']) : null,
            self::required($c['provision'] ?? null),
            self::required($c['provisionVersion'] ?? null),
            DateOrdinal::fromDate(self::required($c['evaluatedFor'] ?? null)),
            self::instant($c['evaluatedAt'] ?? null),
            self::required($c['fingerprint'] ?? null),
        );
        $common = [$organisation, $partId, self::required($p['resolutionId'] ?? null), DateOrdinal::fromDate(self::required($p['decisionDate'] ?? null)),
            DateOrdinal::fromDate(self::required($p['effectiveDate'] ?? null)), self::instant($p['adoptedAt'] ?? null),
            self::required($organ['organRef'] ?? null), self::required($organ['sittingRef'] ?? null), $competence];

        return match ($kind) {
            PushedPartKind::Exclusion => PushedPart::exclusion(...[...$common, self::required($subject['personRef'] ?? null), self::required($subject['periodRef'] ?? null), $fingerprint]),
            PushedPartKind::Annulment => self::annulment($common, $subject, $p['remedy'] ?? null, $fingerprint),
            PushedPartKind::Renewal => self::renewal($common, $subject, $p['group'] ?? null, $fingerprint),
        };
    }

    /** S2-6c (contract §3, §4): items in order; `until` a date or null (open-ended); the group size an integer. */
    private static function renewal(array $common, array $subject, mixed $group, string $fingerprint): PushedPart
    {
        $items = $subject['items'] ?? null;
        if (!is_array($items) || !array_is_list($items)) {
            throw new \InvalidArgumentException('renewal items are a list');
        }
        $parsed = array_map(static function (mixed $item): PushedRenewalItem {
            $item = self::object($item);
            $until = $item['until'] ?? null;

            return new PushedRenewalItem(self::required($item['personRef'] ?? null), self::required($item['periodRef'] ?? null),
                $until === null ? TimePoint::infinity() : DateOrdinal::fromDate(self::required($until)));
        }, $items);
        $g = null;
        if ($group !== null) {
            $group = self::object($group);
            if (!is_int($group['size'] ?? null)) {
                throw new \InvalidArgumentException('a group size is an integer');
            }
            $g = new PushedGroup(self::required($group['groupId'] ?? null), $group['size']);
        }

        return PushedPart::renewal(...[...$common, $fingerprint, $parsed, $g]);
    }

    /** @param list<mixed> $common @param array<string, mixed> $subject */
    private static function annulment(array $common, array $subject, mixed $remedy, string $fingerprint): PushedPart
    {
        $target = self::object($subject['target'] ?? null);
        $r = null;
        if ($remedy !== null) {
            $remedy = self::object($remedy);
            $r = new PushedRemedy(self::required($remedy['determinationRef'] ?? null), self::required($remedy['remedyPartRef'] ?? null));
        }

        $person = $target['personRef'] ?? null;
        if ($person !== null && self::text($person) === null) {
            throw new \InvalidArgumentException('a person reference is a non-empty string');
        }

        // D-262: {personRef, factRef} names exactly one fact; PushedPart refuses a person reference without a fact reference
        return PushedPart::annulment(...[...$common, self::text($target['partId'] ?? null), self::text($target['factRef'] ?? null), $r, $fingerprint],
            targetPersonRef: self::text($person));
    }

    /** @return array<string, mixed> */
    private static function object(mixed $value): array
    {
        if (!is_array($value) || ($value !== [] && array_is_list($value))) {
            throw new \InvalidArgumentException('an object is required');
        }

        return $value;
    }

    private static function text(mixed $value): ?string
    {
        return is_string($value) && trim($value) !== '' ? $value : null;
    }

    private static function required(mixed $value): string
    {
        return self::text($value) ?? throw new \InvalidArgumentException('a non-empty string is required');
    }

    /** RFC 3339 in UTC: `YYYY-MM-DDTHH:MM:SS[.ffffff]Z` → microseconds since the epoch */
    private static function instant(mixed $value): Instant
    {
        if (!is_string($value) || preg_match('/\A(\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2})(?:\.(\d{1,6}))?Z\z/', $value, $m) !== 1) {
            throw new \InvalidArgumentException('an RFC 3339 UTC instant is required');
        }
        $at = \DateTimeImmutable::createFromFormat('!Y-m-d\TH:i:s', $m[1], new \DateTimeZone('UTC'));
        if ($at === false || $at->format('Y-m-d\TH:i:s') !== $m[1]) {
            throw new \InvalidArgumentException('not a real instant');
        }

        return Instant::of($at->getTimestamp() * 1_000_000 + (int) str_pad($m[2] ?? '', 6, '0'));
    }
}
