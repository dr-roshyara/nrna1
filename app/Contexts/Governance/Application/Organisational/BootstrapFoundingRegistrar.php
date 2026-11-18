<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

/**
 * Command (S3-1b; D-148): record the founding registrar named in the competent body's decision, from the filed
 * statutes and that decision. Days are organisation-local day ordinals supplied by the caller (no clock).
 */
final readonly class BootstrapFoundingRegistrar
{
    public function __construct(
        public string $tenantId,
        public string $office,
        public string $person,
        public int $from,
        public string $statutesRef,
        public string $namingDecisionRef,
        public string $idempotencyKey,
    ) {
    }

    /** Everything except the key. */
    public function fingerprint(): string
    {
        $fields = get_object_vars($this);
        unset($fields['idempotencyKey']);

        return 'bootstrap-founding-registrar:' . hash('sha256', json_encode($fields, JSON_THROW_ON_ERROR));
    }
}
