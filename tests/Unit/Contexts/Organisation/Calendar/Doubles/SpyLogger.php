<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Doubles;

use Psr\Log\AbstractLogger;

/** PL-13 P2 test double: records every log call (level, message, context). */
final class SpyLogger extends AbstractLogger
{
    /** @var list<array{string, string, array<string, mixed>}> */
    public array $records = [];

    public function log($level, string|\Stringable $message, array $context = []): void
    {
        $this->records[] = [(string) $level, (string) $message, $context];
    }
}
