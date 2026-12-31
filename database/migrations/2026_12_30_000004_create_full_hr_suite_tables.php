<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add salary fields to employees for Payroll calculation
        Schema::table('employees', function (Blueprint $table) {
            $table->decimal('base_salary', 10, 2)->default(350.00)->after('shift_end');
            $table->decimal('allowance', 10, 2)->default(0.00)->after('base_salary');
        });

        // Public & Company Holidays
        Schema::create('holidays', function (Blueprint $table) {
            $table->id();
            $table->date('holiday_date')->index();
            $table->string('name_en');
            $table->string('name_km')->nullable();
            $table->boolean('is_recurring')->default(false);
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        // Overtime Requests
        Schema::create('overtimes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->date('ot_date')->index();
            $table->string('start_time', 10);
            $table->string('end_time', 10);
            $table->decimal('hours', 5, 2);
            $table->string('ot_type', 25)->default('normal_1_5'); // normal_1_5, night_2_0, holiday_2_0
            $table->decimal('multiplier', 3, 2)->default(1.50);
            $table->text('reason')->nullable();
            $table->string('status', 20)->default('pending'); // pending, approved, rejected
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Monthly Payrolls
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->string('payroll_month', 7)->index(); // YYYY-MM
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->decimal('base_salary', 10, 2)->default(0);
            $table->decimal('allowance', 10, 2)->default(0);
            $table->decimal('ot_hours', 6, 2)->default(0);
            $table->decimal('ot_pay', 10, 2)->default(0);
            $table->decimal('bonus', 10, 2)->default(0);
            $table->unsignedInteger('late_minutes_total')->default(0);
            $table->decimal('late_deduction', 10, 2)->default(0);
            $table->decimal('unpaid_leave_days', 5, 2)->default(0);
            $table->decimal('unpaid_leave_deduction', 10, 2)->default(0);
            $table->decimal('other_deduction', 10, 2)->default(0);
            $table->decimal('net_salary', 10, 2)->default(0);
            $table->string('status', 20)->default('draft'); // draft, approved, paid
            $table->date('paid_date')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('generated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['payroll_month', 'employee_id']);
        });

        // Employee Feedback & Requests
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->nullable()->constrained()->nullOnDelete();
            $table->date('submitted_date')->index();
            $table->string('category', 30)->default('suggestion'); // suggestion, complaint, equipment, welfare, other
            $table->string('subject');
            $table->text('message');
            $table->string('priority', 15)->default('medium'); // low, medium, high
            $table->string('status', 20)->default('open'); // open, reviewed, resolved
            $table->text('hr_response')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Seed realistic base salaries for existing employees based on position
        $employees = DB::table('employees')->get();
        foreach ($employees as $emp) {
            $pos = strtolower($emp->position);
            $salary = 380;
            $allowance = 25;
            if (str_contains($pos, 'lead') || str_contains($pos, 'supervisor')) {
                $salary = 750; $allowance = 80;
            } elseif (str_contains($pos, 'senior') || str_contains($pos, 'developer') || str_contains($pos, 'analyst')) {
                $salary = 650; $allowance = 60;
            } elseif (str_contains($pos, 'specialist') || str_contains($pos, 'accountant') || str_contains($pos, 'officer')) {
                $salary = 500; $allowance = 40;
            } elseif (str_contains($pos, 'executive') || str_contains($pos, 'representative')) {
                $salary = 420; $allowance = 35;
            }
            DB::table('employees')->where('id', $emp->id)->update([
                'base_salary' => $salary,
                'allowance' => $allowance,
            ]);
        }

        // Seed key Cambodia Public Holidays for current year (2026)
        $now = now();
        $holidays = [
            ['2026-01-01', 'International New Year Day', 'ទិវាចូលឆ្នាំសកល', true],
            ['2026-01-07', 'Victory over Genocide Day', 'ទិវាជ័យជម្នះលើរបបប្រល័យពូជសាសន៍', true],
            ['2026-03-08', 'International Women\'s Day', 'ទិវានារីអន្តរជាតិ', true],
            ['2026-04-14', 'Khmer New Year (Day 1)', 'ពិធីបុណ្យចូលឆ្នាំថ្មីប្រពៃណីជាតិ (ថ្ងៃទី១)', false],
            ['2026-04-15', 'Khmer New Year (Day 2)', 'ពិធីបុណ្យចូលឆ្នាំថ្មីប្រពៃណីជាតិ (ថ្ងៃទី២)', false],
            ['2026-04-16', 'Khmer New Year (Day 3)', 'ពិធីបុណ្យចូលឆ្នាំថ្មីប្រពៃណីជាតិ (ថ្ងៃទី៣)', false],
            ['2026-05-01', 'International Labor Day', 'ទិវាពលកម្មអន្តរជាតិ', true],
            ['2026-05-14', 'King\'s Birthday', 'ព្រះរាជពិធីបុណ្យចម្រើនព្រះជន្មព្រះមហាក្សត្រ', true],
            ['2026-09-24', 'Constitution Day', 'ទិវាប្រកាសរដ្ឋធម្មនុញ្ញ', true],
            ['2026-10-10', 'Pchum Ben Festival', 'ពិធីបុណ្យភ្ជុំបិណ្ឌ', false],
            ['2026-11-09', 'Independence Day', 'ទិវាបុណ្យឯករាជ្យជាតិ', true],
            ['2026-11-24', 'Water Festival (Bon Om Touk)', 'ព្រះរាជពិធីបុណ្យអុំទូក', false],
        ];
        foreach ($holidays as [$dt, $en, $km, $rec]) {
            DB::table('holidays')->insert([
                'holiday_date' => $dt,
                'name_en' => $en,
                'name_km' => $km,
                'is_recurring' => $rec,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Seed sample Overtime & Feedback items so modules feel alive immediately
        $empIds = DB::table('employees')->orderBy('id')->pluck('id')->all();
        if (count($empIds) >= 4) {
            $today = date('Y-m-d');
            DB::table('overtimes')->insert([
                [
                    'employee_id' => $empIds[0],
                    'ot_date' => $today,
                    'start_time' => '17:00',
                    'end_time' => '19:30',
                    'hours' => 2.5,
                    'ot_type' => 'normal_1_5',
                    'multiplier' => 1.50,
                    'reason' => 'Month-end sales closing report',
                    'status' => 'approved',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'employee_id' => $empIds[2],
                    'ot_date' => $today,
                    'start_time' => '17:00',
                    'end_time' => '19:00',
                    'hours' => 2.0,
                    'ot_type' => 'normal_1_5',
                    'multiplier' => 1.50,
                    'reason' => 'System server maintenance backup',
                    'status' => 'pending',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);

            DB::table('feedbacks')->insert([
                [
                    'employee_id' => $empIds[3],
                    'submitted_date' => $today,
                    'category' => 'equipment',
                    'subject' => 'Request extra barcode/QR scanner for front desk',
                    'message' => 'Morning check-in rush would be much faster with a second scanner.',
                    'priority' => 'medium',
                    'status' => 'open',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'employee_id' => $empIds[1],
                    'submitted_date' => $today,
                    'category' => 'suggestion',
                    'subject' => 'Flexible Friday 10AM–7PM shift option',
                    'message' => 'Staff appreciate the rotating shift template feature.',
                    'priority' => 'low',
                    'status' => 'reviewed',
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('feedbacks');
        Schema::dropIfExists('payrolls');
        Schema::dropIfExists('overtimes');
        Schema::dropIfExists('holidays');

        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['base_salary', 'allowance']);
        });
    }
};
