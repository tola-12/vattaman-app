# លំហូរការងារប្រព័ន្ធ (System Workflows & Flows)

ឯកសារនេះបង្ហាញពីលំហូរការងារសំខាន់ៗនៃប្រព័ន្ធ **Vattaman Attendance System** តាមរយៈដ្យាក្រាមលម្អិត និងការពន្យល់ជាជំហានៗ។

---

## ១. លំហូរ Dynamic QR Office Kiosk & ការស្កេនវត្តមាន (QR Scan Workflow)

ប្រព័ន្ធប្រើប្រាស់ **Dynamic QR Token** ដែលផ្លាស់ប្តូរស្វ័យប្រវត្តិតាមវិនាទី (Default: 30s) នៅលើអេក្រង់ Kiosk ដើម្បីធានាថាបុគ្គលិកត្រូវមានវត្តមាននៅកន្លែងធ្វើការផ្ទាល់។

```mermaid
sequenceDiagram
    autonumber
    actor Staff as 📱 បុគ្គលិក (Staff)
    participant Kiosk as 📺 Office Kiosk Screen
    participant Server as ⚙️ Laravel Backend API
    participant DB as 🗄️ MySQL Database

    Note over Kiosk,Server: ដំណាក់កាលទី ១: បង្កើត Dynamic QR Token (រៀងរាល់ 30 វិនាទី)
    loop Every 30 Seconds
        Kiosk->>Server: GET /admin/qr/active-token
        Server->>Server: បង្កើត Raw Token 64 chars & SHA-256 Hash
        Server->>DB: រក្សាទុក token_hash, expires_at (now + 30s)
        Server-->>Kiosk: បញ្ជូន raw_token, expires_at, seconds_remaining
        Kiosk->>Kiosk: បង្ហាញ QR Code ថ្មី & Countdown Timer
    end

    Note over Staff,DB: ដំណាក់កាលទី ២: បុគ្គលិកស្កេន QR Code
    Staff->>Staff: បើកកាមេរ៉ាស្កេនលើ /staff/dashboard
    Staff->>Server: POST /staff/scan/verify (បញ្ជូន raw_token)
    
    Server->>Server: hash('sha256', raw_token)
    Server->>DB: ស្វែងរក Token តាម token_hash
    
    alt Token មិនត្រឹមត្រូវ ឬផុតកំណត់ (Expired / Invalid)
        Server-->>Staff: ❌ បដិសេធ (422 Invalid / Expired Token)
    else Token ត្រឹមត្រូវ និងនៅមានសុពលភាព
        Server->>DB: lockForUpdate() លើ AttendanceRecord ប្រចាំថ្ងៃ
        Server->>Server: ផ្ទៀងផ្ទាត់ Scan Window & កំណត់ Session (ព្រឹក / រសៀល)
        
        alt មិនទាន់ Check-in ក្នុង Session នោះ
            Server->>Server: គណនាយឺត (Mode B Late Logic)
            Server->>DB: កត់ត្រា Check-in Time & បង្កើត AttendanceEvent (CHECK_IN)
            Server-->>Staff: ✅ ជោគជ័យ: "បានកត់ត្រាវត្តមាន Check-in រួចរាល់!"
        else បាន Check-in រួចហើយ តែមិនទាន់ Check-out
            Server->>DB: កត់ត្រា Check-out Time & បង្កើត AttendanceEvent (CHECK_OUT)
            Server->>DB: គណនា Session Status (COMPLETED) & Total Minutes
            Server-->>Staff: ✅ ជោគជ័យ: "បានកត់ត្រាវត្តមាន Check-out រួចរាល់!"
        else បាន Check-out រួចរាល់ទាំងពីរ
            Server-->>Staff: ⚠️ បដិសេធ: "អ្នកបានបញ្ចប់វត្តមានសម្រាប់វេននេះរួចរាល់ហើយ!"
        end
    end
```

---

## ២. ក្បួនគណនាយឺត និងកំណត់ស្ថានភាពវត្តមាន (Late Calculation - Mode B)

ប្រព័ន្ធអនុវត្តក្បួន **Mode B (Flag after threshold)** ដែលជាការកំណត់ស្តង់ដាររបស់ប្រព័ន្ធ Vattaman៖

