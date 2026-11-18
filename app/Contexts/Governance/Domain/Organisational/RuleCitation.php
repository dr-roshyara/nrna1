<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/** A provision cited in a rules document on file: the provision, the document version and its fingerprint (D-97). */
final readonly class RuleCitation
{
    private function __construct(public string $provision, public string $documentVersion, public string $fingerprint)
    {
        foreach ([$provision, $documentVersion, $fingerprint] as $element) {
            if (trim($element) === '') {
                throw new \InvalidArgumentException('A citation names its provision, document version and fingerprint.');
            }
        }
    }

    public static function of(string $provision, string $documentVersion, string $fingerprint): self
    {
        return new self($provision, $documentVersion, $fingerprint);
    }
}
