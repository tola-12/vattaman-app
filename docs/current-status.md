# បច្ចុប្បន្នភាពប្រព័ន្ធ & ផែនទីបង្ហាញផ្លូវទៅ Smart HR Management System

> ឯកសារនេះសង្ខេបពីអ្វីដែល **Vattaman App** មានរួចរាល់នៅពេលបច្ចុប្បន្ន (Current State), មុខងារដែលដំណើរការបានហើយ, ស្ថាបត្យកម្ម និងគម្លាតដែលត្រូវបន្ថែម ដើម្បីអភិវឌ្ឍទៅជា **Smart HR Management System** ពេញលេញ។

---

## ១. ទិដ្ឋភាពទូទៅ & ស្ថិតិគម្រោង (Project Snapshot)

| ព័ត៌មាន | បច្ចុប្បន្នភាព |
| :--- | :--- |
| **ឈ្មោះគម្រោង** | Vattaman Smart HR & Attendance System |
| **Repository** | `https://github.com/tola-12/vattaman-app.git` (branch: `main`) |
| **Backend** | PHP 8.3+ · Laravel 13 · PHPUnit 12 · Laravel Pint |
| **Frontend** | Blade Templates · Tailwind CSS v4 · Alpine.js · HTML5 QR Scanner · PWA |
| **Database** | MySQL / TiDB Cloud (Production) · SQLite (Testing) |
| **AI Integration** | `VattamanAiService` (Gemini API + Database-backed fallback) |
| **ចំនួន Routes** | **47** application routes (`php artisan route:list --except-vendor`) |
| **ចំនួន Models** | **17** Eloquent Models |
| **ចំនួន Controllers** | **18** Controllers (រួមទាំង base `Controller.php`) |
| **ចំនួន Services** | **3** (`AttendanceService`, `QrTokenService`, `VattamanAiService`) |
| **Artisan Commands** | **2** (`attendance:mark-absent`, `qr:cleanup`) |
| **Database Migrations** | **22** migrations |
| **ស្ថានភាពតេស្ត** | **14 Feature Test Files · 78 tests passed (263 assertions, 0 deprecations)** |

---

## ២. មុខងារដែលធ្វើបានរួចរាល់ (Implemented Features)

### ២.១ ការផ្ទៀងផ្ទាត់ & សិទ្ធិប្រើប្រាស់ (Auth & RBAC)
- Login / Logout (`POST /login`, `POST /logout` ការពារដោយ CSRF)។
- Role-Based Access Control (`CheckRole` middleware) ចែកជា ៣ roles៖ `system_admin`, `hr_admin`, `staff`។
- ការផ្អាកគណនី (Active/Inactive) — បុគ្គលិក inactive ត្រូវ logout + invalidate session ដោយស្វ័យប្រវត្តិ។
- ការការពារ Privilege Escalation (`hr_admin` មិនអាចបង្កើត/កែប្រែ ឬដំឡើងសិទ្ធិទៅ `system_admin` បានទេ)។
- ការផ្លាស់ប្តូរពាក្យសម្ងាត់ផ្ទាល់ខ្លួនសម្រាប់ Staff (`/staff/password`) និង Admin (`/admin/profile/password`)។
- ប៊ូតុង Demo Quick Fill បង្ហាញតែក្នុង `APP_ENV=local` ប៉ុណ្ណោះ។

