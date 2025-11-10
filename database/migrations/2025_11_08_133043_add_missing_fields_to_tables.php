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
        // Add duration to leagues if it doesn't exist
        if (!Schema::hasColumn('leagues', 'duration')) {
            Schema::table('leagues', function (Blueprint $table) {
                $table->integer('duration')->nullable()->after('name');
            });
        }

        // Add missing fields to teams if they don't exist
        if (!Schema::hasColumn('teams', 'field_goal_score')) {
            Schema::table('teams', function (Blueprint $table) {
                $table->integer('field_goal_score')->default(0)->after('losses');
            });
        }

        if (!Schema::hasColumn('teams', 'final_score')) {
            Schema::table('teams', function (Blueprint $table) {
                $table->integer('final_score')->default(0)->after('field_goal_score');
            });
        }

        if (!Schema::hasColumn('teams', 'halftime_alert_duration')) {
            Schema::table('teams', function (Blueprint $table) {
                $table->integer('halftime_alert_duration')->default(15)->after('final_score');
            });
        }

        // Add field_goal to events type enum if needed
        Schema::table('events', function (Blueprint $table) {
            // Check if we need to modify the enum
            // Note: Laravel doesn't support direct enum modification easily
            // We'll handle this by checking the database structure
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('leagues', 'duration')) {
            Schema::table('leagues', function (Blueprint $table) {
                $table->dropColumn('duration');
            });
        }

        if (Schema::hasColumn('teams', 'halftime_alert_duration')) {
            Schema::table('teams', function (Blueprint $table) {
                $table->dropColumn('halftime_alert_duration');
            });
        }

        if (Schema::hasColumn('teams', 'final_score')) {
            Schema::table('teams', function (Blueprint $table) {
                $table->dropColumn('final_score');
            });
        }

        if (Schema::hasColumn('teams', 'field_goal_score')) {
            Schema::table('teams', function (Blueprint $table) {
                $table->dropColumn('field_goal_score');
            });
        }
    }
};
