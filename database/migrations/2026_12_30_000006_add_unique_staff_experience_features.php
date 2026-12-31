<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->string('mood', 20)->nullable()->after('check_in_photo'); // happy, neutral, tired, unwell
            $table->string('daily_goal', 140)->nullable()->after('mood');
            $table->boolean('goal_done')->default(false)->after('daily_goal');
            $table->boolean('used_late_pass')->default(false)->after('goal_done');
            $table->unsignedTinyInteger('traffic_eta_minutes')->nullable()->after('used_late_pass');
            $table->string('traffic_note', 120)->nullable()->after('traffic_eta_minutes');
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->unsignedInteger('late_pass_balance')->default(1)->after('is_scheduled_default');
            $table->unsignedInteger('punctuality_streak')->default(0)->after('late_pass_balance');
        });

        Schema::create('kudos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('to_employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('badge', 30)->default('coffee'); // coffee, helper, star, teamwork
            $table->string('message', 180)->nullable();
            $table->date('kudos_date');
            $table->timestamps();

            $table->index(['to_employee_id', 'kudos_date']);
            $table->index(['from_employee_id', 'kudos_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kudos');

        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['late_pass_balance', 'punctuality_streak']);
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn([
                'mood',
                'daily_goal',
                'goal_done',
                'used_late_pass',
                'traffic_eta_minutes',
                'traffic_note',
            ]);
        });
    }
};