### ២.២ វត្តមាន & Dynamic QR Code (Attendance & Kiosk)
- **QR Kiosk Screen** (`/admin/qr/kiosk`): បង្ហាញ Dynamic QR Code ដែលប្តូររៀងរាល់ 30 វិនាទី (កំណត់បានតាម Settings) ដោយប្រើ SHA-256 token hash។
- **Staff Mobile QR Scanner** (`/staff/dashboard`, `POST /staff/scan/verify`): ស្កេន Check-in / Check-out ព្រឹក និងរសៀល ជាមួយ Scan Window validation និង `lockForUpdate()`។
- **Late Calculation (Mode B)**: គណនាយឺតតាម Grace Period (`late.threshold_minutes`) និងកត់ត្រា `total_late_minutes`។
- **Admin Attendance Dashboard** (`/admin/attendance/dashboard`): ស្ថិតិប្រចាំថ្ងៃ, តារាង 7-day trend (grouped single query), filter តាមស្ថានភាព/ដេប៉ាតឺម៉ង់/ថ្ងៃ។
- **Manual Adjustment** (`POST /admin/attendance/adjust`): Admin កែម៉ោងវត្តមានផ្ទាល់ ជាមួយការគណនា `overall_status` ឡើងវិញ និងកត់ត្រាក្នុង `attendance_adjustments` + `audit_logs`។
- **Export & Print**: Export CSV (`/admin/attendance/export`, `/staff/report/export`) និង Printable Monthly Timesheet (`/admin/attendance/print`)។

### ២.៣ ការគ្រប់គ្រងច្បាប់សម្រាក (Leave Management)
- Staff ដាក់ពាក្យសុំច្បាប់ (`POST /staff/leave-requests`) និងបោះបង់ច្បាប់ពេលនៅ `PENDING` (`DELETE /staff/leave-requests/{leaveRequest}`)។
- គាំទ្រប្រភេទច្បាប់ (ដូចជា `SICK`, `ANNUAL`, ฯลฯ) និងរយៈពេល (`FULL_DAY`, `MORNING`, `AFTERNOON`)។
- Admin ពិនិត្យ/អនុម័ត/បដិសេធ (`/admin/leaves`, `approve`, `reject`)។
- **Auto-Sync Attendance**: ពេលអនុម័តច្បាប់ ប្រព័ន្ធប្រើ `DB::transaction()` + `lockForUpdate()` រំលងថ្ងៃចុងសប្តាហ៍ ហើយកត់ត្រា `EXCUSED` ក្នុង `attendance_records` និង `attendance_sessions` ព្រមទាំងកត់ត្រា `AuditLog`។

### ២.៤ ការគ្រប់គ្រងបុគ្គលិក & ដេប៉ាតឺម៉ង់ (Staff & Departments)
- CRUD បុគ្គលិក (`/admin/staff/*`): ស្វែងរក, filter, បង្កើត, កែប្រែ, toggle active/inactive, និង Smart Delete Safeguard។
- គាំទ្រ `employment_type`: `FULL_TIME`, `PART_TIME`, `INTERN`។
- CRUD ដេប៉ាតឺម៉ង់ (`/admin/departments/*`): បង្ហាញចំនួនបុគ្គលិក និងការពារមិនឱ្យលុបដេប៉ាតឺម៉ង់ដែលមានបុគ្គលិក។

### ២.៥ កាលវិភាគម៉ោងធ្វើការ (Work Schedules)
- មើលបញ្ជីកាលវិភាគ និងបុគ្គលិក (`/admin/schedules`)។
- បង្កើតកាលវិភាគថ្មី (`POST /admin/schedules`) ព្រឹក/រសៀល ជាមួយ validation `date_format:H:i`, `after:*_start`, និងគណនា `scan_start_time` (-30m) / `scan_end_time` (+30m) ស្វ័យប្រវត្តិ។
- កំណត់កាលវិភាគឱ្យបុគ្គលិក (`POST /admin/schedules/assign`)។

### ២.៦ ថ្ងៃបុណ្យជាតិ (Public Holidays)
- មើល/បន្ថែម/លុបថ្ងៃបុណ្យជាតិប្រចាំឆ្នាំ (`/admin/holidays`)។
- បង្ហាញស្ថានភាពថ្ងៃនេះ / ខាងមុខ / កន្លងផុត។

