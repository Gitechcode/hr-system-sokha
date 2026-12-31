<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->unsignedInteger('xp_points')->default(0)->after('punctuality_streak');
            $table->date('last_spin_date')->nullable()->after('xp_points');
            $table->string('last_spin_prize', 160)->nullable()->after('last_spin_date');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['xp_points', 'last_spin_date', 'last_spin_prize']);
        });
    }
};
