# រចនាសម្ព័ន្ធមូលដ្ឋានទិន្នន័យ (Database Schema & ERD)

ឯកសារនេះបង្ហាញពីដ្យាក្រាមទំនាក់ទំនងតារាង (Entity-Relationship Diagram) និងវចនានុក្រមទិន្នន័យ (Data Dictionary) លម្អិតនៃ **FLC Attendance System**។

---

## ១. ដ្យាក្រាមទំនាក់ទំនងទិន្នន័យ (Entity-Relationship Diagram - ERD)

```mermaid
erDiagram
    ROLES ||--o{ USERS : "has many"
    DEPARTMENTS ||--o{ USERS : "belongs to"
    ROLES ||--o{ ROLE_PERMISSIONS : "contains"
    PERMISSIONS ||--o{ ROLE_PERMISSIONS : "assigned in"

    USERS ||--o{ USER_SCHEDULE_ASSIGNMENTS : "assigned"
    WORK_SCHEDULES ||--o{ USER_SCHEDULE_ASSIGNMENTS : "defined by"
    WORK_SCHEDULES ||--o{ WORK_SCHEDULE_SESSIONS : "has sessions"

    USERS ||--o{ ATTENDANCE_RECORDS : "records daily"
    WORK_SCHEDULES ||--o{ ATTENDANCE_RECORDS : "applies"
    ATTENDANCE_RECORDS ||--o{ ATTENDANCE_SESSIONS : "consists of"
    ATTENDANCE_SESSIONS ||--o{ ATTENDANCE_EVENTS : "tracks raw scans"

    USERS ||--o{ ATTENDANCE_ADJUSTMENTS : "requested/adjusted"
    ATTENDANCE_RECORDS ||--o{ ATTENDANCE_ADJUSTMENTS : "modifies"

    USERS ||--o{ LEAVE_REQUESTS : "requests"
    USERS ||--o{ QR_TOKENS : "created by"
    USERS ||--o{ AUDIT_LOGS : "performed by"

    USERS {
        bigint id PK
        string name
        string email
        string employee_code
        bigint role_id FK
        bigint department_id FK
        string phone
        boolean is_active
        timestamp created_at
    }

    DEPARTMENTS {
        bigint id PK
        string name
        string code
        text description
    }

    WORK_SCHEDULES {
        bigint id PK
        string name
        string type
        boolean is_default
    }

    WORK_SCHEDULE_SESSIONS {
        bigint id PK
        bigint work_schedule_id FK
        string session_type "MORNING, AFTERNOON"
        time scan_start_window
        time start_time
        time scan_end_window
        time end_time
    }

    ATTENDANCE_RECORDS {
        bigint id PK
        bigint user_id FK
        bigint work_schedule_id FK
        date attendance_date
        string overall_status "PRESENT, LATE, HALF_DAY, EXCUSED, ABSENT"
        integer total_late_minutes
        text remarks
    }

    ATTENDANCE_SESSIONS {
        bigint id PK
        bigint attendance_record_id FK
        string session_type "MORNING, AFTERNOON"
        time check_in_time
        time check_out_time
        integer late_minutes
        string session_status "ON_TIME, LATE, INCOMPLETE, COMPLETED"
    }

    ATTENDANCE_EVENTS {
        bigint id PK
        bigint attendance_session_id FK
        string event_type "CHECK_IN, CHECK_OUT"
        timestamp scanned_at
        string ip_address
        string user_agent
    }

    LEAVE_REQUESTS {
        bigint id PK
        bigint user_id FK
        string leave_type "ANNUAL, SICK, MATERNITY, SPECIAL"
        date start_date
        date end_date
        text reason
        string status "PENDING, APPROVED, REJECTED, CANCELLED"
        bigint approved_by_user_id FK
    }

    QR_TOKENS {
        bigint id PK
        string token_hash "SHA-256 Hash"
        timestamp expires_at
        boolean is_consumed
        bigint created_by_user_id FK
    }

    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        string action
        string entity_type
        bigint entity_id
        json old_values
        json new_values
        string ip_address
    }
```

---

## ២. វចនានុក្រមទិន្នន័យស្នូល (Core Data Dictionary)

### ក. តារាងបុគ្គលិក និងរចនាសម្ព័ន្ធ (Users & Organization)

