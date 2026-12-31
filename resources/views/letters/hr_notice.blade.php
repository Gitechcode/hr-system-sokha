<!DOCTYPE html>
<html lang="km">
<head>
  <meta charset="utf-8">
  <title>{{ $actionInfo['letter_title_en'] }} — {{ $refNo }}</title>
  <link rel="stylesheet" href="{{ asset('css/hr-system.css') }}">
  <style>
    body { background: #eef2f6; padding: 1.5rem; }
    .letter-sheet {
      max-width: 820px;
      margin: 0 auto;
      background: #fff;
      border: 1px solid #cbd5e1;
      border-top: 8px solid #142c50;
      padding: 2.25rem 2.5rem;
      box-shadow: 0 8px 24px rgba(0,0,0,0.08);
      color: #0f172a;
    }
    .letter-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      border-bottom: 3px solid #d8b45c;
      padding-bottom: 1rem;
      margin-bottom: 1.5rem;
    }
    .letter-title {
      text-align: center;
      margin: 1.25rem 0 1.5rem;
      padding: 0.75rem;
      background: #f8fafc;
      border: 1px solid #cbd5e1;
      border-radius: 4px;
    }
    .letter-title h1 { margin: 0; font-size: 1.2rem; color: #142c50; }
    .letter-title p { margin: 0.25rem 0 0; font-size: 0.96rem; font-weight: 700; color: #334155; }
    .letter-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 1.25rem;
      font-size: 0.9rem;
    }
    .letter-table th, .letter-table td {
      border: 1px solid #cbd5e1;
      padding: 0.55rem 0.75rem;
      text-align: left;
      vertical-align: top;
    }
    .letter-table th { width: 32%; background: #f1f5f9; color: #1e293b; }
    .letter-section { margin-bottom: 1.15rem; font-size: 0.92rem; line-height: 1.65; }
    .letter-section h3 {
      margin: 0 0 0.35rem;
      font-size: 0.92rem;
      color: #142c50;
      border-bottom: 1px solid #e2e8f0;
      padding-bottom: 0.2rem;
    }
    .sig-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.5rem;
      margin-top: 2.5rem;
      text-align: center;
      font-size: 0.85rem;
    }
    .sig-box {
      border-top: 1px solid #334155;
      padding-top: 0.5rem;
      margin-top: 3.2rem;
    }
    .policy-note {
      margin-top: 1.5rem;
      padding: 0.75rem 1rem;
      background: #fffbeb;
      border: 1px solid #fde68a;
      font-size: 0.8rem;
      color: #78350f;
      border-radius: 4px;
    }
    .print-bar {
      max-width: 820px;
      margin: 0 auto 1rem;
      display: flex;
      justify-content: flex-end;
      gap: 0.5rem;
    }
    @media print {
      body { background: #fff; padding: 0; }
      .print-bar { display: none; }
      .letter-sheet { border: 0; border-top: 6px solid #142c50; box-shadow: none; padding: 1rem 1.25rem; }
    }
  </style>
</head>
<body>
  <div class="print-bar no-print">
    <button type="button" onclick="window.print()" class="btn btn-navy">Print / Save PDF (បោះពុម្ព)</button>
    <a href="{{ $backUrl }}" class="btn btn-outline">&larr; Back</a>
  </div>

  <article class="letter-sheet">
    <header class="letter-header">
      <div>
        <div class="khmer" style="font-size:1.15rem; font-weight:800; color:#142c50;">{{ $company->company_name_km ?? 'ក្រុមហ៊ុន' }}</div>
        <div style="font-size:1.05rem; font-weight:700; color:#1e293b;">{{ $company->company_name }}</div>
        <div style="font-size:0.82rem; color:#475569;">{{ $company->address }} &bull; {{ $company->phone }}</div>
      </div>
      <div style="text-align:right; font-size:0.84rem; color:#334155;">
        <div><strong>Ref No.:</strong> {{ $refNo }}</div>
        <div><strong>Date / កាលបរិច្ឆេទ:</strong> {{ $issueDate }}</div>
        <div><strong>Status:</strong> <span class="status-pill {{ $statusInfo['badge'] }} khmer">{{ $statusInfo['km'] }} / {{ $statusInfo['en'] }}</span></div>
      </div>
    </header>

    <div class="letter-title">
      <h1 class="khmer">{{ $actionInfo['letter_title_km'] }}</h1>
      <p>{{ $actionInfo['letter_title_en'] }}</p>
    </div>

    <table class="letter-table">
      <tr>
        <th class="khmer">ឈ្មោះបុគ្គលិក / Employee Name</th>
        <td>
          <strong>{{ $employee?->full_name ?? '_________________________' }}</strong>
          @if($employee?->full_name_km) <span class="khmer">({{ $employee->full_name_km }})</span> @endif
        </td>
      </tr>
      <tr>
        <th class="khmer">អត្តលេខ / Employee ID</th>
        <td>{{ $employee?->employee_code ?? '_____________' }}</td>
      </tr>
      <tr>
        <th class="khmer">តួនាទី &amp; ផ្នែក / Position &amp; Dept</th>
        <td>{{ $employee?->position ?? '_____________' }} @if($employee?->department) &mdash; {{ $employee->department->name_en }} @endif</td>
      </tr>
      <tr>
        <th class="khmer">សាខា / Branch</th>
        <td>{{ $employee?->branch?->name_en ?? $company->company_name }}</td>
      </tr>
      @if($meetingDate)
      <tr>
        <th class="khmer">កាលបរិច្ឆេទណាត់ជួប / Meeting Date</th>
        <td><strong>{{ $meetingDate }}</strong></td>
      </tr>
      @endif
      <tr>
        <th class="khmer">កាលកំណត់កែលម្អ / Review Deadline</th>
        <td>{{ $deadline }}</td>
      </tr>
    </table>

    <section class="letter-section">
      <h3 class="khmer">១. ការពិពណ៌នាអំពីបញ្ហា / 1. Summary of Issue or Conduct</h3>
      <p style="margin:0;">{{ $incidentDescription }}</p>
    </section>

    <section class="letter-section">
      <h3 class="khmer">២. វិធានការ និងនីតិវិធី HR / 2. HR Procedure &amp; Action Taken</h3>
      <p style="margin:0;"><strong>{{ $actionInfo['km'] }} / {{ $actionInfo['en'] }}:</strong> {{ $actionTaken }}</p>
    </section>

    <section class="letter-section">
      <h3 class="khmer">៣. ការរំពឹងទុក និងការកែលម្អ / 3. Expected Corrective Action</h3>
      <p style="margin:0;">{{ $expectedImprovement }}</p>
    </section>

    <div class="policy-note khmer">
      <strong>កំណត់ចំណាំតាមនីតិវិធី HR សកលលោក / Due-Process Notice:</strong>
      បុគ្គលិកមានសិទ្ធិពន្យល់បកស្រាយ និងចូលរួមប្រជុំពិភាក្សាដោយយុត្តិធម៌មុនការសម្រេចចិត្តចុងក្រោយណាមួយ។
      Employee acknowledgment confirms receipt of this notice and does not waive the right to submit written feedback or appeal per company policy and applicable labor law.
    </div>

    <div class="sig-grid">
      <div>
        <div class="khmer"><strong>ហត្ថលេខាបុគ្គលិក</strong></div>
        <div>Employee Acknowledgment</div>
        <div class="sig-box">Name &amp; Date / ឈ្មោះ និងកាលបរិច្ឆេទ</div>
      </div>
      <div>
        <div class="khmer"><strong>ប្រធានផ្នែកផ្ទាល់</strong></div>
        <div>Direct Supervisor</div>
        <div class="sig-box">Name &amp; Date / ឈ្មោះ និងកាលបរិច្ឆេទ</div>
      </div>
      <div>
        <div class="khmer"><strong>ប្រធានធនធានមនុស្ស</strong></div>
        <div>HR Manager / {{ $owner }}</div>
        <div class="sig-box">Name &amp; Date / ឈ្មោះ និងកាលបរិច្ឆេទ</div>
      </div>
    </div>
  </article>
</body>
</html>
