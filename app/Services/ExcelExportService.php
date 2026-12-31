<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExcelExportService
{
    public function __construct(protected DailyHrDashboardService $dashboardService)
    {
    }

    /**
     * Export genuine .xlsx matching the exact layout, colors, and live formulas of Daily_HR_Dashboard_Khmer_English.xlsx
     */
    public function exportDailyDashboardXlsx(string $date, ?int $branchId = null): StreamedResponse
    {
        $data = $this->dashboardService->getDashboardData($date, $branchId);
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Daily HR Dashboard');

        $navy = '142C50';
        $gold = 'D8B45C';
        $blueInput = 'EAF3FF';
        $borderColor = 'CBD5E1';

        // Column widths
        $widths = [
            'A' => 7,
            'B' => 46,
            'C' => 18,
            'D' => 14,
            'E' => 16,
            'F' => 16,
            'G' => 12,
            'H' => 26,
            'I' => 12,
        ];
        foreach ($widths as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }

        // Title Banner
        $sheet->mergeCells('A1:I1');
        $sheet->setCellValue('A1', "ផ្ទាំងត្រួតពិនិត្យធនធានមនុស្សប្រចាំថ្ងៃ — របាយការណ៍\nDAILY HR DASHBOARD | DAILY REPORT");
        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $navy]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(40);

        // Metadata row
        $sheet->setCellValue('A2', "ក្រុមហ៊ុន\nCompany");
        $sheet->mergeCells('B2:C2');
        $sheet->setCellValue('B2', $data['report']->company_name);
        $sheet->setCellValue('D2', "កាលបរិច្ឆេទ\nDate");
        $sheet->mergeCells('E2:F2');
        $sheet->setCellValue('E2', $date);
        $sheet->setCellValue('G2', "រៀបចំដោយ\nPrepared by");
        $sheet->mergeCells('H2:I2');
        $sheet->setCellValue('H2', $data['report']->prepared_by);
        $sheet->getStyle('A2:I2')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
        $sheet->getStyle('A2')->getFont()->setBold(true);
        $sheet->getStyle('D2')->getFont()->setBold(true);
        $sheet->getStyle('G2')->getFont()->setBold(true);
        $sheet->getRowDimension(2)->setRowHeight(30);

        // Instruction banner
        $sheet->mergeCells('A3:I3');
        $sheet->setCellValue('A3', "បញ្ចូលតួលេខគោលដៅ និងលទ្ធផលក្នុងក្រឡាពណ៌ខៀវ។ Max = តិចល្អ; Min = ច្រើនល្អ។\nEnter numerical targets and actuals in blue cells. Max = lower is better; Min = higher is better.");
        $sheet->getStyle('A3:I3')->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '1E293B']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $gold]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);
        $sheet->getRowDimension(3)->setRowHeight(32);

        // Table Header Row
        $headers = [
            'A4' => "ល.រ.\nNo.",
            'B4' => "សូចនាករធនធានមនុស្ស\nHR indicator",
            'C4' => "ឯកតា\nUnit",
            'D4' => "គោលដៅ\nTarget",
            'E4' => "លទ្ធផលជាក់ស្តែង\nActual",
            'F4' => "លទ្ធផលធៀបគោលដៅ\nActual / target",
            'G4' => "គម្លាត\nGap",
            'H4' => "ស្ថានភាព\nStatus",
            'I4' => "ទិសដៅ\nDirection",
        ];
        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }
        $sheet->getStyle('A4:I4')->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $navy]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);
        $sheet->getRowDimension(4)->setRowHeight(34);

        $rowNum = 5;
        foreach ($data['sections'] as $section) {
            $sheet->mergeCells("A{$rowNum}:I{$rowNum}");
            $sheet->setCellValue("A{$rowNum}", "{$section['name_km']} / {$section['name_en']}");
            $sheet->getStyle("A{$rowNum}:I{$rowNum}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '1E293B']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $gold]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getRowDimension($rowNum)->setRowHeight(24);
            $rowNum++;

            foreach ($section['rows'] as $row) {
                $ind = $row['indicator'];
                $sheet->setCellValue("A{$rowNum}", $ind->number);
                $sheet->setCellValue("B{$rowNum}", "{$ind->name_km}\n{$ind->name_en}");
                $sheet->setCellValue("C{$rowNum}", "{$ind->unit_km} / {$ind->unit_en}");
                $sheet->setCellValue("D{$rowNum}", $row['target']);
                $sheet->setCellValue("E{$rowNum}", $row['actual']);
                $sheet->setCellValue("F{$rowNum}", "=IF(OR(COUNT(D{$rowNum}:E{$rowNum})<2,D{$rowNum}=0),\"\",E{$rowNum}/D{$rowNum})");
                $sheet->setCellValue("G{$rowNum}", "=IF(COUNT(D{$rowNum}:E{$rowNum})<2,\"\",E{$rowNum}-D{$rowNum})");
                $sheet->setCellValue("H{$rowNum}", "=IF(COUNT(D{$rowNum}:E{$rowNum})<2,\"\",IF(I{$rowNum}=\"Info\",\"បានកត់ត្រា / Recorded\",IF(OR(AND(I{$rowNum}=\"Min\",E{$rowNum}>=D{$rowNum}),AND(I{$rowNum}=\"Max\",E{$rowNum}<=D{$rowNum})),\"សម្រេច / Achieved\",IF(ABS(E{$rowNum}-D{$rowNum})<=D{$rowNum}*0.05,\"តាមដាន / Monitor\",\"ត្រូវកែលម្អ / Action required\"))))");
                $sheet->setCellValue("I{$rowNum}", $ind->direction);

                $sheet->getStyle("D{$rowNum}:E{$rowNum}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($blueInput);
                $sheet->getStyle("F{$rowNum}")->getNumberFormat()->setFormatCode('0.0%');
                $sheet->getStyle("G{$rowNum}")->getNumberFormat()->setFormatCode('+0;-0;0');
                $sheet->getStyle("A{$rowNum}:I{$rowNum}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setWrapText(true);
                $sheet->getStyle("A{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("C{$rowNum}:I{$rowNum}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getRowDimension($rowNum)->setRowHeight(30);
                $rowNum++;
            }
        }

        // Section F: Leave Breakdown
        $sheet->mergeCells("A{$rowNum}:I{$rowNum}");
        $sheet->setCellValue("A{$rowNum}", 'ច. ប្រភេទការឈប់សម្រាកដែលបានអនុម័ត (ព័ត៌មានប៉ុណ្ណោះ) / Approved leave breakdown (information only)');
        $sheet->getStyle("A{$rowNum}:I{$rowNum}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '1E293B']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $gold]],
        ]);
        $rowNum++;

        $sheet->setCellValue("B{$rowNum}", "ប្រភេទការឈប់សម្រាក / Leave type");
        $sheet->setCellValue("C{$rowNum}", "ឯកតា / Unit");
        $sheet->setCellValue("D{$rowNum}", "បុគ្គលិក / Staff");
        $sheet->setCellValue("E{$rowNum}", "ចំនួនថ្ងៃសរុប / Person-days");
        $sheet->getStyle("A{$rowNum}:I{$rowNum}")->getFont()->setBold(true);
        $rowNum++;

        $leaveStart = $rowNum;
        foreach ($data['leaveBreakdown'] as $item) {
            $sheet->setCellValue("B{$rowNum}", "{$item['type']->name_km}\n{$item['type']->name_en}");
            $sheet->setCellValue("C{$rowNum}", 'ចំនួន / Count');
            $sheet->setCellValue("D{$rowNum}", $item['staff']);
            $sheet->setCellValue("E{$rowNum}", $item['person_days']);
            $sheet->getStyle("D{$rowNum}:E{$rowNum}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($blueInput);
            $sheet->getStyle("B{$rowNum}:E{$rowNum}")->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getRowDimension($rowNum)->setRowHeight(26);
            $rowNum++;
        }
        $leaveEnd = $rowNum - 1;
        $sheet->setCellValue("B{$rowNum}", "សរុបការឈប់សម្រាកដែលបានអនុម័ត / Total approved leave");
        $sheet->setCellValue("D{$rowNum}", "=SUM(D{$leaveStart}:D{$leaveEnd})");
        $sheet->setCellValue("E{$rowNum}", "=SUM(E{$leaveStart}:E{$leaveEnd})");
        $sheet->getStyle("A{$rowNum}:I{$rowNum}")->getFont()->setBold(true);
        $rowNum += 2;

        // Section G: Corrective Actions
        $sheet->mergeCells("A{$rowNum}:I{$rowNum}");
        $sheet->setCellValue("A{$rowNum}", 'ឆ. វិធានការកែលម្អ និងតាមដាន / Corrective actions & follow-up');
        $sheet->getStyle("A{$rowNum}:I{$rowNum}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '1E293B']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $gold]],
        ]);
        $rowNum++;

        $sheet->setCellValue("B{$rowNum}", "បញ្ហា / វិធានការ\nProblem / action");
        $sheet->setCellValue("C{$rowNum}", "អ្នកទទួលខុសត្រូវ\nOwner");
        $sheet->setCellValue("D{$rowNum}", "កាលកំណត់\nDeadline");
        $sheet->setCellValue("E{$rowNum}", "ស្ថានភាព\nStatus");
        $sheet->getStyle("A{$rowNum}:I{$rowNum}")->getFont()->setBold(true);
        $sheet->getRowDimension($rowNum)->setRowHeight(28);
        $rowNum++;

        foreach ($data['correctiveActions'] as $action) {
            $stMeta = \App\Support\HrProcedures::statusInfo($action->status);
            $empLabel = $action->employee ? " ({$action->employee->full_name})" : '';
            $refLabel = $action->warning_ref ? " [{$action->warning_ref}]" : '';
            $sheet->setCellValue("B{$rowNum}", $action->problem_action . $empLabel . $refLabel);
            $sheet->setCellValue("C{$rowNum}", $action->owner);
            $sheet->setCellValue("D{$rowNum}", $action->deadline);
            $sheet->setCellValue("E{$rowNum}", "{$stMeta['km']} / {$stMeta['en']}");
            $sheet->getStyle("B{$rowNum}:E{$rowNum}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($blueInput);
            $sheet->getStyle("E{$rowNum}")->getAlignment()->setWrapText(true);
            $rowNum++;
        }

        // Apply subtle borders over the whole table
        $sheet->getStyle("A4:I" . ($rowNum - 1))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB($borderColor);
        $sheet->freezePane('A5');

        $filename = "Daily_HR_Dashboard_{$date}.xlsx";

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Export UTF-8 BOM CSV so Khmer characters open cleanly in Microsoft Excel.
     */
    public function exportDailyDashboardCsv(string $date, ?int $branchId = null): StreamedResponse
    {
        $data = $this->dashboardService->getDashboardData($date, $branchId);
        $filename = "Daily_HR_Dashboard_{$date}.csv";

        return response()->streamDownload(function () use ($data, $date) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for Excel Khmer rendering
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['Daily HR Dashboard', $data['report']->company_name, 'Date', $date, 'Prepared by', $data['report']->prepared_by]);
            fputcsv($out, ['No.', 'Section', 'HR Indicator (KM)', 'HR Indicator (EN)', 'Unit (KM)', 'Unit (EN)', 'Target', 'Actual', 'Actual / Target', 'Gap', 'Status (KM)', 'Status (EN)', 'Direction']);

            foreach ($data['sections'] as $section) {
                foreach ($section['rows'] as $row) {
                    $ind = $row['indicator'];
                    fputcsv($out, [
                        $ind->number,
                        $section['name_en'],
                        $ind->name_km,
                        $ind->name_en,
                        $ind->unit_km,
                        $ind->unit_en,
                        $row['target'],
                        $row['actual'],
                        $row['eval']['ratio_display'],
                        $row['eval']['gap_display'],
                        $row['eval']['status_km'],
                        $row['eval']['status_en'],
                        $ind->direction,
                    ]);
                }
            }

            fputcsv($out, []);
            fputcsv($out, ['Approved Leave Breakdown (Information Only)', 'Leave Type (KM)', 'Leave Type (EN)', 'Staff', 'Person-days']);
            foreach ($data['leaveBreakdown'] as $item) {
                fputcsv($out, ['', $item['type']->name_km, $item['type']->name_en, $item['staff'], $item['person_days']]);
            }
            fputcsv($out, ['', 'Total approved leave', 'Total approved leave', $data['totalLeaveStaff'], $data['totalLeaveDays']]);

            fputcsv($out, []);
            fputcsv($out, ['Corrective Actions & Follow-up', 'Problem / Action', 'Owner', 'Deadline', 'Status']);
            foreach ($data['correctiveActions'] as $action) {
                $stMeta = \App\Support\HrProcedures::statusInfo($action->status);
                fputcsv($out, ['', $action->problem_action, $action->owner, $action->deadline, "{$stMeta['km']} / {$stMeta['en']}"]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