#### 1. `users`
| Field | Type | Nullable | Default | Description |
| :--- | :--- | :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | No | Auto Inc | Primary Key |
| `role_id` | BIGINT UNSIGNED | No | - | Foreign Key ទៅកាន់តារាង `roles` |
| `department_id` | BIGINT UNSIGNED | Yes | NULL | Foreign Key ទៅកាន់តារាង `departments` |
| `employee_code` | VARCHAR(50) | No | - | លេខកូដសម្គាល់បុគ្គលិក (Unique, e.g. `FLC-001`) |
| `name` | VARCHAR(255) | No | - | ឈ្មោះពេញរបស់បុគ្គលិក |
| `email` | VARCHAR(255) | No | - | អ៊ីមែលសម្រាប់ចូលប្រព័ន្ធ (Unique) |
| `phone` | VARCHAR(50) | Yes | NULL | លេខទូរស័ព្ទទំនាក់ទំនង |
| `password` | VARCHAR(255) | No | - | Hash Password (Bcrypt) |
| `is_active` | BOOLEAN | No | 1 (true) | ស្ថានភាពគណនី (1: Active, 0: Inactive) |

#### 2. `departments`
| Field | Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | Primary Key |
| `name` | VARCHAR(255) | ឈ្មោះនាយកដ្ឋាន (e.g. "Information Technology", "Human Resources") |
| `code` | VARCHAR(50) | អក្សរកាត់នាយកដ្ឋាន (e.g. "IT", "HR") |

#### 3. `roles` & `permissions`
- គាំទ្រ Role-Based Access Control (RBAC) ជាមួយ `roles` (`system_admin`, `hr_admin`, `staff`) និង permissions តាមរយៈតារាងកណ្តាល `role_permissions`។

---

### ខ. តារាងវត្តមាន និងការស្កេន (Attendance & Tracking)

#### 4. `attendance_records` (កត់ត្រាសរុបប្រចាំថ្ងៃ)
| Field | Type | Nullable | Description |
| :--- | :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | No | Primary Key |
| `user_id` | BIGINT UNSIGNED | No | FK ទៅ `users.id` (Indexed) |
| `work_schedule_id` | BIGINT UNSIGNED | No | FK ទៅ `work_schedules.id` |
| `attendance_date` | DATE | No | កាលបរិច្ឆេទនៃវត្តមាន (e.g. `2026-11-02`) |
| `overall_status` | ENUM | No | `PRESENT`, `LATE`, `HALF_DAY`, `EXCUSED`, `ABSENT` |
| `total_late_minutes` | INT | No | ចំនួននាទីយឺតសរុបនៃថ្ងៃ (Default: 0) |
| `remarks` | TEXT | Yes | ចំណាំបន្ថែម (e.g. លេខច្បាប់, កែសម្រួលដោយ Admin) |

#### 5. `attendance_sessions` (កត់ត្រាវេនព្រឹក ឬរសៀល)
| Field | Type | Nullable | Description |
| :--- | :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | No | Primary Key |
| `attendance_record_id` | BIGINT UNSIGNED | No | FK ទៅ `attendance_records.id` (Cascade on delete) |
| `session_type` | ENUM | No | `MORNING` (ព្រឹក) ឬ `AFTERNOON` (រសៀល) |
| `check_in_time` | TIME | Yes | ម៉ោងស្កេនចូល (e.g. `08:05:22`) |
| `check_out_time` | TIME | Yes | ម៉ោងស្កេនចេញ (e.g. `12:00:15`) |
| `late_minutes` | INT | No | នាទីយឺតក្នុង Session នេះ (Mode B calculation) |
| `session_status` | ENUM | No | `ON_TIME`, `LATE`, `INCOMPLETE`, `COMPLETED` |

#### 6. `attendance_events` (ប្រវត្តិលម្អិតនៃរាល់ការចុចស្កេន)
| Field | Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | Primary Key |
| `attendance_session_id` | BIGINT UNSIGNED | FK ទៅ `attendance_sessions.id` |
| `event_type` | ENUM | `CHECK_IN`, `CHECK_OUT` |
| `scanned_at` | TIMESTAMP | ម៉ោង និងវិនាទីជាក់ស្តែងនៃការស្កេន |
| `ip_address` | VARCHAR(45) | IP Address នៃឧបករណ៍ដែលបានស្កេន |
| `user_agent` | TEXT | ព័ត៌មាន Browser / Mobile Device |

