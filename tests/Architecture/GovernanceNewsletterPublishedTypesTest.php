<?php

declare(strict_types=1);

namespace Tests\Architecture;

use App\Contexts\Governance\Application\Organisational\NewsletterParticipationRule;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\ParticipationRuleAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\ParticipationVerdict;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-447 G-T5 (plan Rev 2.8 §6, §8a; D-408; FG1-4; G1P-14): no new G-1 entry or answer exposes a Domain type in
 * its public methods (parameters and return types), static factories or public properties. Constructor injection of
 * Application ports is excluded. G-1b scope: the participation entry, its answer and its verdict. The G-1a and G-1c
 * entries are added here by their own slices.
 */
final class GovernanceNewsletterPublishedTypesTest extends TestCase
{
    /**
     * The shared kernel's TenantId — exactly, as in GovernanceOrganisationalPurityTest (G1bR-3) — is the organisation
     * argument of every published entry (K-5, K-7); it is not a context's Domain type.
     */
    private const SHARED_KERNEL_TENANT_ID = 'App\\Contexts\\Shared\\Domain\\ValueObjects\\TenantId';

    private static function leaks(string $type): bool
    {
        foreach (preg_split('/[|&?]/', ltrim($type, '?')) ?: [] as $part) {
            if (str_contains($part, '\\Domain\\') && $part !== self::SHARED_KERNEL_TENANT_ID) {
                return true;
            }
        }

        return false;
    }

    /** @return iterable<string, array{class-string}> */
    public static function g1Types(): iterable
    {
        yield 'NewsletterParticipationRule' => [NewsletterParticipationRule::class];
        yield 'ParticipationRuleAnswer' => [ParticipationRuleAnswer::class];
        yield 'ParticipationVerdict' => [ParticipationVerdict::class];
    }

    /** @param class-string $class */
    #[DataProvider('g1Types')]
    public function test_g_t5_no_domain_type_crosses_the_public_surface(string $class): void
    {
        $reflection = new \ReflectionClass($class);
        $leaks = [];
        foreach ($reflection->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
            if ($method->isConstructor()) {
                continue;
            }
            $types = [(string) $method->getReturnType()];
            foreach ($method->getParameters() as $parameter) {
                $types[] = (string) $parameter->getType();
            }
            foreach ($types as $type) {
                if (self::leaks($type)) {
                    $leaks[] = "{$method->getName()}: {$type}";
                }
            }
        }
        foreach ($reflection->getProperties(\ReflectionProperty::IS_PUBLIC) as $property) {
            $type = (string) $property->getType();
            if (self::leaks($type)) {
                $leaks[] = "\${$property->getName()}: {$type}";
            }
        }

        $this->assertSame([], $leaks, "$class exposes a Domain type (D-408)");
    }
}
