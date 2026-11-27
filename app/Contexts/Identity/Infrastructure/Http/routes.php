<?php

declare(strict_types=1);

use App\Contexts\Identity\Infrastructure\Http\RedeemClaimController;
use App\Contexts\Identity\Infrastructure\Http\RequireRedemptionEntry;
use Illuminate\Support\Facades\Route;

/*
 * PBDIGIT-419 S-6d (plan §15.4): the claim-redemption page. Loaded by IdentityServiceProvider::boot through
 * loadRoutesFrom, so `php artisan route:cache` includes it. The lock comes BEFORE `auth`: a closed page answers a GET
 * with 404, guests included, and does nothing for any method (D-244, D-327: I-3 is development and test only).
 */
Route::middleware(['web', RequireRedemptionEntry::class, 'auth', 'verified'])->prefix('identity/claims')->group(static function (): void {
    Route::get('/redeem', [RedeemClaimController::class, 'show'])->name('identity.claims.redeem');
    Route::post('/redeem', [RedeemClaimController::class, 'store'])->name('identity.claims.redeem.store');
});
