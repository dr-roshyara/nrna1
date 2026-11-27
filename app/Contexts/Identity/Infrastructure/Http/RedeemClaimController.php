<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Infrastructure\Http;

use App\Contexts\Identity\Application\IdentityUnavailable;
use App\Contexts\Identity\Application\RedeemClaim;
use App\Contexts\Identity\Application\RedeemClaimCommand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * PBDIGIT-419 S-6d (plan §15; D-429): the page where a SIGNED-IN person redeems a claim code — the founding registrar's
 * one-time code (S-6c-1) or an ordinary claim code (I-2). Identity's HTTP adapter over its own application service
 * RedeemClaim (I-3, D-327); nothing else of Identity is touched.
 *
 * - Every refusal gives ONE neutral message (PI-8): RedeemClaim's refusal reason is never shown, so the page never
 *   tells whether a code exists, has expired, was used or is throttled.
 * - The typed code is read from the request body only and never kept: no old input, no flash, no log. Only the
 *   outcome is flashed ('redeemed'). tests/Architecture/IdentityRedeemEntryTest.php forbids the ways it could be kept.
 * - The organisation the person is now linked to is NOT shown here (the outcome's id stays on the server).
 * - The binding grants nothing by itself (I-3; D-148): authority comes from the recorded decisions.
 */
final class RedeemClaimController
{
    /** a typed code longer than this is cut before it reaches RedeemClaim (it cannot be a code; it still counts as a failure) */
    private const MAX_TYPED = 128;

    public function show(): Response
    {
        return Inertia::render('Identity/RedeemClaim');
    }

    public function store(Request $request, RedeemClaim $redeem): RedirectResponse
    {
        // review S6d-5: the request BODY only — `input()` would also read the query string, and a code in a URL reaches
        // access logs and the session's previous URL
        $typed = $request->request->get('code');
        $typed = is_string($typed) ? substr($typed, 0, self::MAX_TYPED) : '';
        try {
            $outcome = $redeem->redeem(new RedeemClaimCommand($typed, (string) $request->ip()));
        } catch (IdentityUnavailable) {
            // review S6d-16: the outage leaves a trace, without content — a fresh exception with a fixed message, never
            // the caught one (its previous QueryException carries bindings, among them the code's hash)
            report(new IdentityUnavailable('Identity could not answer a claim redemption.'));

            return redirect()->route('identity.claims.redeem')->withErrors(['unavailable' => 'unavailable']);
        }
        if ($outcome->refusal !== null) {
            return redirect()->route('identity.claims.redeem')->withErrors(['code' => $outcome->refusal->publicMessage()]);
        }

        return redirect()->route('identity.claims.redeem')->with('success', 'redeemed');
    }
}
