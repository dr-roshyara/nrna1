<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure;

use App\Contexts\Platform\Application\FoundingStepRefused;
use App\Contexts\Platform\Application\Ports\RegistrarCodeDelivery;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-419 S-6c-1 (D-428 (8), D-429 DD-5 (2)): the DEVELOPMENT delivery of the founding registrar's one-time code,
 * for the synthetic pilot. `.test` addresses (RFC 6761) cannot receive mail, so the code reaches the tester through a
 * dedicated file, `<directory>/<organisation id>.txt`:
 * - it CANNOT BE BUILT outside `local` / `testing` (the constructor refuses), whatever the configuration says;
 * - it accepts only addresses whose domain is, or ends in, `.test`;
 * - the directory is owner-only (0700) and the file owner-only (0600); a reissued code replaces the revoked one;
 * - the code is never logged or printed (tests/Architecture/PlatformFoundingStep6LockTest.php).
 */
final class DevelopmentFileRegistrarCodeDelivery implements RegistrarCodeDelivery
{
    private const ALLOWED_ENVIRONMENTS = ['local', 'testing'];

    public function __construct(string $environment, private readonly string $directory)
    {
        if (!in_array($environment, self::ALLOWED_ENVIRONMENTS, true)) {
            throw new \LogicException('The development delivery of the founding registrar\'s code exists only in local and testing environments (D-428).');
        }
    }

    public function accepts(#[\SensitiveParameter] string $address): bool
    {
        $at = strrpos($address, '@');
        $domain = $at === false ? '' : strtolower(substr($address, $at + 1));

        return filter_var($address, FILTER_VALIDATE_EMAIL) !== false && str_ends_with($domain, '.test');
    }

    public function deliver(TenantId $organisation, #[\SensitiveParameter] string $address, #[\SensitiveParameter] string $code): void
    {
        if (!$this->accepts($address)) {
            throw new FoundingStepRefused('The development delivery sends codes only to addresses in the reserved .test domain (D-427, D-428); nothing was sent.');
        }
        if (!is_dir($this->directory) && !mkdir($this->directory, 0700, true) && !is_dir($this->directory)) {
            throw new FoundingStepRefused('The development code directory could not be created; nothing was sent.');
        }
        // review S6c1-11: a directory this process does not own (e.g. a shared /tmp) is refused, never chmod-ed
        if (fileowner($this->directory) !== posix_geteuid()) {
            throw new FoundingStepRefused('The development code directory is not owned by this process; nothing was sent.');
        }
        chmod($this->directory, 0700);
        $file = $this->directory . '/' . $organisation->value() . '.txt';
        $temporary = $file . '.' . bin2hex(random_bytes(4));
        $old = umask(0077);
        try {
            // review S6c1-4 / D-433 Q-5: the address is used to deliver and never stored — only the organisation and the code
            $written = file_put_contents($temporary, "organisation: {$organisation->value()}\ncode: {$code}\n");
        } finally {
            umask($old);
        }
        if ($written === false || !chmod($temporary, 0600) || !rename($temporary, $file)) {
            @unlink($temporary);
            throw new FoundingStepRefused('The development code file could not be written; nothing was sent.');
        }
    }
}
