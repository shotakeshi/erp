<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('leave_balances', function (Blueprint $table) {
            $table->decimal('carry_forward', 8, 2)->default(0)->after('remaining');
            $table->date('carry_forward_expires_at')->nullable()->after('carry_forward');
        });

        Schema::table('leave_transactions', function (Blueprint $table) {
            // annual | carry_forward
            $table->string('source_type', 50)->default('annual')->after('transaction_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leave_transactions', function (Blueprint $table) {
            $table->dropColumn('source_type');
        });

        Schema::table('leave_balances', function (Blueprint $table) {
            $table->dropColumn(['carry_forward', 'carry_forward_expires_at']);
        });
    }
};
