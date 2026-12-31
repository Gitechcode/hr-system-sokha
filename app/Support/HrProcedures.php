<?php

namespace App\Support;

class HrProcedures
{
    /**
     * Global HR Progressive Discipline & Employee Relations statuses/procedures
     * aligned with SHRM / ILO / Cambodian Labor Law due-process standards.
     *
     * Key => [en, km, badge, step]
     */
    public static function statuses(): array
    {
        return [
            'Open' => [
                'en' => 'Open',
                'km' => 'បើកករណី',
                'badge' => 'status-action',
                'step' => 0,
            ],
            'Call for Meeting' => [
                'en' => 'Call for Meeting',
                'km' => 'កោះហៅប្រជុំពិភាក្សា',
                'badge' => 'status-recorded',
                'step' => 1,
            ],
            'Verbal Counseling' => [
                'en' => 'Verbal Counseling',
                'km' => 'ណែនាំផ្ទាល់មាត់',
                'badge' => 'status-recorded',
                'step' => 2,
            ],
            'Written Warning (1st)' => [
                'en' => 'Written Warning (1st)',
                'km' => 'លិខិតព្រមានលើកទី១',
                'badge' => 'status-monitor',
                'step' => 3,
            ],
            'Final Written Warning' => [
                'en' => 'Final Written Warning',
                'km' => 'លិខិតព្រមានចុងក្រោយ',
                'badge' => 'status-action',
                'step' => 4,
            ],
            'PIP' => [
                'en' => 'PIP (Improvement Plan)',
                'km' => 'ផែនការកែលម្អលទ្ធផលការងារ',
                'badge' => 'status-monitor',
                'step' => 5,
            ],
            'HR Investigation' => [
                'en' => 'HR Investigation',
                'km' => 'ស៊ើបអង្កេតតាមនីតិវិធី HR',
                'badge' => 'status-monitor',
                'step' => 6,
            ],
            'Suspension' => [
                'en' => 'Suspension',
                'km' => 'ព្យួរការងារបណ្ដោះអាសន្ន',
                'badge' => 'status-action',
                'step' => 7,
            ],
            'Termination Review' => [
                'en' => 'Termination Review',
                'km' => 'ពិនិត្យបញ្ចប់កិច្ចសន្យា',
                'badge' => 'status-action',
                'step' => 8,
            ],
            'In Progress' => [
                'en' => 'In Progress',
                'km' => 'កំពុងដំណើរការ',
                'badge' => 'status-monitor',
                'step' => 9,
            ],
            'Followed Up' => [
                'en' => 'Followed Up',
                'km' => 'បានតាមដាន',
                'badge' => 'status-recorded',
                'step' => 10,
            ],
            'Completed' => [
                'en' => 'Completed',
                'km' => 'បានបញ្ចប់',
                'badge' => 'status-achieved',
                'step' => 11,
            ],
            'Overdue' => [
                'en' => 'Overdue',
                'km' => 'ហួសកាលកំណត់',
                'badge' => 'status-action',
                'step' => 12,
            ],
        ];
    }

