# ស្ថាបត្យកម្មប្រព័ន្ធ (System Architecture)

ឯកសារនេះរៀបរាប់លម្អិតអំពីស្ថាបត្យកម្មបច្ចេកទេស រចនាសម្ព័ន្ធ Folder និងគោលការណ៍រចនាកូដ (Design Patterns) នៃគម្រោង **FLC Attendance System**។

---

## ១. គំនូសបំព្រួញស្ថាបត្យកម្ម (High-Level Architecture)

```mermaid
flowchart TD
    subgraph Client_Layer ["Client Layer (ឧបករណ៍អ្នកប្រើប្រាស់)"]
        KioskBrowser["📺 Office Kiosk (iPad/Tablet/TV)<br/>/admin/qr/kiosk"]
        StaffMobile["📱 Staff Smartphone / Laptop<br/>/staff/dashboard"]
        AdminBrowser["💻 Admin Desktop / Browser<br/>/admin/dashboard"]
    end

    subgraph Gateway_Routing ["HTTP & Security Middleware"]
        Router["Laravel 12 Routing Engine"]
        AuthMid["auth Middleware"]
        RoleMid["role Middleware (system_admin, hr_admin, staff)"]
        TrustProxies["TrustProxies & CSRF Protection"]
    end

    subgraph Application_Layer ["Application & Business Logic Layer"]
        subgraph Controllers ["Controllers (Slim HTTP Handlers)"]
            QrCtrl["QrAttendanceController"]
            StaffDashCtrl["StaffDashboardController"]
            AdminDashCtrl["AttendanceDashboardController"]
            LeaveCtrl["AdminLeaveController / LeaveRequestController"]
            StaffCtrl["StaffController"]
            SettingCtrl["SettingController"]
        end

        subgraph Service_Layer ["Service Layer (Core Business Rules)"]
            AttService["AttendanceService<br/>• Session Matching<br/>• Mode B Late Calculation<br/>• DB Transaction & Row Locks"]
            QrService["QrTokenService<br/>• SHA-256 Hash Token<br/>• 30s Rotation & Expiration"]
        end
    end

    subgraph Data_Layer ["Data Persistence & Storage Layer"]
        MySQL[("MySQL Database (ServBay / TiDB Cloud)<br/>• 25 Normalized Tables<br/>• InnoDB Row-Level Locking")]
        Sessions[("Database Sessions & Cache")]
    end

    %% Connections
    KioskBrowser -->|Fetch Rotating Token GET /qr/active-token| Router
    StaffMobile -->|Submit Scan POST /staff/scan/verify| Router
    AdminBrowser -->|Admin CRUD & Reports| Router

    Router --> TrustProxies --> AuthMid --> RoleMid
    RoleMid --> Controllers

    QrCtrl --> QrService
    QrCtrl --> AttService
    StaffDashCtrl --> AttService
    AdminDashCtrl --> AttService
    LeaveCtrl --> AttService

    AttService -->|lockForUpdate & Transactions| MySQL
    QrService --> MySQL
    TrustProxies --> Sessions
```

---

## ២. រចនាសម្ព័ន្ធ Folder នៃគម្រោង (Directory Layout)

រចនាសម្ព័ន្ធឯកសារត្រូវបានរៀបចំតាមស្តង់ដារ Laravel 12 យ៉ាងមានរបៀបរៀបរយ៖

```
flc-attendance-system/
├── app/
│   ├── Console/
│   │   └── Commands/
│   │       ├── CleanupExpiredQrTokens.php     # សម្អាត QR Tokens ចាស់ៗរាល់យប់
│   │       └── MarkDailyAbsentStaff.php       # កត់ត្រា Absent ស្វ័យប្រវត្តិនាពេលល្ងាច
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/                         # Admin Dashboards & Adjustments
│   │   │   ├── AdminLeaveController.php       # ពិនិត្យ និងអនុម័តច្បាប់ឈប់សម្រាក
│   │   │   ├── AttendanceDashboardController.php # របាយការណ៍វត្តមាន និង Export CSV
│   │   │   ├── AuthController.php             # Login, Logout, Session handling
│   │   │   ├── LeaveRequestController.php     # Staff Submit & Cancel Leaves
│   │   │   ├── QrAttendanceController.php     # Kiosk Token Generator & Scan Verification
│   │   │   ├── SettingController.php          # កំណត់ម៉ោងការងារ និង threshold
│   │   │   ├── StaffController.php            # CRUD បុគ្គលិក និង Toggle Active
│   │   │   └── StaffDashboardController.php   # ផ្ទាំងផ្ទាល់ខ្លួនរបស់បុគ្គលិក
│   │   └── Middleware/
│   │       └── RoleMiddleware.php             # ផ្ទៀងផ្ទាត់សិទ្ធិ Role (RBAC)
│   ├── Models/                                # Eloquent Models (User, AttendanceRecord, etc.)
│   └── Services/                              # Business Logic ស្នូល
│       ├── AttendanceService.php              # ក្បួនគណនាវត្តមាន, Session, ម៉ោងយឺត
│       └── QrTokenService.php                 # បង្កើត និងផ្ទៀងផ្ទាត់ Dynamic QR Hash
├── bootstrap/
│   └── app.php                                # Middleware Pipeline, Exception Handling
├── config/
│   ├── cacert.pem                             # Mozilla Root CA bundle សម្រាប់ TiDB SSL
│   └── database.php                           # Dynamic SSL / Local DB Resolution
├── database/
│   ├── migrations/                            # 25 Schema Migrations
│   └── seeders/                               # Database Seeder (Roles, Admin, Staff)
├── docs/                                      # 📚 ឯកសារបច្ចេកទេសទាំងអស់នៃគម្រោង
├── public/                                    # Static assets, compiled JS/CSS
├── resources/
│   ├── css/                                   # Tailwind CSS
│   ├── js/                                    # JavaScript & HTML5-QRCode
│   └── views/                                 # Blade Templates (Admin, Staff, Kiosk)
├── routes/
│   ├── console.php                            # Cron Scheduler Configuration
│   └── web.php                                # Route definitions
└── vercel.json                                # Serverless Functions & Routing for Cloud
```

