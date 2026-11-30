<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Infrastructure\Import\PostgresSessionImportLock;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 3.3 (D-460; plan Rev 2.1 §6.2 key, §6.7 "O's form: the lower-case UUID string — TenantId does not
 * normalise", S5V-11): the text hashed into the lock key. TenantId keeps the case it was given, so the lock must
 * lower-case it, or one organisation could hold two different locks for one package.
 */
final class ImportLockKeyNameTest extends TestCase
{
    public function test_the_key_text_is_the_namespaced_lower_case_organisation_and_the_package(): void
    {
        self::assertSame('organisation:s5-import:0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60:pkg-1',
            PostgresSessionImportLock::keyName(TenantId::fromString('0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60'), 'pkg-1'));
    }

    public function test_upper_and_lower_case_forms_of_one_organisation_name_the_same_lock(): void
    {
        self::assertSame(
            PostgresSessionImportLock::keyName(TenantId::fromString('0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60'), 'pkg-1'),
            PostgresSessionImportLock::keyName(TenantId::fromString('0B9E7A52-6C1D-4F7E-9A3B-2D5C8E1F4A60'), 'pkg-1'),
        );
    }

    public function test_the_package_is_kept_exactly(): void
    {
        self::assertStringEndsWith(':Pkg.A_1', PostgresSessionImportLock::keyName(TenantId::fromString('0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60'), 'Pkg.A_1'));
    }
}
