<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * PBDIGIT-209 — additive: the columns MembershipPaymentService, the MembershipPayment
 * model and the CreateIncomeForMembershipFee listener write, and which the table
 * created by 2026_05_03_000001 lacks.
 *
 * - currency          per-payment currency (Principal decision Q1, option A)
 * - payment_reference the payment reference entered on the legacy pay screen
 * - income_id         link to the legacy Finance `incomes` row (bigint id); index only,
 *                     no foreign key (plan D3: no schema coupling Membership → Finance)
 *
 * Additive only: `transaction_reference` stays untouched. No manifest entry is created
 * (Principal decision Q4): production migrations stay locked until separately authorised.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('membership_payments', function (Blueprint $table) {
            if (!Schema::hasColumn('membership_payments', 'currency')) {
                $table->char('currency', 3)->default('EUR')->after('amount');
            }
            if (!Schema::hasColumn('membership_payments', 'payment_reference')) {
                $table->string('payment_reference', 255)->nullable()->after('payment_method');
            }
            if (!Schema::hasColumn('membership_payments', 'income_id')) {
                $table->unsignedBigInteger('income_id')->nullable()->after('recorded_by');
                $table->index('income_id', 'idx_membership_payments_income');
            }
        });
    }

    public function down(): void
    {
        Schema::table('membership_payments', function (Blueprint $table) {
            if (Schema::hasColumn('membership_payments', 'income_id')) {
                $table->dropIndex('idx_membership_payments_income');
                $table->dropColumn('income_id');
            }
            if (Schema::hasColumn('membership_payments', 'payment_reference')) {
                $table->dropColumn('payment_reference');
            }
            if (Schema::hasColumn('membership_payments', 'currency')) {
                $table->dropColumn('currency');
            }
        });
    }
};