### ២.៧ ការគ្រប់គ្រងកិច្ចការ (Tasks / To-Do)
- Staff: បង្កើត, toggle pending/completed, លុបកិច្ចការផ្ទាល់ខ្លួន (`/staff/tasks/*`)។
- Admin: មើលទិដ្ឋភាពទូទៅ, ស្ថិតិអត្រាបញ្ចប់, filter, និង pagination ជាមួយ `withQueryString()` (`/admin/tasks`)។

### ២.៨ Analytics, Audit Logs & System Settings
- **Analytics** (`/admin/analytics`): អត្រាមកទាន់ពេល/យឺត, Top 5 Punctual Staff, Top 5 Late Staff, និងស្ថិតិតាមដេប៉ាតឺម៉ង់។
- **Audit Logs** (`/admin/audit-logs`): កត់ត្រាសកម្មភាព Admin/HR ជាមួយ `old_values`, `new_values`, IP, User-Agent (បង្ហាញ safe JSON សម្រាប់ nested values)។
- **System Settings** (`/admin/settings`): កំណត់ QR Rotation, Late Threshold, Late Mode, Scan Cooldown ក្នុង `DB::transaction()` ជាមួយ `AuditLog` (`old_values`/`new_values`)។

### ២.៩ Vattaman AI Assistant & PWA / Automation
- **AI Chatbot Component** (`POST /ai/chat`, `throttle:30,1`): ឆ្លើយសំណួរខ្មែរ/អង់គ្លេសអំពីវត្តមាន ម៉ោងយឺត និងច្បាប់សម្រាក ដោយប្រើ Gemini API (`config('services.gemini.key')`) និង Smart Fallback ពី Database។
- **PWA**: មាន `public/manifest.json`, icons (`192x192`, `512x512`), និង `public/sw.js` (network-first ជាមួយ offline fallback)។
- **Scheduled Jobs (`routes/console.php`)**:
  - `attendance:mark-absent` — ដំណើរការ `weekdays()` ម៉ោង `19:00` (`Asia/Phnom_Penh`) ដើម្បីកត់ត្រា `ABSENT` ឬ `EXCUSED` ដោយគ្មាន N+1 query។
  - `qr:cleanup --days=1` — ដំណើរការប្រចាំថ្ងៃម៉ោង `00:00` (`Asia/Phnom_Penh`)។

---

## ៣. បញ្ជី Models & តារាងទិន្នន័យសំខាន់ៗ (17 Models)

| ផ្នែក | Models |
| :--- | :--- |
| **Auth & Org** | `User`, `Role`, `Permission`, `Department` |
| **Schedule & Calendar** | `WorkSchedule`, `WorkScheduleSession`, `UserScheduleAssignment`, `Holiday` |
| **Attendance & QR** | `QrToken`, `AttendanceRecord`, `AttendanceSession`, `AttendanceEvent`, `AttendanceAdjustment` |
| **HR Workflow** | `LeaveRequest`, `Task` |
| **System** | `SystemSetting`, `AuditLog` |

---

## ៤. អ្វីដែលខ្វះដើម្បីក្លាយជា Smart HR Management System ពេញលេញ (Gap Analysis & Roadmap)

ប្រព័ន្ធបច្ចុប្បន្នរឹងមាំខ្លាំងលើផ្នែក **Attendance, QR, Leave, Schedules, Tasks, និង Audit**។ ដើម្បីប្រែក្លាយទៅជា **Smart HR Management System** ពេញលេញ នេះជាម៉ូឌុលដែលគួរបន្ថែមតាមដំណាក់កាល៖