---

## ៣. គោលការណ៍រចនាកូដស្នូល (Core Design Patterns)

### ក. Service Layer Pattern (ការបំបែក Business Logic ចេញពី Controller)
- **Controller** ដើរតួជា "Slim Controller" ទទួលតែ HTTP Request, Validate ទិន្នន័យ, ហើយបញ្ជូនទៅកាន់ Service។
- រាល់ Logic ស្មុគស្មាញ (ដូចជាការគណនា Session ព្រឹក/រសៀល, ការគិតនាទីយឺត, ការរៀបចំ Status វត្តមាន) ត្រូវបានប្រមូលផ្តុំក្នុង `App\Services\AttendanceService` និង `App\Services\QrTokenService`។ វិធីនេះជួយឱ្យកូដងាយស្រួល Maintain, Reusable និងអាចសរសេរ Unit/Feature Test បានងាយស្រួល។

### ខ. ការពារ Concurrency ដោយប្រើ Database Transactions & Row-Level Locking
នៅពេលបុគ្គលិករាប់សិបនាក់ស្កេនវត្តមានព្រមគ្នា (Peak Hours 08:00 AM) ប្រព័ន្ធអាចជួបបញ្ហា Race Condition។ ដើម្បីដោះស្រាយបញ្ហានេះ៖
```php
DB::transaction(function () use ($user) {
    // ប្រើ lockForUpdate() ដើម្បី Lock ជួរទិន្នន័យ AttendanceRecord របស់បុគ្គលិកនោះ
    $record = AttendanceRecord::where('user_id', $user->id)
        ->where('attendance_date', $today)
        ->lockForUpdate()
        ->first();

    // ដំណើរការកត់ត្រាដោយសុវត្ថិភាព គ្មានទិន្នន័យជាន់គ្នា (Idempotent)
});
```

### គ. Dynamic QR Security (Raw Token vs SHA-256 Hash)
ដើម្បីធានាសុវត្ថិភាពខ្ពស់បំផុត និងមិនឱ្យមានការលួចស្កេនជំនួសគ្នា៖
1. **Raw Token**: បង្កើតឡើងដោយចៃដន្យ (Cryptographically Secure Random String 64 តួអក្សរ) បង្ហាញជា QR Code លើ Kiosk ហើយរលត់ទៅវិញក្នុងរយៈពេល 30 វិនាទី។
2. **Database Hash**: លើ Database រក្សាទុកតែ `hash('sha256', $rawToken)` ប៉ុណ្ណោះ។ បើទោះជាមានអ្នក hack ចូល DB ក៏មិនអាចដឹងកូដ QR ដើមបានឡើយ។
3. **Single-Use Consumed Token**: នៅពេលស្កេនរួច Token នោះនឹងត្រូវកត់ត្រាទុក `is_consumed = true` ភ្លាមៗ (ការពារ Replay Attack)។

---

## ៤. ស្រទាប់សុវត្ថិភាព (Security Architecture)

1. **Role-Based Access Control (RBAC)**:
   - `system_admin`: មានសិទ្ធិពេញលេញលើប្រព័ន្ធទាំងមូល, កែប្រែ System Settings, មើល Audit Logs។
   - `hr_admin`: គ្រប់គ្រងវត្តមាន, បុគ្គលិក, អនុម័តច្បាប់សម្រាក, និង Export ទិន្នន័យ។
   - `staff`: ចូលមើលតែផ្ទាំងវត្តមានផ្ទាល់ខ្លួន, ស្កេន QR, និងស្នើសុំច្បាប់សម្រាក។
2. **Reverse Proxy Trusting**:
   - កំណត់ `$middleware->trustProxies(at: '*')` នៅក្នុង `bootstrap/app.php` ដើម្បីគាំទ្រ HTTPS និង Forwarded Headers នៅលើ Cloud (Vercel, Cloudflare, Load Balancer) ការពារបញ្ហាបាត់បង់ Session Cookies។
3. **Smart Delete Safeguard**:
   - មិនអនុញ្ញាតឱ្យលុប User ណាដែលមានទិន្នន័យវត្តមាន (`AttendanceRecord`) រួចហើយនោះទេ ដោយតម្រូវឱ្យប្តូរទៅជា `Inactive` ជំនួសវិញ ដើម្បីរក្សាភាពត្រឹមត្រូវនៃរបាយការណ៍សវនកម្មប្រចាំខែ/ឆ្នាំ។

