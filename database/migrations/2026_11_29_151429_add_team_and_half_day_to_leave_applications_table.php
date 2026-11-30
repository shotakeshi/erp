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
        Schema::table('leave_applications', function (Blueprint $table) {
            $table->foreignId('team_id')
                ->nullable()
                ->after('employee_id')
                ->constrained('teams')
                ->restrictOnDelete();

            $table->boolean('is_half_day')->default(false)->after('days');

            // morning, afternoon
            $table->string('half_day_session', 20)->nullable()->after('is_half_day');

            $table->index(
                ['team_id', 'status'],
                'leave_applications_team_status_idx'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leave_applications', function (Blueprint $table) {
            $table->dropForeign(['team_id']);
            $table->dropIndex('leave_applications_team_status_idx');
            $table->dropColumn(['team_id', 'is_half_day', 'half_day_session']);
        });
    }
};
