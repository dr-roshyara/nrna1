<?php

declare(strict_types=1);

namespace App\Http\Controllers\Committee;

use App\Contexts\Membership\Application\Committee\Services\NearbyCommitteesQueryService;
use App\Contexts\Membership\Domain\Committee\Services\GeoSemanticProjectionBuilder;
use App\Contexts\Membership\Domain\Member\ValueObjects\MemberResidenceGeoIdentity;
use App\Contexts\Membership\Domain\Repositories\MemberRepositoryInterface;
use App\Contexts\Membership\Domain\Member\MemberId; // the type MemberRepositoryInterface::find() requires (PBDIGIT-384)
use App\Contexts\Membership\Infrastructure\Models\MemberContextModel;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use App\Http\Controllers\Controller;
use App\Models\Organisation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * MemberGeographyController — Manage member residence geography.
 *
 * Endpoints for viewing and updating a member's residence geo unit,
 * and finding nearby committees that cover the member's area.
 */
final class MemberGeographyController extends Controller
{
    public function __construct(
        private readonly MemberRepositoryInterface $members,
        private readonly GeoSemanticProjectionBuilder $projectionBuilder,
        private readonly NearbyCommitteesQueryService $nearbyCommittees,
    ) {}

    /**
     * Show member's residence geography.
     */
    public function show(Organisation $organisation, MemberContextModel $member): Response
    {
        $this->authorize('manageCommittee', $organisation);

        // READ (Rule 5: Eloquent for reads): the bound record is already organisation-checked (route middleware).
        // It is not reconstituted as a domain Member: legacy members without personal_info cannot be (PBDIGIT-384).
        $geoUnitId = $this->residenceGeoUnitId($member);

        $residenceGeo = null;
        if ($geoUnitId !== null) {
            $projection = $this->projectionBuilder->build($geoUnitId);
            $residenceGeo = $projection !== null ? [
                'geo_unit_id' => $projection->geoUnitId,
                'path' => $projection->path,
                'admin_level' => $projection->adminLevel,
                'region_code' => $projection->regionCode,
                'country_code' => $projection->countryCode,
            ] : ['geo_unit_id' => $geoUnitId];
        }

        return Inertia::render('Organisations/Members/Geo/Show', [
            'organisation' => $organisation,
            'member' => $member,
            'residenceGeo' => $residenceGeo,
        ]);
    }

    /**
     * Update member's residence geography.
     */
    public function update(Request $request, Organisation $organisation, MemberContextModel $member): RedirectResponse
    {
        $this->authorize('manageCommittee', $organisation);

        $validated = $request->validate([
            'geo_unit_id' => 'required|integer|min:1|exists:geo_administrative_units,id',
        ]);

        $tenantId = TenantId::fromOrganisationId($organisation->id);
        $memberId = MemberId::fromString($member->id);
        $domainMember = $this->members->find($memberId, $tenantId);

        if ($domainMember === null) {
            return redirect()->back()->withErrors(['error' => 'Member not found.']);
        }

        $domainMember->setResidenceGeoIdentity(
            new MemberResidenceGeoIdentity((int) $validated['geo_unit_id'])
        );

        $this->members->save($domainMember, $tenantId);

        return redirect()->back()->with('success', __('geo.member_residence_updated'));
    }

    /**
     * Find nearby committees covering the member's residence geography.
     */
    public function nearbyCommittees(Organisation $organisation, MemberContextModel $member): \Illuminate\Http\JsonResponse
    {
        $this->authorize('manageCommittee', $organisation);

        // READ (Rule 5): same as show(); no domain reconstitution (PBDIGIT-384).
        $geoUnitId = $this->residenceGeoUnitId($member);

        if ($geoUnitId === null) {
            return response()->json(['committees' => []]);
        }

        $committees = $this->nearbyCommittees->getNearby($geoUnitId);

        return response()->json([
            'committees' => $committees->map(fn($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'type' => $c->type,
                'slug' => $c->slug,
            ]),
        ]);
    }

    /**
     * The member's residence geo unit, read from the bound record. Mirrors how the repository reconstitutes
     * MemberResidenceGeoIdentity (a falsy column means "none"), so reads and the domain agree (PBDIGIT-384).
     */
    private function residenceGeoUnitId(MemberContextModel $member): ?int
    {
        return $member->residence_geo_unit_id ? (int) $member->residence_geo_unit_id : null;
    }
}
