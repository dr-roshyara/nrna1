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
 * - The typed code is never kept: no old input, no flash, no log. Only the outcome is flashed ('redeemed').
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
        $typed = $request->input('code');
        $typed = is_string($typed) ? substr($typed, 0, self::MAX_TYPED) : '';
        try {
            $outcome = $redeem->redeem(new RedeemClaimCommand($typed, (string) $request->ip()));
        } catch (IdentityUnavailable) {
            return redirect()->route('identity.claims.redeem')->withErrors(['unavailable' => 'unavailable']);
        }
        if ($outcome->refusal !== null) {
            return redirect()->route('identity.claims.redeem')->withErrors(['code' => $outcome->refusal->publicMessage()]);
        }

        return redirect()->route('identity.claims.redeem')->with('success', 'redeemed');
    }
}