```mermaid
flowchart TD
    Start(["បុគ្គលិកស្កេន Check-in"]) --> GetTime["កំណត់ម៉ោងស្កេនបច្ចុប្បន្ន ($now)"]
    GetTime --> CheckSession{"ស្ថិតក្នុង Scan Window<br/>វេនព្រឹក ឬ រសៀល?"}
    
    CheckSession -- "ក្រៅម៉ោងអនុញ្ញាត" --> RejectScan["❌ បដិសេធការស្កេន (ក្រៅ Scan Window)"]
    
    CheckSession -- "វេនព្រឹក (08:00) ឬ រសៀល (14:00)" --> CalcCutoff["កំណត់ Scheduled Start Time<br/>+ Grace Period (30 នាទី) = Cutoff Time"]
    
    CalcCutoff --> CheckLate{"$now > Cutoff Time?<br/>(ឧ. ស្កេនក្រោយម៉ោង 08:30)"}
    
    CheckLate -- "ទេ (ស្កេនមុន ឬត្រឹម 08:30)" --> OnTime["✅ ON_TIME<br/>• Late Minutes = 0<br/>• Session Status = 'ON_TIME'"]
    
    CheckLate -- "បាទ/ចាស (ស្កេនលើស 08:30)" --> FlagLate["⏰ LATE<br/>• គណនានាទីយឺតរាប់ពី Start Time ដើម (08:00)<br/>• Late Minutes = now - scheduledStartTime<br/>• Session Status = 'LATE'"]
    
    OnTime --> UpdateOverall["កែប្រែស្ថានភាពសរុបប្រចាំថ្ងៃ (Overall Daily Status)"]
    FlagLate --> UpdateOverall
    
    UpdateOverall --> FinalStatus{"លទ្ធផលចុងក្រោយនៃថ្ងៃ"}
    FinalStatus --> StatusPresent["PRESENT (មកពេញលេញ)"]
    FinalStatus --> StatusHalfDay["HALF_DAY (មកតែមួយវេន)"]
    FinalStatus --> StatusLate["LATE (មានវេនយឺត)"]
```

### ឧទាហរណ៍ជាក់ស្តែងនៃការគណនាយឺត (Morning Session 08:00 AM, Threshold 30 នាទី):
| ម៉ោងបុគ្គលិកស្កេន | ស្ថានភាព (Status) | ចំនួននាទីយឺត (Late Minutes) | ការពន្យល់ |
| :--- | :--- | :--- | :--- |
| **07:55 AM** | `ON_TIME` | 0 នាទី | មកទាន់ម៉ោង ឬមុនម៉ោង |
| **08:15 AM** | `ON_TIME` | 0 នាទី | ស្ថិតក្នុងរយៈពេលអនុគ្រោះ (Grace Period $\le$ 30mn) |
| **08:30 AM** | `ON_TIME` | 0 នាទី | ត្រឹមម៉ោងកំណត់អនុគ្រោះល្មម |
| **08:31 AM** | `LATE` | 31 នាទី | លើសម៉ោងអនុគ្រោះ $\rightarrow$ គិតយឺតរាប់ពីម៉ោង 08:00 មកវិញ |
| **08:45 AM** | `LATE` | 45 នាទី | លើសម៉ោងអនុគ្រោះ $\rightarrow$ គិតយឺតរាប់ពីម៉ោង 08:00 មកវិញ |

---

## ៣. លំហូរការស្នើសុំច្បាប់សម្រាក (Leave Request Lifecycle)

```mermaid
stateDiagram-v2
    [*] --> PENDING: បុគ្គលិក Submit ពាក្យសុំច្បាប់ (/staff/leave-requests)
    
    state PENDING {
        [*] --> WaitingReview: រង់ចាំ Admin ពិនិត្យ
        WaitingReview --> CancelledByStaff: បុគ្គលិកចុច Cancel (មុនពេល Admin ពិនិត្យ)
    }
    
    CancelledByStaff --> CANCELLED: ស្ថានភាពប្រែជា CANCELLED
    
    WaitingReview --> APPROVED: Admin ចុច Approve (/admin/leaves/{id}/approve)
    WaitingReview --> REJECTED: Admin ចុច Reject (/admin/leaves/{id}/reject)
    
    state APPROVED {
        [*] --> SyncAttendance: បង្កើត/កែប្រែ AttendanceRecord ស្វ័យប្រវត្តិ
        SyncAttendance --> SetExcused: overall_status = 'EXCUSED'
    }
    
    APPROVED --> [*]
    REJECTED --> [*]
    CANCELLED --> [*]
```

