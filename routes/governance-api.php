<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Governance\CommitteeMemberController;

/**
 * Governance API Routes
 *
 * Registered in RouteServiceProvider to bypass Inertia middleware
 * Prefix: /organisations/{organisation:slug}/api/governance
 * Middleware: web (sessions), auth, verified, ensure.organisation
 * NO Inertia rendering - returns pure JSON
 */

// PBDIGIT-368 S-8 (D-279): the debug routes test-auth (it returned the session id), test-membership and
// test-post-debug were removed. Never add debug routes here; DebugRoutesRemovedTest guards it.

// Committee Member endpoints
Route::get('/committees/{committeeId}/members',
    [CommitteeMemberController::class, 'index']
)->name('committees.members.index');

Route::post('/committees/{committeeId}/members',
    [CommitteeMemberController::class, 'store']
)->name('committees.members.store');

Route::delete('/committees/{committeeId}/members/{memberId}',
    [CommitteeMemberController::class, 'destroy']
)->name('committees.members.destroy');