    /**
     * Formal HR action types for Discipline Cases.
     */
    public static function disciplineActions(): array
    {
        return [
            'call_meeting' => [
                'en' => 'Call for HR Meeting',
                'km' => 'កោះហៅជួបប្រជុំ HR',
                'badge' => 'status-recorded',
                'letter_title_km' => 'លិខិតកោះហៅជួបប្រជុំពិភាក្សា',
                'letter_title_en' => 'NOTICE TO ATTEND HR MEETING',
            ],
            'verbal_counseling' => [
                'en' => 'Verbal Counseling',
                'km' => 'ការណែនាំផ្ទាល់មាត់',
                'badge' => 'status-recorded',
                'letter_title_km' => 'កំណត់ហេតុណែនាំផ្ទាល់មាត់',
                'letter_title_en' => 'VERBAL COUNSELING RECORD',
            ],
            'written_warning_1' => [
                'en' => '1st Written Warning Letter',
                'km' => 'លិខិតព្រមានជាលាយលក្ខណ៍អក្សរ (លើកទី១)',
                'badge' => 'status-monitor',
                'letter_title_km' => 'លិខិតព្រមានជាលាយលក្ខណ៍អក្សរ (លើកទី១)',
                'letter_title_en' => 'FIRST WRITTEN WARNING LETTER',
            ],
            'final_warning' => [
                'en' => 'Final Written Warning Letter',
                'km' => 'លិខិតព្រមានចុងក្រោយ',
                'badge' => 'status-action',
                'letter_title_km' => 'លិខិតព្រមានជាលាយលក្ខណ៍អក្សរ ចុងក្រោយ',
                'letter_title_en' => 'FINAL WRITTEN WARNING LETTER',
            ],
            'pip' => [
                'en' => 'Performance Improvement Plan (PIP)',
                'km' => 'ផែនការកែលម្អលទ្ធផលការងារ (PIP)',
                'badge' => 'status-monitor',
                'letter_title_km' => 'លិខិតដាក់ផែនការកែលម្អលទ្ធផលការងារ (PIP)',
                'letter_title_en' => 'PERFORMANCE IMPROVEMENT PLAN NOTICE',
            ],
            'investigation' => [
                'en' => 'HR Investigation',
                'km' => 'នីតិវិធីស៊ើបអង្កេត HR',
                'badge' => 'status-monitor',
                'letter_title_km' => 'លិខិតជូនដំណឹងស្តីពីការស៊ើបអង្កេត',
                'letter_title_en' => 'NOTICE OF HR INVESTIGATION',
            ],
            'suspension' => [
                'en' => 'Temporary Suspension',
                'km' => 'ព្យួរការងារបណ្ដោះអាសន្ន',
                'badge' => 'status-action',
                'letter_title_km' => 'លិខិតព្យួរការងារបណ្ដោះអាសន្ន',
                'letter_title_en' => 'NOTICE OF TEMPORARY SUSPENSION',
            ],
            'termination_review' => [
                'en' => 'Termination Review (Due Process)',
                'km' => 'ពិនិត្យនីតិវិធីបញ្ចប់កិច្ចសន្យា',
                'badge' => 'status-action',
                'letter_title_km' => 'លិខិតជូនដំណឹងពិនិត្យបញ្ចប់កិច្ចសន្យា',
                'letter_title_en' => 'TERMINATION REVIEW NOTICE',
            ],
        ];
    }

    public static function statusKeys(): array
    {
        return array_keys(self::statuses());
    }

    public static function statusInfo(string $status): array
    {
        $all = self::statuses();
        return $all[$status] ?? [
            'en' => $status,
            'km' => $status,
            'badge' => 'status-pending',
            'step' => 99,
        ];
    }

    public static function actionInfo(?string $code): array
    {
        $all = self::disciplineActions();
        if ($code && isset($all[$code])) {
            return $all[$code];
        }
        return [
            'en' => 'HR Action',
            'km' => 'នីតិវិធី HR',
            'badge' => 'status-pending',
            'letter_title_km' => 'លិខិតជូនដំណឹងផ្នែកធនធានមនុស្ស',
            'letter_title_en' => 'OFFICIAL HR NOTICE',
        ];
    }

    /**
     * Quick lookup of progressive HR statuses for Discipline Case status column too.
     */
    public static function disciplineStatuses(): array
    {
        return [
            'open' => ['en' => 'Open', 'km' => 'បើកករណី', 'badge' => 'status-action'],
            'meeting_scheduled' => ['en' => 'Call for Meeting', 'km' => 'កោះហៅជួបប្រជុំ', 'badge' => 'status-recorded'],
            'warning_issued' => ['en' => 'Warning Letter Issued', 'km' => 'បានចេញលិខិតព្រមាន', 'badge' => 'status-monitor'],
            'final_warning' => ['en' => 'Final Warning Issued', 'km' => 'បានចេញលិខិតព្រមានចុងក្រោយ', 'badge' => 'status-action'],
            'pip' => ['en' => 'Under PIP', 'km' => 'កំពុងអនុវត្ត PIP', 'badge' => 'status-monitor'],
            'investigation' => ['en' => 'Under Investigation', 'km' => 'កំពុងស៊ើបអង្កេត', 'badge' => 'status-monitor'],
            'suspended' => ['en' => 'Suspended', 'km' => 'ព្យួរការងារ', 'badge' => 'status-action'],
            'followed_up' => ['en' => 'Followed Up', 'km' => 'បានតាមដាន', 'badge' => 'status-recorded'],
            'closed' => ['en' => 'Closed / Resolved', 'km' => 'បានបិទករណី', 'badge' => 'status-achieved'],
        ];
    }
}
