<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\PublishedLanguage;

/**
 * D-404 (PD-2 I-b; the R4-2 interpretation confirmed by the Principal, 2026-11-27): what an `Authorised` answer rests on.
 * Set on every Authorised answer; null on Unknown and NotAuthorised; never inferred; no default.
 *
 * - Tenure: the actor holds a term in an office whose stored basis is a resolution part (domain `BasisKind::ResolutionPart`).
 * - RegistrarRecord: the actor holds a term whose stored basis is a registrar record from evidence (domain
 *   `BasisKind::RegistrarRecord`, D-148). Such an answer also carries a tenureRef. Not the register attestation (G-4).
 * - OrganPart: no term at all; the authority is an organ's resolution part directly (D-355). Built only by
 *   `AuthorityAnswer::authorisedByPart()`.
 */
enum AuthorityBasisKind: string
{
    case Tenure = 'tenure';
    case RegistrarRecord = 'registrar-record';
    case OrganPart = 'organ-part';
}
