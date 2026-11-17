<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommitteeController;
use App\Http\Controllers\Committee\CommitteeDashboardController;
use App\Http\Controllers\Committee\CommitteeManagementController;
use App\Http\Controllers\Committee\CommitteeMemberController;
use App\Http\Controllers\Committee\MemberGeographyController;
use App\Http\Controllers\Committee\MemberSearchController;
use App\Contexts\Membership\Infrastructure\Http\Controllers\Desktop\CommitteeMembershipApplicationController;
use App\Models\Organisation;

// NOTE: Removed global Route::model('organisation') binding
// It was interfering with organisations.php's {organisation:slug} binding
// Now using explicit model() binding in the route group instead

// Public routes (no authentication required)
Route::get('/create-committee-tutorial', [CommitteeManagementController::class, 'tutorial'])
    ->name('committees.tutorial');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/activities', [CommitteeController::class, 'activities'])->name('activities');
    Route::get('/calendar', [CommitteeController::class, 'showCalendar'])->name('calendar');
});

Route::middleware(['auth', 'verified'])->prefix('organisations/{organisation}')->group(function () {
    // Local model binding for this group only (doesn't interfere with organisations.php)
    Route::model('organisation', Organisation::class);

    // PBDIGIT-383 S-13 (D-284): legacy committee management and member geography / search are HARDENED until Governance
    // S3 / Organisation S4 replace them. `organisation.bound` (first) refuses any bound route model that does not belong
    // to the URL's organisation, before anything switches the session; `ensure.organisation` then requires membership of
    // it. The owner/admin policy inside stays legacy SCREEN access (D-104), never Governance authority (D-167).
    // D-285: the URL decides. scopeBindings() binds {committee} / {member} through Organisation::committees() / members(),
    // i.e. within the URL's organisation, before any middleware; organisation.bound stays as defence in depth.
    Route::middleware(['organisation.bound', 'ensure.organisation'])->scopeBindings()->group(function () {
    // Cascader Config (API endpoint)
    Route::get('/api/geography/cascader-config', [CommitteeManagementController::class, 'cascaderConfig'])
        ->name('committee.geography.config');

    // Committee Code Validation (API endpoint)
    Route::get('/api/committees/check-code/{code}', [CommitteeManagementController::class, 'checkCodeExists'])
        ->name('committee.check-code');

    // Committee Slug Validation (API endpoint)
    Route::get('/api/committees/check-slug', [CommitteeManagementController::class, 'checkSlugExists'])
        ->name('committee.check-slug');

    // Committee List & Dashboard
    Route::get('/committees', [CommitteeManagementController::class, 'index'])
        ->name('committees.index');
    // PBDIGIT-368 S-3 / S-5 (D-279): the legacy committee dashboard (committee.dashboard) is RETIRED. Governance S3
    // replaces it; LegacyCommitteeRetiredTest guards that no route reaches CommitteeDashboardController@show.

    // Committee Management
    Route::get('/committees/create', [CommitteeManagementController::class, 'create'])
        ->name('committees.create');
    Route::post('/committees', [CommitteeManagementController::class, 'store'])
        ->name('committees.store');
    Route::get('/committees/{committee}/edit', [CommitteeManagementController::class, 'edit'])
        ->name('committees.edit');
    Route::patch('/committees/{committee}', [CommitteeManagementController::class, 'update'])
        ->name('committees.update');

    // PBDIGIT-368 S-4 (D-279): legacy committee member assign / remove are RETIRED. They were authorised by an
    // owner/admin role (manageCommittee), the shortcut D-167 rejects. Appointments come from Governance S3.

    // Member Search
    Route::get('/members/search', [MemberSearchController::class, 'index'])
        ->name('members.search');

    // Member Residence Geography
    Route::get('/members/{member}/geography', [MemberGeographyController::class, 'show'])
        ->name('members.geography.show');
    Route::put('/members/{member}/geography', [MemberGeographyController::class, 'update'])
        ->name('members.geography.update');
    Route::get('/members/{member}/nearby-committees', [MemberGeographyController::class, 'nearbyCommittees'])
        ->name('members.geography.nearby-committees');
    });   // end of the S-13 hardened group (D-284)

    // Committee Membership Applications
    Route::post('/committee/membership/apply', [CommitteeMembershipApplicationController::class, 'apply'])
        ->name('committee.membership.apply');
    Route::post('/committee/membership/review', [CommitteeMembershipApplicationController::class, 'review'])
        ->name('committee.membership.review');
});