### ចំណុចសំខាន់នៃ Leave Sync:
- នៅពេល Admin ចុច **Approve** ប្រព័ន្ធនឹងដំណើរការ Database Transaction ជាមួយ `lockForUpdate()` លើ `LeaveRequest` (ការពារ duplicate approval) និងកត់ត្រាកាលបរិច្ឆេទចាប់ពី `start_date` ដល់ `end_date` ដោយរំលងថ្ងៃចុងសប្តាហ៍ (Weekend)។
- ប្រសិនបើថ្ងៃធ្វើការនោះមិនទាន់មាន Record ទេ ប្រព័ន្ធនឹងបង្កើត `AttendanceRecord` ថ្មីដោយដាក់ `overall_status = 'EXCUSED'` ហើយកត់ត្រា `AttendanceSession` (`MORNING` / `AFTERNOON`) និង `AuditLog` ក្នុង transaction តែមួយ។
- សម្រាប់ច្បាប់កន្លះថ្ងៃ (`MORNING` / `AFTERNOON`), `overall_status` នឹងប្តូរទៅ `EXCUSED` លុះត្រាតែគ្រប់ session នៃថ្ងៃនោះសុទ្ធតែ `EXCUSED` ដែរ។

---

## ៤. លំហូរដំណើរការស្វ័យប្រវត្តិតាមម៉ោង (Scheduled Cron Jobs)

ប្រព័ន្ធមាន Schedule Tasks ចំនួន ២ ដែលដំណើរការក្នុង `routes/console.php`:

```mermaid
flowchart LR
    Cron1["⏰ វេលាម៉ោង 19:00 ចន្ទ–សុក្រ<br/>(Asia/Phnom_Penh)"] --> Cmd1["attendance:mark-absent<br/>(MarkDailyAbsentStaff)"]
    Cmd1 --> Process1["preload វត្តមាន, ច្បាប់អនុម័ត, និង schedule<br/>ស្វែងរកបុគ្គលិកសកម្មដែលគ្មានវត្តមាន<br/>រួចកត់ត្រា Status = 'ABSENT' ឬ 'EXCUSED'"]

    Cron2["🌙 វេលាម៉ោង 00:00 ពាក់កណ្តាលអធ្រាត្រ<br/>(Asia/Phnom_Penh)"] --> Cmd2["qr:cleanup --days=1<br/>(CleanupExpiredQrTokens)"]
    Cmd2 --> Process2["លុប Dynamic QR Tokens ចាស់ៗ<br/>ដែលផុតកំណត់លើសពី 1 ថ្ងៃចេញពី DB<br/>ដើម្បីរក្សាទំហំ Database ឱ្យនៅតូច និងលឿន"]
```

---

## ៥. លំហូរ Vattaman AI Assistant (`POST /ai/chat`)

```mermaid
sequenceDiagram
    autonumber
    actor User as 👤 Staff / Admin
    participant UI as 💬 AI Chatbot Component
    participant Server as ⚙️ Route (throttle:30,1)
    participant AI as 🤖 VattamanAiService
    participant Gemini as ☁️ Gemini API (Optional)

    User->>UI: វាយសំណួរអំពីវត្តមាន / ច្បាប់ / ម៉ោងយឺត
    UI->>Server: POST /ai/chat (CSRF + message max:500)
    Server->>AI: ask(user, message)
    AI->>AI: បង្កើត Context តាម Role (Admin vs Staff)
    alt មាន GEMINI_API_KEY (config services.gemini.key)
        AI->>Gemini: ផ្ញើ prompt + context
        Gemini-->>AI: ចម្លើយឆ្លាតវៃ (Khmer / English)
    else គ្មាន API Key ឬ API fail
        AI->>AI: Smart Fallback ពី Database Context ផ្ទាល់
    end
    AI-->>Server: reply
    Server-->>UI: JSON { success: true, reply }
```

