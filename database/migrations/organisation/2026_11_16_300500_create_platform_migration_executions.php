<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ORGANISATION migration set (PBDIGIT-359, D-255): the execution record of the migration-approval control, IN the
 * organisation's own database (nothing centralised). One row per migration executed on this database while it is
 * protected: which migration, the SHA-256 of the file that ran, the digest of the signed manifest it ran under, its
 * approval reference, the operating-system user, when. Append-only (PostgreSQL triggers refuse UPDATE, DELETE and
 * TRUNCATE). AT THE CENTRAL SHAPE of database/migrations/2026_11_16_380000_create_platform_migration_executions.php;
 * a change there needs the same change here. References no other table.
 * RELEASE GATE: the migration-approval control (PBDIGIT-359) itself; part of the D-254 baseline.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('platform_migration_executions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('migration', 255);
            $table->char('sha256', 64);
            $table->char('manifest_sha256', 64);
            $table->text('approval_ref');
            $table->text('executed_by');
            $table->timestampTz('executed_at')->useCurrent();
            $table->index('migration');
        });

        $connection = Schema::getConnection();
        if ($connection->getDriverName() === 'pgsql') {
            $connection->unprepared(<<<'SQL'
                CREATE OR REPLACE FUNCTION platform_migration_executions_append_only() RETURNS trigger LANGUAGE plpgsql AS $$
                BEGIN
                    RAISE EXCEPTION 'platform_migration_executions is append-only (PBDIGIT-359, D-255)';
                END
                $$;
                CREATE TRIGGER platform_migration_executions_no_change BEFORE UPDATE OR DELETE ON platform_migration_executions
                    FOR EACH ROW EXECUTE FUNCTION platform_migration_executions_append_only();
                CREATE TRIGGER platform_migration_executions_no_truncate BEFORE TRUNCATE ON platform_migration_executions
                    FOR EACH STATEMENT EXECUTE FUNCTION platform_migration_executions_append_only();
                SQL);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_migration_executions');
        $connection = Schema::getConnection();
        if ($connection->getDriverName() === 'pgsql') {
            $connection->unprepared('DROP FUNCTION IF EXISTS platform_migration_executions_append_only()');
        }
    }
};
