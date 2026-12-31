<?php

namespace App\Support;

use App\Models\LeaveType;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class SmartLeaveParser
{
    /**
     * Parse a natural Khmer or English 1-line leave request into structured fields.
     * Examples:
     *  - "សុំឈប់ស្អែកព្រោះឈឺ" -> Sick Leave, tomorrow, 1 day
     *  - "សុំឈប់ 2 ថ្ងៃ ចាប់ពីថ្ងៃស្អែក ទៅស្រុក" -> Annual Leave, tomorrow..+1, 2 days
     *  - "Leave tomorrow fever" -> Sick Leave, tomorrow, 1 day
     */
    public static function parse(string $text, Collection $leaveTypes, string $tz = 'Asia/Phnom_Penh'): array
    {
        $raw = trim($text);
        $lower = mb_strtolower($raw);
        $today = Carbon::today($tz);

        // 1. Detect start date
        $startDate = $today->copy();
        if (str_contains($lower, 'ខានស្អែក') || str_contains($lower, 'day after tomorrow')) {
            $startDate->addDays(2);
        } elseif (str_contains($lower, 'ស្អែក') || str_contains($lower, 'tomorrow')) {
            $startDate->addDay();
        } elseif (str_contains($lower, 'ថ្ងៃនេះ') || str_contains($lower, 'today')) {
            // keep today
        } elseif (preg_match('/(\d{4}-\d{2}-\d{2})/', $raw, $m)) {
            $startDate = Carbon::parse($m[1], $tz);
        } elseif (preg_match('/(\d{1,2})[\/\-](\d{1,2})/', $raw, $m)) {
            $candidate = Carbon::create($today->year, (int) $m[2], (int) $m[1], 0, 0, 0, $tz);
            if ($candidate->lt($today)) {
                $candidate->addYear();
            }
            $startDate = $candidate;
        }

        // 2. Detect duration (days)
        $days = 1;
        if (preg_match('/(\d+)\s*(?:ថ្ងៃ|day|days|d\b)/iu', $raw, $m)) {
            $days = max(1, min(30, (int) $m[1]));
        } elseif (str_contains($raw, '២ថ្ងៃ') || str_contains($raw, '២ ថ្ងៃ')) {
            $days = 2;
        } elseif (str_contains($raw, '៣ថ្ងៃ') || str_contains($raw, '៣ ថ្ងៃ')) {
            $days = 3;
        }
        $endDate = $startDate->copy()->addDays($days - 1);

        // 3. Detect leave type keyword
        $targetCode = 'annual';
        $typeKeywords = [
            'sick' => ['ឈឺ', 'គ្រុន', 'ក្ដៅខ្លួន', 'មន្ទីរពេទ្យ', 'ពេទ្យ', 'sick', 'fever', 'ill', 'doctor', 'hospital', 'cold'],
            'emergency' => ['បន្ទាន់', 'គ្រួសារ', 'ឧបទ្ទវហេតុ', 'emergency', 'urgent'],
            'maternity' => ['សម្រាលកូន', 'ផ្ទៃពោះ', 'maternity'],
            'special' => ['រៀបការ', 'បុណ្យ', 'ភ្ជុំ', 'wedding', 'funeral', 'special'],
            'unpaid' => ['អត់ប្រាក់', 'គ្មានប្រាក់', 'unpaid'],
            'annual' => ['ទៅស្រុក', 'ដើរលេង', 'សម្រាក', 'ប្រចាំឆ្នាំ', 'annual', 'vacation', 'rest', 'trip'],
        ];

        foreach ($typeKeywords as $code => $words) {
            foreach ($words as $w) {
                if (mb_strpos($lower, $w) !== false) {
                    $targetCode = $code;
                    break 2;
                }
            }
        }

        $matchedType = $leaveTypes->first(function (LeaveType $lt) use ($targetCode) {
            $name = mb_strtolower($lt->name_en . ' ' . $lt->code);
            return str_contains($name, $targetCode);
        }) ?? $leaveTypes->first();

        return [
            'leave_type_id' => $matchedType?->id,
            'leave_type_name' => $matchedType?->name_en ?? 'Leave',
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'days_count' => $days,
            'reason' => $raw,
        ];
    }
}
