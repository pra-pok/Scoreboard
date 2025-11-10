<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update the enum type to include 'field_goal'
        // Using raw SQL for MySQL enum modification
        DB::statement("ALTER TABLE events MODIFY COLUMN type ENUM('goal', 'foul', 'half_time', 'field_goal') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original enum
        DB::statement("ALTER TABLE events MODIFY COLUMN type ENUM('goal', 'foul', 'half_time') NOT NULL");
    }
};
