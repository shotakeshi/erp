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
        Schema::table('leave_transactions', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->after('leave_type_id');
        });

        Schema::table('leave_balances', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->after('leave_type_id');

            // One balance per employee, leave type and year.
            $table->unique(
                ['employee_id', 'leave_type_id', 'year'],
                'leave_balances_employee_type_year_unique'
            );
            $table->dropUnique('leave_balances_employee_type_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leave_balances', function (Blueprint $table) {
            $table->unique(['employee_id', 'leave_type_id'], 'leave_balances_employee_type_unique');
            $table->dropUnique('leave_balances_employee_type_year_unique');
            $table->dropColumn('year');
        });

        Schema::table('leave_transactions', function (Blueprint $table) {
            $table->dropColumn('year');
        });
    }
};
