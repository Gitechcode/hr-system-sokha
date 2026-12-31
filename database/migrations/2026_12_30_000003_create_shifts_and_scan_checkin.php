<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name_en');
            $table->string('name_km')->nullable();
            $table->string('start_time', 10)->nullable(); // HH:MM (null when flexible)
            $table->string('end_time', 10)->nullable();   // HH:MM
            $table->unsignedInteger('grace_minutes')->default(10);
            $table->boolean('is_flexible')->default(false);
            $table->boolean('is_default')->default(false);
            $table->string('color', 20)->default('#0070b8');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->foreignId('default_shift_id')->nullable()->after('is_scheduled_default')->constrained('shifts')->nullOnDelete();
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->foreignId('shift_id')->nullable()->after('work_date')->constrained('shifts')->nullOnDelete();
            $table->string('check_in_method', 25)->nullable()->after('check_in_tag'); // manual, qr_scan, kiosk_code, mobile_qr
        });

        // Pre-seed ready-to-use Shift Templates so switching 8AM-5PM <-> 10AM-7PM is 1 click
        $now = now();
        $defaultShifts = [
            [
                'code' => 'SH-0817',
                'name_en' => 'Morning Shift (8AM–5PM)',
                'name_km' => 'វេនព្រឹក (8:00–17:00)',
                'start_time' => '08:00',
                'end_time' => '17:00',
                'grace_minutes' => 0,
                'is_flexible' => false,
                'is_default' => true,
                'color' => '#0070b8',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'SH-1019',
                'name_en' => 'Mid Shift (10AM–7PM)',
                'name_km' => 'វេនកណ្តាល (10:00–19:00)',
                'start_time' => '10:00',
                'end_time' => '19:00',
                'grace_minutes' => 0,
                'is_flexible' => false,
                'is_default' => false,
                'color' => '#0d8a3e',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'SH-1322',
                'name_en' => 'Afternoon Shift (1PM–10PM)',
                'name_km' => 'វេនរសៀល (13:00–22:00)',
                'start_time' => '13:00',
                'end_time' => '22:00',
                'grace_minutes' => 0,
                'is_flexible' => false,
                'is_default' => false,
                'color' => '#f59e0b',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'SH-FLEX',
                'name_en' => 'Flexible / Open Hours',
                'name_km' => 'ម៉ោងបត់បែន (គ្មានម៉ោងកំណត់)',
                'start_time' => null,
                'end_time' => null,
                'grace_minutes' => 0,
                'is_flexible' => true,
                'is_default' => false,
                'color' => '#6c757d',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('shifts')->insert($defaultShifts);
        $morningId = DB::table('shifts')->where('code', 'SH-0817')->value('id');
        if ($morningId) {
            DB::table('employees')->whereNull('default_shift_id')->update(['default_shift_id' => $morningId]);
            DB::table('attendances')->whereNull('shift_id')->update(['shift_id' => $morningId]);
        }
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropConstrainedForeignId('shift_id');
            $table->dropColumn('check_in_method');
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->dropConstrainedForeignId('default_shift_id');
        });

        Schema::dropIfExists('shifts');
    }
};
