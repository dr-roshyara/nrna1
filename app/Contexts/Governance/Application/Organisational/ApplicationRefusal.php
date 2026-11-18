<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

/** Why the application layer refused a command (domain rules refuse with a `Violation`). */
enum ApplicationRefusal: string
{
    case IdempotencyKeyReused = 'idempotency_key_reused';
    case RecordingNotAuthorised = 'recording_not_authorised';
    case DocumentNotFiled = 'document_not_filed';
    case FoundingRegistrarAlreadyRecorded = 'founding_registrar_already_recorded';
    case UnknownOrgan = 'unknown_organ';
}
