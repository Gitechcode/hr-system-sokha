<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Extend users with HR role & preferences
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('officer')->after('password'); // admin, officer, manager
            $table->string('job_title')->nullable()->after('role');
            $table->string('preferred_locale', 10)->default('both')->after('job_title'); // both, en, km
        });

        Schema::create('company_settings', function (Blueprint $table) {
            $table->id();
            $table->string('company_name')->default('Sokha HR Company');
            $table->string('company_name_km')->nullable()->default('ក្រុមហ៊ុន សុខា');
            $table->string('company_code', 40)->default('SHR-2026');
            $table->string('default_prepared_by')->default('HR Officer');
            $table->string('default_work_start', 10)->default('08:00');
            $table->string('default_work_end', 10)->default('17:00');
            $table->unsignedInteger('late_grace_minutes')->default(0);
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });

        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name_en');
            $table->string('name_km')->nullable();
            $table->string('location')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name_en');
            $table->string('name_km')->nullable();
            $table->string('manager_name')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_code', 30)->unique();
            $table->string('full_name');
            $table->string('full_name_km')->nullable();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->string('position');
            $table->string('position_km')->nullable();
            $table->string('gender', 15)->nullable(); // male, female, other
            $table->string('phone', 40)->nullable();
            $table->string('email')->nullable();
            $table->date('hire_date')->nullable();
            $table->string('status', 20)->default('active'); // active, probation, on_leave, resigned
            $table->boolean('is_scheduled_default')->default(true);
            $table->string('shift_start', 10)->default('08:00');
            $table->string('shift_end', 10)->default('17:00');
            $table->string('emergency_contact')->nullable();
            $table->text('address')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->date('work_date')->index();
            $table->boolean('is_scheduled')->default(true);
            $table->string('status', 25)->default('present'); // present, late, absent, leave, day_off, holiday, not_started
            $table->string('check_in', 10)->nullable(); // HH:MM
            $table->string('check_out', 10)->nullable(); // HH:MM
            $table->string('check_in_tag', 20)->nullable(); // early, good, late
            $table->unsignedInteger('late_minutes')->default(0);
            $table->boolean('early_departure_unauthorized')->default(false);
            $table->boolean('report_submitted')->default(false);
            $table->unsignedInteger('tasks_completed')->default(0);
            $table->boolean('achieved_daily_kpi')->default(false);
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['employee_id', 'work_date']);
        });

        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name_en');
            $table->string('name_km');
            $table->decimal('default_days_per_year', 5, 1)->default(0);
            $table->boolean('is_paid')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('leave_type_id')->constrained()->restrictOnDelete();
            $table->date('start_date')->index();
            $table->date('end_date')->index();
            $table->decimal('days_count', 5, 2)->default(1);
            $table->text('reason')->nullable();
            $table->string('status', 20)->default('pending'); // pending, approved, rejected, cancelled
            $table->boolean('properly_authorized')->default(false);
            $table->date('processed_date')->nullable()->index();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('authorization_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('discipline_cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->date('incident_date')->index();
            $table->string('category', 30); // internal_rule, phone_usage, dress_code, conduct, other
            $table->string('severity', 15)->default('medium'); // low, medium, high
            $table->text('description');
            $table->text('action_taken')->nullable();
            $table->string('status', 20)->default('open'); // open, followed_up, closed
            $table->date('followed_up_date')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('coaching_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->date('session_date')->index();
            $table->string('coach_name');
            $table->string('topic');
            $table->text('summary')->nullable();
            $table->text('action_plan')->nullable();
            $table->string('status', 20)->default('completed'); // planned, completed
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('hr_operations_logs', function (Blueprint $table) {
            $table->id();
            $table->date('log_date')->index();
            $table->string('category', 30); // interview, onboarding, hr_request, daily_report
            $table->string('title');
            $table->string('reference_person')->nullable();
            $table->string('status', 20)->default('completed'); // pending, completed
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('hr_indicators', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->unsignedInteger('number');
            $table->string('section_code', 5); // A, B, C, D, E
            $table->string('section_name_km');
            $table->string('section_name_en');
            $table->string('name_km');
            $table->string('name_en');
            $table->string('unit_km');
            $table->string('unit_en');
            $table->string('direction', 10); // Info, Min, Max
            $table->decimal('default_target', 10, 2)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('daily_hr_reports', function (Blueprint $table) {
            $table->id();
            $table->date('report_date')->unique();
            $table->string('company_name');
            $table->string('prepared_by');
            $table->string('status', 20)->default('draft'); // draft, submitted
            $table->timestamp('submitted_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('daily_hr_indicator_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_hr_report_id')->constrained()->cascadeOnDelete();
            $table->foreignId('hr_indicator_id')->constrained()->cascadeOnDelete();
            $table->decimal('target_value', 10, 2)->nullable();
            $table->decimal('actual_value', 10, 2)->nullable();
            $table->boolean('is_manual_override')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['daily_hr_report_id', 'hr_indicator_id'], 'daily_report_indicator_unique');
        });

        Schema::create('corrective_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_hr_report_id')->nullable()->constrained()->nullOnDelete();
            $table->date('report_date')->index();
            $table->string('problem_action');
            $table->string('owner');
            $table->string('deadline', 100);
            $table->string('status', 25)->default('Open'); // Open, In Progress, Completed, Overdue
            $table->string('priority', 15)->default('medium'); // low, medium, high
            $table->text('resolution_notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('corrective_actions');
        Schema::dropIfExists('daily_hr_indicator_values');
        Schema::dropIfExists('daily_hr_reports');
        Schema::dropIfExists('hr_indicators');
        Schema::dropIfExists('hr_operations_logs');
        Schema::dropIfExists('coaching_sessions');
        Schema::dropIfExists('discipline_cases');
        Schema::dropIfExists('leave_requests');
        Schema::dropIfExists('leave_types');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('branches');
        Schema::dropIfExists('company_settings');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'job_title', 'preferred_locale']);
        });
    }
};
