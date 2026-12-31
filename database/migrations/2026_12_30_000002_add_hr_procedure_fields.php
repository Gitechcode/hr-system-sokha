<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('corrective_actions', function (Blueprint $table) {
            $table->foreignId('employee_id')->nullable()->after('daily_hr_report_id')->constrained()->nullOnDelete();
            $table->string('hr_procedure', 40)->nullable()->after('priority');
            $table->string('warning_ref', 50)->nullable()->after('hr_procedure');
        });

        Schema::table('discipline_cases', function (Blueprint $table) {
            $table->string('hr_procedure', 40)->nullable()->after('severity');
            $table->string('warning_ref', 50)->nullable()->after('hr_procedure');
            $table->date('meeting_date')->nullable()->after('warning_ref');
            $table->string('expected_improvement', 500)->nullable()->after('action_taken');
        });
    }

    public function down(): void
    {
        Schema::table('corrective_actions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('employee_id');
            $table->dropColumn(['hr_procedure', 'warning_ref']);
        });

        Schema::table('discipline_cases', function (Blueprint $table) {
            $table->dropColumn(['hr_procedure', 'warning_ref', 'meeting_date', 'expected_improvement']);
        });
    }
};
