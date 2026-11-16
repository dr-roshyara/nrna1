<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Http\Requests\Desktop;

use App\Models\Organisation;
use App\Models\UserOrganisationRole;
use Illuminate\Foundation\Http\FormRequest;

final class ReviewMembershipApplicationRequest extends FormRequest
{
    /**
     * PBDIGIT-371 S-1 (D-149): approving or rejecting a committee membership application needs AUTHORITY, not just a
     * verified e-mail. Legacy authority: the user's owner / admin role in THIS request's organisation
     * (UserOrganisationRole), the same authority the legacy code already applies to membership-application decisions
     * (PublicMembershipApplicationController). No new authority model; Governance S3 will own the real one.
     * Fails closed: no organisation, no role, or an unverified e-mail → refused (403).
     */
    public function authorize(): bool
    {
        $user = auth()->user();
        $organisation = $this->attributes->get('organisation') ?? $this->route('organisation');
        if ($user === null || ! $user->hasVerifiedEmail() || ! $organisation instanceof Organisation) {
            return false;
        }

        return UserOrganisationRole::withoutGlobalScopes()
            ->where('organisation_id', $organisation->id)
            ->where('user_id', $user->id)
            ->whereIn('role', ['owner', 'admin'])
            ->exists();
    }

    public function rules(): array
    {
        return [
            'application_id' => ['required', 'string', 'max:255'],
            'action' => ['required', 'string', 'in:APPROVE,REJECT'],
        ];
    }

    public function messages(): array
    {
        return [
            'application_id.required' => 'Application ID is required.',
            'action.required' => 'Action is required.',
            'action.in' => 'Action must be either APPROVE or REJECT.',
        ];
    }
}