### ដំណាក់កាលទី ១: Core HR & Employee Lifecycle (អាទិភាពខ្ពស់)
1. **Employee Profile & Documents**: ព័ត៌មានលម្អិតបុគ្គលិក (DOB, Gender, Address, Emergency Contact, Start Date, Contract Type, Position/Job Title, Manager) និងការ Upload ឯកសារ (ID Card, Contract, CV, Certificates)។
2. **Leave Balance / Quota Policy**: កំណត់ចំនួនថ្ងៃច្បាប់ប្រចាំឆ្នាំ (Annual/Sick/Special) សម្រាប់បុគ្គលិកម្នាក់ៗ, គណនាថ្ងៃនៅសល់, និងការបដិសេធស្វ័យប្រវត្តិពេលអស់សិទ្ធិ។
3. **Overtime (OT) & Shift Swap**: ពាក្យសុំធ្វើការថែមម៉ោង, approval workflow, និងការដូរវេនរវាងបុគ្គលិក។
4. **Notifications (Telegram / Email / In-app)**: ជូនដំណឹងពេលបុគ្គលិកសុំច្បាប់, Admin approve/reject, មកយឺត, ឬមិនបាន Check-out។

### ដំណាក់កាលទី ២: Payroll & Compensation
5. **Salary Structure & Allowances**: ប្រាក់ខែគោល, ប្រាក់ឧបត្ថម្ភ, ការកាត់លុយយឺត/អវត្តមាន, OT rate, NSSF/Tax (តាមច្បាប់កម្ពុជា)។
6. **Monthly Payroll Run & Payslips**: គណនាបៀវត្សរ៍ប្រចាំខែភ្ជាប់ផ្ទាល់ពី `attendance_records` + `leave_requests`, export PDF/Excel, និង Staff មើល Payslip ផ្ទាល់ខ្លួន។

### ដំណាក់កាលទី ៣: Performance & Smart HR Analytics
7. **KPI / OKR & Performance Review**: វាយតម្លៃបុគ្គលិកប្រចាំត្រីមាស/ឆ្នាំ, ភ្ជាប់ទិន្នន័យវត្តមាន + Tasks completed។
8. **Recruitment & Onboarding**: Job postings, applicants pipeline, interview scheduling, និង onboarding checklist។
9. **Multi-Branch & Geofencing (Optional)**: ការគាំទ្រសាខាច្រើន, Kiosk per branch, និង GPS verification បន្ថែមពីលើ QR។
10. **Smart AI HR Insights**: ពង្រីក `VattamanAiService` ឱ្យវិភាគ turnover risk, និន្នាការអវត្តមាន, សង្ខេបរបាយការណ៍ប្រចាំខែ, និងជួយឆ្លើយសំណួរ HR Policy។

---

## ៥. បំណុលបច្ចេកទេសដែលនៅសល់ (Remaining Minor Tech Debt)
- **Legacy `"FLC"` Branding** នៅក្នុង Blade views មួយចំនួន (`print.blade.php`, `leaves/index.blade.php`, `settings/index.blade.php`) និង `CACHE_NAME` ក្នុង `public/sw.js`។
- **Hardcoded DB default host/name** ក្នុង `config/database.php` (default `DB_HOST` និង `DB_DATABASE`)។
- **DB queries ផ្ទាល់ក្នុង Blade** (`admin/dashboard.blade.php` និង `admin/staff/dashboard.blade.php`) — គួរផ្លាស់ទៅ Controller ពេល refactor។
- **External Tailwind/Alpine CDNs** ក្នុង view មួយចំនួន (`welcome`, `login`, `kiosk`, `admin/staff/dashboard`) — គួរប្រើ Vite bundle ឯកភាពតែមួយ។
- **Inline route closures** ក្នុង `routes/web.php` (`staff.report.export` និង `ai.chat`) — គួរផ្លាស់ទៅ Controller ដើម្បីប្រើ `php artisan route:cache` បាន។
- **Seeders idempotency**: `InitialSystemSeeder` និង `DemoSeeder` គួរប្តូរទៅ `firstOrCreate()` ដើម្បីរត់ឡើងវិញបានដោយសុវត្ថិភាព។
- **Authorization Policies**: បន្ថែម Laravel Policies សម្រាប់ `Task`, `LeaveRequest`, `User` នៅពេលប្រព័ន្ធធំឡើង។
- **Asset size**: `public/images/vattaman-office.png` មានទំហំ ~2.0 MB — គួរ compress/convert ទៅ WebP។
