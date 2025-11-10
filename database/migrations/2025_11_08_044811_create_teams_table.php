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
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('field_side', ['home','away'])->default('home');
            $table->integer('wins')->default(0);
            $table->integer('losses')->default(0);
            $table->integer('field_goal_score')->default(0);
            $table->integer('final_score')->default(0);
            $table->integer('halftime_alert_duration')->default(15); // Duration in minutes
            $table->foreignId('league_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
