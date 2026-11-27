<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-420 GB-1 (D-431 G-1, G-2; D-148, D-101): a founding document — the statutes, or the competent body's decision
 * naming the registrar — as filed in the organisation's OWN records. Filing establishes only that the document exists
 * (D-148): it creates no authority.
 *
 * - `ref`: how Governance records cite it (e.g. `doc:statutes-v3`); 1 to 128 non-space characters;
 * - `mediaType`: a lowercase `type/subtype` (shape only; no accepted decision restricts the types);
 * - `bytes`: 1 byte to 5 MB, the synthetic-pilot limit (D-431 G-1);
 * - `fingerprint`: computed from the bytes (D-398 TD-1), never supplied.
 */
final readonly class FoundingDocument
{
    public const MAX_BYTES = 5_242_880;
    // review GB1-2: the same rules as the database's CHECKs. `D` (dollar-end-only): PHP's `$` would otherwise also match
    // before a final "\n", PostgreSQL's does not; `u`: the reference is UTF-8 and {1,128} counts characters, like `text`.
    private const REF = '/^\S{1,128}$/uD';
    private const MEDIA_TYPE = '#^[a-z0-9][a-z0-9!\#$&^_.+-]{0,126}/[a-z0-9][a-z0-9!\#$&^_.+-]{0,126}$#D';

    public DocumentFingerprint $fingerprint;

    private function __construct(public TenantId $organisation, public string $ref, public string $mediaType, public string $bytes)
    {
        // a NUL cannot be stored in `text`; invalid UTF-8 makes preg_match with /u fail (false), which is refused too
        if (str_contains($ref, "\0") || preg_match(self::REF, $ref) !== 1) {
            throw new \InvalidArgumentException('A document reference is 1 to 128 non-space UTF-8 characters.');
        }
        if (preg_match(self::MEDIA_TYPE, $mediaType) !== 1) {
            throw new \InvalidArgumentException('A media type is a lowercase "type/subtype", without parameters.');
        }
        if ($bytes === '' || strlen($bytes) > self::MAX_BYTES) {
            throw new \InvalidArgumentException('A founding document has 1 byte to 5 MB (5 242 880 bytes).');
        }
        $this->fingerprint = DocumentFingerprint::ofBytes($bytes);
    }

    public static function of(TenantId $organisation, string $ref, string $mediaType, string $bytes): self
    {
        return new self($organisation, $ref, $mediaType, $bytes);
    }

    public function byteLength(): int
    {
        return strlen($this->bytes);
    }
}