---

### គ. តារាងសុវត្ថិភាព និងច្បាប់សម្រាក (QR, Leaves, Audit)

#### 7. `qr_tokens` (គ្រប់គ្រង Dynamic QR Code)
| Field | Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | Primary Key |
| `token_hash` | VARCHAR(64) | SHA-256 Hash នៃ Raw Token (Unique, Indexed) |
| `expires_at` | TIMESTAMP | កាលបរិច្ឆេទផុតកំណត់ (Now + 30 វិនាទី) |
| `is_consumed` | BOOLEAN | `true` នៅពេលមានអ្នកស្កេនរួច (ការពារ Replay Attack) |
| `created_by_user_id` | BIGINT UNSIGNED | FK ទៅ `users.id` (Admin/Kiosk user) |

#### 8. `leave_requests` (ពាក្យសុំច្បាប់)
| Field | Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | Primary Key |
| `user_id` | BIGINT UNSIGNED | FK ទៅ `users.id` |
| `leave_type` | ENUM | `ANNUAL` (ប្រចាំឆ្នាំ), `SICK` (ឈឺ), `MATERNITY` (លំហែមាតុភាព), `SPECIAL` (ពិសេស) |
| `start_date` | DATE | ថ្ងៃចាប់ផ្តើមឈប់ |
| `end_date` | DATE | ថ្ងៃបញ្ចប់ |
| `reason` | TEXT | មូលហេតុនៃការសុំច្បាប់ |
| `status` | ENUM | `PENDING`, `APPROVED`, `REJECTED`, `CANCELLED` |
| `approved_by_user_id` | BIGINT UNSIGNED | FK ទៅ `users.id` (Admin ដែលបាន Approve/Reject) |

#### 9. `tasks` (ផែនការ និង To-Do List របស់បុគ្គលិក)
| Field | Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | Primary Key |
| `user_id` | BIGINT UNSIGNED | FK ទៅ `users.id` (Cascade on delete) |
| `title` | VARCHAR(255) | ឈ្មោះកិច្ចការងារ |
| `description` | TEXT | ការពិពណ៌នា ឬព័ត៌មានលម្អិត (Nullable) |
| `timeframe` | ENUM | `day` (ថ្ងៃ), `week` (សប្តាហ៍), `month` (ខែ), `year` (ឆ្នាំ) |
| `priority` | ENUM | `low`, `medium`, `high` |
| `status` | ENUM | `pending`, `in_progress`, `completed` |
| `due_date` | DATE | កាលបរិច្ឆេទកំណត់ត្រូវបញ្ចប់ (Nullable) |
| `completed_at` | TIMESTAMP | ម៉ោងពេលដែលបានចុចបញ្ចប់ (Nullable) |

#### 10. `audit_logs` (កំណត់ត្រាសវនកម្ម)
- កត់ត្រារាល់សកម្មភាពកែសម្រួលទិន្នន័យសំខាន់ៗ (Action, Entity Type, Entity ID, Old Values, New Values, IP Address, Timestamp)។

---

## ៣. គោលការណ៍ Smart Delete & Data Integrity

1. **Foreign Key Constraints**:
   - `users` $\rightarrow$ `attendance_records` ត្រូវបានការពារដោយ `RESTRICT` មិនអនុញ្ញាតឱ្យលុប User ឡើយ ប្រសិនបើ User នោះមានប្រវត្តិវត្តមានរួច។
2. **Soft Deactivation ជំនួសការលុប**:
   - នៅក្នុង `StaffController`, ប្រសិនបើ User មានទិន្នន័យវត្តមាន ប្រព័ន្ធនឹងបដិសេធការលុបជាលក្ខណៈ Physical Delete ហើយណែនាំឱ្យចុចប៊ូតុង **Deactivate (is_active = false)** ជំនួសវិញ។
   - វិធីនេះជួយឱ្យរបាយការណ៍ចាស់ៗនៅតែរក្សាភាពត្រឹមត្រូវ ១០០% ស្របតាមច្បាប់ការងារ និងស្តង់ដារសវនកម្ម (Audit trail compliance)។

