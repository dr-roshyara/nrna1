<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

/** The registrar recording a Governance fact (V-59). AuthorityCheck (S3-1d) maps each to its act kind. */
enum RecordingAct: string
{
    case EstablishOrgan = 'establish-organ';
    case AttachUnit = 'attach-unit';
    case DetachUnit = 'detach-unit';
    case EndOrgan = 'end-organ';
    case CreatePosition = 'create-position';
    case StartTenure = 'start-tenure';
    case EndTenure = 'end-tenure';
    case RecordResolution = 'record-resolution';
}
