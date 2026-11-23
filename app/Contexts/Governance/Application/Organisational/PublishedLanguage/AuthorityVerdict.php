<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\PublishedLanguage;

/**
 * S3-1d-2 (thin slice §6.2; D-216 G-Q1 (c)): Governance's answer to "may this actor perform this act?".
 * `Unknown` is NOT a refusal: the consumer proceeds no further and records no "not authorised" (D-167, D-181).
 */
enum AuthorityVerdict: string
{
    case Authorised = 'authorised';
    case NotAuthorised = 'not-authorised';
    case Unknown = 'unknown';
}
