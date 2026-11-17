<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Organisation extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'name',
        'email',
        'slug',
        'type',
        'is_default',
        'address',
        'representative',
        'settings',
        'languages',
        'default_language',
        'logo',
        'uses_full_membership',
        'committee_structure',
        'geographic_scope',
        'allowed_countries',
        'base_country_code',
        'base_region_id',
        'geographic_levels',
        'governance_status',
        'governance_configured_at',
        'governance_configured_by',
    ];

    protected $casts = [
        'address' => 'array',
        'representative' => 'array',
        'settings' => 'array',
        'languages' => 'array',
        'allowed_countries' => 'array',
        'geographic_levels' => 'array',
        'is_default' => 'boolean',
        'uses_full_membership' => 'boolean',
        'governance_status' => 'string',
        'governance_configured_at' => 'datetime',
    ];

    /**
     * PBDIGIT-383 S-13 (D-285): the legacy committees of THIS organisation, for URL-scoped route binding
     * (`scopeBindings()` on the S-13 routes). The session-based `tenant` scope is replaced by this organisation's own
     * key, so the URL decides; it is never a cross-organisation query.
     */
    public function committees(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Contexts\Membership\Infrastructure\Models\CommitteeModel::class, 'organisation_id')->withoutGlobalScope('tenant');
    }

    /** PBDIGIT-383 S-13 (D-285): the legacy member records of THIS organisation, for URL-scoped route binding (as committees()). */
    public function members(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Contexts\Membership\Infrastructure\Models\MemberContextModel::class, 'organisation_id')->withoutGlobalScope('tenant');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::updating(function (self $org) {
            $immutable = [
                'committee_structure',
                'geographic_scope',
                'allowed_countries',
                'base_country_code',
                'base_region_id',
            ];

            if ($org->isDirty($immutable)) {
                throw new \DomainException(
                    'Geographic configuration is immutable after creation.'
                );
            }
        });
    }

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_organisation_roles')
                    ->withPivot('role')
                    ->withTimestamps();
    }

    public function elections()
    {
        return $this->hasMany(Election::class);
    }

    public function applications()
    {
        return $this->hasMany(MembershipApplication::class, 'organisation_id', 'id');
    }

    /**
     * Resolve {election:slug} bindings nested under {organisation:slug} without
     * the BelongsToTenant global scope, which requires session context that is
     * only set later (by ensure.organisation middleware, after SubstituteBindings).
     * Controllers must still validate organisation_id ownership explicitly.
     */
    public function resolveChildRouteBinding($childType, $value, $field = null)
    {
        if (strtolower($childType) === 'election') {
            return Election::withoutGlobalScopes()
                ->where('slug', $value)
                ->first();
        }

        return parent::resolveChildRouteBinding($childType, $value, $field);
    }

    public function posts()
    {
        return $this->hasMany(Post::class, 'organisation_id', 'id')
                    ->withoutGlobalScopes();
    }

    public function admins()
    {
        return $this->users()->wherePivot('role', 'admin');
    }

    public function commissionMembers()
    {
        return $this->users()->wherePivot('role', 'commission');
    }

    public function voters()
    {
        return $this->users()->wherePivot('role', 'voter');
    }

    public function roles()
    {
        return $this->hasMany(UserOrganisationRole::class);
    }

    // ── Participant relationships (staff / guest / election_committee) ─────────

    public function participants()
    {
        return $this->hasMany(OrganisationParticipant::class);
    }

    public function staff()
    {
        return $this->hasMany(OrganisationParticipant::class)
                    ->where('participant_type', 'staff');
    }

    public function guests()
    {
        return $this->hasMany(OrganisationParticipant::class)
                    ->where('participant_type', 'guest');
    }

    public function electionCommittee()
    {
        return $this->hasMany(OrganisationParticipant::class)
                    ->where('participant_type', 'election_committee');
    }

    public function userOrganisationRoles()
    {
        return $this->hasMany(UserOrganisationRole::class);
    }

    /**
     * Check if organisation is platform type
     */
    public function isPlatform(): bool
    {
        return $this->type === 'platform';
    }

    /**
     * Check if organisation is tenant type
     */
    public function isTenant(): bool
    {
        return $this->type === 'tenant';
    }

    /**
     * Get the default platform organisation
     */
    public static function getDefaultPlatform(): ?self
    {
        return static::where('type', 'platform')
                     ->where('is_default', true)
                     ->first();
    }

    /**
     * Check if organisation uses election-only mode (no formal membership required)
     */
    public function isElectionOnly(): bool
    {
        return !$this->uses_full_membership;
    }

    /**
     * Check if organisation uses full membership mode (requires formal members with paid fees)
     */
    public function usesFullMembership(): bool
    {
        return $this->uses_full_membership === true;
    }

    /**
     * Get the organisation's default language
     */
    public function getDefaultLanguage(): ?string
    {
        return $this->default_language;
    }

    /**
     * Check if organisation has a default language set
     */
    public function hasDefaultLanguage(): bool
    {
        return !is_null($this->default_language);
    }

    /**
     * Get the organisation's geographic structure (defaults to Nepal if not set)
     */
    public function getGeographicStructure(): \App\Contexts\Geography\Domain\ValueObjects\GeographicStructure
    {
        if ($this->geographic_levels === null) {
            return \App\Contexts\Geography\Domain\ValueObjects\GeographicStructure::forNepal();
        }
        return \App\Contexts\Geography\Domain\ValueObjects\GeographicStructure::fromArray($this->geographic_levels);
    }

    /**
     * Set the organisation's geographic structure
     */
    public function setGeographicLevels(\App\Contexts\Geography\Domain\ValueObjects\GeographicStructure $structure): void
    {
        $this->geographic_levels = $structure->toArray();
    }
}
