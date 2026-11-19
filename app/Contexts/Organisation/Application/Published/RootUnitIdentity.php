<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Published;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Ramsey\Uuid\Uuid;

/**
 * PUBLISHED LANGUAGE of the Organisation context (D-280; plan D-278 §7a): the identity of an organisation's ROOT UNIT,
 * `UUID v5(NAMESPACE, lower-case organisation id)`. Owned by Organisation: consumers (Governance's interim UnitsAsAt,
 * S3-1c) derive and compare it, never generate another; Organisation S4 creates its root unit with exactly this id.
 *
 * The only Organisation code before S4 (S3-1c, D-335). It is a pure derivation: no storage, no authority, no belonging.
 */
final class RootUnitIdentity
{
    /** The fixed PublicDigit namespace for root-unit ids. Never change it: every stored root-unit reference depends on it. */
    public const NAMESPACE = '5f3e9a1c-7b2d-5e4f-8a6b-0c1d2e3f4a5b';

    public static function rootUnitId(TenantId $organisation): string
    {
        return Uuid::uuid5(self::NAMESPACE, strtolower($organisation->value()))->toString();
    }
}
