<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/** What a Resolution part decides (D-157 GTS §6.1, release 1). */
enum PartType: string
{
    case CreateOffice = 'create-office';
    case Appoint = 'appoint';
    case EndTerm = 'end-term';
    case DesignateEditor = 'designate-editor';
    case DesignateModerator = 'designate-moderator';
    // First-working-journey S-2a-1 (D-400; D-387): the competent organ attests one exact register package and its
    // validation snapshot (RegisterAttestation). Recording only: no lookup, selection or supersession (D-396, D-397)
    case AttestRegisterPackage = 'attest-register-package';
}
