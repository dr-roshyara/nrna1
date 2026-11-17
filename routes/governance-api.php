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

// PBDIGIT-368 S-4 (D-279): the legacy committee-member endpoints (index / store / destroy) are RETIRED. Any member
// could assign anyone to a committee with any role, without Governance authority. Governance S3 replaces them;
// LegacyCommitteeRetiredTest guards that no route reaches Api\Governance\CommitteeMemberController.
