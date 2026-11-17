<?php

use App\Http\Controllers\Api\Governance\CommitteeMemberController;
use Illuminate\Support\Facades\Route;

/**
 * Internal API v1 Routes
 *
 * ⚠️ CRITICAL: Do NOT apply any prefix here!
 * bootstrap/app.php already handles the 'api/v1' prefix globally.
 *
 * Middleware stack (applied in bootstrap/app.php):
 * ['web', 'json.api', 'tenant.api', 'auth', 'verified']
 *
 * Result: Routes become /api/v1/governance/... with proper middleware pipeline
 */

// PBDIGIT-368 S-8 (D-279): the debug routes test-auth (it returned the session id) and test-post-debug were removed.
// Never add debug routes here; DebugRoutesRemovedTest guards it.

// ── Committee Member Management ────────────────────────────────────────────
// ✅ DIRECT ROUTES (no nested prefix - bootstrap/app.php already handles 'api/v1')
Route::get('/governance/committees/{committeeId}/members', [CommitteeMemberController::class, 'index'])
    ->name('governance.committees.members.index');

Route::post('/governance/committees/{committeeId}/members', [CommitteeMemberController::class, 'store'])
    ->name('governance.committees.members.store');

Route::delete('/governance/committees/{committeeId}/members/{memberId}', [CommitteeMemberController::class, 'destroy'])
    ->name('governance.committees.members.destroy');
