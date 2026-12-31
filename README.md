# HR System Sokha — Full Suite (Laravel 12 + SQLite)

Complete bilingual (**Khmer & English**) Human Resources Management System styled after the CheckinMe admin portal and integrated directly with `Daily_HR_Dashboard_Khmer_English.xlsx`.

## Live Preview (GitHub Pages)

- **Interactive UI Preview:** https://gitechcode.github.io/hr-system-sokha/
  - Includes **Dashboard**, **Live Office Floor (Radar)**, **Scan Check-In Kiosk**, and **Staff Mobile App**.
  - *Note:* GitHub Pages hosts static HTML/CSS/JS only (it cannot run PHP/Laravel/SQLite directly).

## Free Full-Stack Hosting (Alwaysdata — PHP 8.2+ & SQLite/MySQL)

1. Register a free account at https://www.alwaysdata.com/en/register/ (choose **Free 100 MB** plan).
2. In Alwaysdata Admin:
   - **Environment → PHP:** select **PHP 8.3** (or **8.2**).
   - **Remote access → SSH:** enable SSH / password or key login.
3. Connect via SSH and run:
   ```bash
   git clone https://github.com/Gitechcode/hr-system-sokha.git ~/www/hr-system-sokha
   cd ~/www/hr-system-sokha
   bash deploy/alwaysdata.sh https://YOUR-NAME.alwaysdata.net
   ```
4. In Alwaysdata Admin → **Web → Sites → Edit** your default site:
   - Set **Type** to `PHP`
   - Set **Working directory / Root directory** to `/www/hr-system-sokha/public`
   - Save and open `https://YOUR-NAME.alwaysdata.net`!

To update later after pushing new code to GitHub:
```bash
cd ~/www/hr-system-sokha && git pull && bash deploy/alwaysdata.sh https://YOUR-NAME.alwaysdata.net
```

## Quick Start

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

- **Admin Portal:** http://127.0.0.1:8000
- **Public Staff QR Scan Check-In Kiosk:** http://127.0.0.1:8000/scan

### Demo Accounts
| Role | Email | Password |
| :--- | :--- | :--- |
| HR Admin | `admin@hrsystem.local` | `password` |
| HR Officer | `officer@hrsystem.local` | `password` |

## Complete Module List
1. **Dashboard** — CheckinMe-style Date/Branch filters, 7 vibrant solid stat cards, live **Attendances** & **Absents/Leave/Holiday/Dayoff** panels, full **20-KPI Bilingual Daily HR Matrix** (auto-synced + manual blue `#EAF3FF` overrides + live formula evaluation), **Section F** (Approved leave breakdown), **Section G** (Progressive Discipline Corrective Actions & Warning Letter trigger).
2. **Employees & 360° Profile** (`/employees`, `/employees/{id}`) — Full CRUD, branch/dept filtering, salary & default shift setup, 360° employee profile (attendance, leave, discipline, OT, payslips, QR badge), and **Printable Staff QR ID Badges** (`/employees/badges`).
3. **Attendances & Daily KPIs** (`/attendances`) — Bulk daily attendance, **1-click Shift Switcher** (`8AM–5PM` ↔ `10AM–7PM` ↔ `1PM–10PM` ↔ `Flexible`), automatic late-minute calculation, task/KPI/report tracking.
4. **Staff QR Scan Check-In Kiosk** (`/scan`) — Tablet/phone friendly station with live clock, active shift selector, Camera QR scanner (`BarcodeDetector`), USB scanner / employee code input, auto In/Out toggle, phone kiosk QR code, and live scan feed.
5. **Shifts & Flexible Hours** (`/shifts`) — Ready-to-use rotating shift templates (`Morning 8AM–5PM`, `Mid 10AM–7PM`, `Afternoon 1PM–10PM`, `Flexible / Open Hours`), grace periods, and 1-click **Apply Today**.
6. **Public Holidays** (`/holidays`) — Pre-seeded 2026 Cambodia Public Holidays + custom holiday management.
7. **Leave Management** (`/leaves`) — 5 bilingual leave types, approve/reject, authorization tracking, auto-sync to attendance, sidebar pending badge.
8. **Overtime Management** (`/overtimes`) — Normal (1.5x), Night (2.0x), and Holiday (2.0x) OT requests, approve/reject, automatic calculation into Payroll, sidebar pending badge.
9. **Staff Discipline & Progressive HR Procedures** (`/discipline`) — 7-step Global HR Progressive Discipline workflow, formal statuses (`Call for Meeting`, `Verbal Counseling`, `1st Written Warning`, `Final Written Warning`, `PIP`, `HR Investigation`, `Suspension`, `Termination Review`), and **Printable Bilingual Official Warning Letters / Meeting Notices** (`/discipline/{id}/letter`).
10. **Coaching (1-2-1)** (`/coaching`) — Track one-on-one coaching sessions feeding directly into Daily KPI #16.
11. **HR Operations** (`/operations`) — Interviews, onboarding, HR requests, and daily reports feeding KPIs #17–20.
12. **Monthly Payroll & Payslips** (`/payrolls`) — 1-click **Generate / Recalculate Payroll** combining Base Salary, Allowance, Approved OT Pay, Bonus, Late Deductions, and Unpaid Leave Deductions, **Printable Bilingual Payslips** (`/payrolls/{id}/payslip`), and **Payroll CSV Export**.
13. **Staff Feedback & Requests** (`/feedbacks`) — Suggestions, equipment, welfare, and complaints inbox with HR response & status tracking.
14. **Reports & Trends** (`/reports`) — 7 / 14 / 30-day attendance & lateness charts and history archive.
15. **Setup & Access Control** (`/setup`, `/settings`, `/users`) — Branches, Departments, Company Settings, Default KPI Targets, and User Accounts management.
16. **Exports & Printing** — True **`.xlsx` Excel** export (with live formulas & Navy/Gold/Blue styling), **UTF-8 BOM CSV**, and **A4 Print Report**.
