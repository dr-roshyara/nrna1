<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\BootstrapFoundingRegistrar;
use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAnswer;
use PHPUnit\Framework\TestCase;

/** S3-1b (D-297): the small application values refuse blanks; a fingerprint names its command. */
final class ApplicationValuesTest extends TestCase
{
    public function test_blank_keys_and_answers_are_refused(): void
    {
        foreach ([
            static fn () => IdempotencyKey::fromString(' '),
            static fn () => RecordingAnswer::authorised(' '),
            static fn () => RecordingAnswer::refused(' '),
            static fn () => RecordingAnswer::undetermined(' '),
        ] as $make) {
            try {
                $make();
                $this->fail('a blank value was accepted');
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    /** Two commands with the same fields under one key are still two commands. */
    public function test_a_fingerprint_names_its_command(): void
    {
        $fingerprint = (new BootstrapFoundingRegistrar('aaaaaaaa-1111-4111-8111-111111111111', 'registrar', 'P-7', 100, 'doc:s', 'doc:n', 'k'))->fingerprint();

        $this->assertMatchesRegularExpression('/^bootstrap-founding-registrar:[0-9a-f]{64}$/', $fingerprint);
    }
}
