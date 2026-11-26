<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-349 I-4 step 8 (plan §5 item 8; DD-1, DD-2, DD-4, DD-9; D-363): PROPERTIES of the R-1 code path, checked on
 * the source (comments stripped), so a later edit cannot quietly break them:
 * - no e-mail anywhere in the path (DD-2: an e-mail is never an identity key);
 * - nothing that mints: no ContextPersonRefs / refFor (that is ActingContextRef's, for platform contexts), no
 *   IssuedReferences (DD-1);
 * - no SQL write (INSERT, UPDATE, DELETE, UPSERT) and no cache (DD-1, DD-4); no audit write per read (DD-9);
 * - the Application files import nothing of Laravel (layer rule).
 */
final class IdentityActingRefGuardTest extends TestCase
{
    /** The R-1 path: every class I-4 added (Application, Identity Infrastructure, the Platform adapter). */
    private const PATH = [
        'app/Contexts/Identity/Application/ActingRef.php',
        'app/Contexts/Identity/Application/ActingRefAnswer.php',
        'app/Contexts/Identity/Application/ActingRefRefusal.php',
        'app/Contexts/Identity/Application/BindingAnswer.php',
        'app/Contexts/Identity/Application/BindingResolution.php',
        'app/Contexts/Identity/Application/BindingState.php',
        'app/Contexts/Identity/Application/MyOrganisations.php',
        'app/Contexts/Identity/Application/Ports/OrganisationBindings.php',
        'app/Contexts/Identity/Infrastructure/PostgresOrganisationBindings.php',
        'app/Contexts/Identity/Infrastructure/R1SessionActorRefs.php',
        'app/Contexts/Platform/Infrastructure/IdentityBindingsAdapter.php',
    ];

    private static function code(string $file): string
    {
        $path = dirname(__DIR__, 2) . '/' . $file;
        self::assertFileExists($path);
        $code = '';
        foreach (token_get_all((string) file_get_contents($path)) as $t) {
            $code .= is_array($t) ? (in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true) ? '' : $t[1]) : $t;
        }

        return $code;
    }

    public function test_the_r1_path_never_uses_an_email(): void
    {
        foreach (self::PATH as $file) {
            $this->assertDoesNotMatchRegularExpression('/e-?mail/i', self::code($file), "{$file}: DD-2, no e-mail on the R-1 path");
        }
    }

    public function test_the_r1_path_never_mints_a_reference(): void
    {
        foreach (self::PATH as $file) {
            $code = self::code($file);
            foreach (['ContextPersonRefs', 'refFor', 'IssuedReferences', 'ActingContextRef'] as $minting) {
                $this->assertStringNotContainsString($minting, $code, "{$file}: DD-1, R-1 never mints ({$minting})");
            }
        }
    }

    public function test_the_r1_path_never_writes_and_never_caches(): void
    {
        foreach (self::PATH as $file) {
            $code = self::code($file);
            $this->assertDoesNotMatchRegularExpression('/\b(INSERT|UPDATE|DELETE|UPSERT|MERGE\s+INTO|TRUNCATE)\b/i', $code, "{$file}: DD-1, read only");
            $this->assertDoesNotMatchRegularExpression('/->(insert|update|delete|statement|unprepared)\s*\(/', $code, "{$file}: DD-1, no write call");
            $this->assertDoesNotMatchRegularExpression('/\bCache\b|cache\(|remember\(/', $code, "{$file}: DD-4, no cache across requests");
        }
    }

    public function test_the_application_files_import_nothing_of_laravel(): void
    {
        foreach (self::PATH as $file) {
            if (!str_contains($file, '/Application/')) {
                continue;
            }
            $this->assertDoesNotMatchRegularExpression('/\bIlluminate\\\\/', self::code($file), "{$file}: the Application layer is framework-free");
        }
    }
}
