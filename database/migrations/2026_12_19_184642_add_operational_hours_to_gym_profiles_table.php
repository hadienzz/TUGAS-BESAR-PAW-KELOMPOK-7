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
        Schema::table('gym_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('gym_profiles', 'operational_hours')) {
                $table->string('operational_hours')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gym_profiles', function (Blueprint $table) {
            if (Schema::hasColumn('gym_profiles', 'operational_hours')) {
                $table->dropColumn('operational_hours');
            }
        });
    }
};