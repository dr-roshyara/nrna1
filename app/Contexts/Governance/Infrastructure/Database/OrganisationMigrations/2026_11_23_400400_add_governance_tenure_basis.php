<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * ORGANISATION migration set (PBDIGIT-389 S3-1d-2; D-358): every term stores its basis, so AuthorityCheck can verify
 * and explain it (thin slice §6.2, D-202). Structured, never a joined string (resolution and part ids are opaque):
 * kind, reference, and for a resolution part its resolution id and part id. Existing terms keep NULL: their validity
 * cannot be established and they never authorise (D-357). Development and test only (D-288). Forward-only.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            ALTER TABLE gov_tenures
              ADD COLUMN basis_kind text NULL,
              ADD COLUMN basis_reference text NULL,
              ADD COLUMN basis_resolution_id text NULL,
              ADD COLUMN basis_part_id text NULL,
              ADD CONSTRAINT gov_tenures_basis_consistent CHECK (
                (basis_kind IS NULL AND basis_reference IS NULL AND basis_resolution_id IS NULL AND basis_part_id IS NULL)
                OR (basis_kind = 'resolution-part' AND basis_reference IS NOT NULL AND basis_resolution_id IS NOT NULL AND basis_part_id IS NOT NULL)
                OR (basis_kind IN ('registrar-record', 'rule-effect') AND basis_reference IS NOT NULL AND basis_resolution_id IS NULL AND basis_part_id IS NULL)
              )
            SQL);
    }

    public function down(): void
    {
        throw new \LogicException('Forward-only (S3-1d-2, D-358).');
    }
};
