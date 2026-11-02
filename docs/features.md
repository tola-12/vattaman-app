# កាតាឡុកមុខងារប្រព័ន្ធ (Features Inventory & User Guide)

ឯកសារនេះរៀបរាប់អំពីមុខងារទាំងអស់ដែលមានក្នុងប្រព័ន្ធ **FLC Attendance System** ព្រមទាំងការណែនាំពីរបៀបប្រើប្រាស់សម្រាប់ Admin, HR, និង Staff។

---

## ១. ផ្ទាំងគ្រប់គ្រងវត្តមាន (Admin Attendance Dashboard)

- **URL**: `/admin/dashboard` ឬ `/admin/attendance/dashboard`
- **សិទ្ធិចូលប្រើ**: `system_admin`, `hr_admin`

### សមត្ថភាពស្នូល (Key Capabilities):
1. **កាតស្ថិតិប្រចាំថ្ងៃ (Live KPI Cards)**:
   - **Present**: ចំនួនបុគ្គលិកដែលមានវត្តមានពេញលេញ (Check-in & Check-out)
   - **Late**: ចំនួនបុគ្គលិកដែលបានមកយឺត (ស្កេនលើសម៉ោងអនុគ្រោះ 30mn)
   - **Absent**: ចំនួនបុគ្គលិកដែលអវត្តមានឥតច្បាប់
   - **On Leave**: ចំនួនបុគ្គលិកដែលមានច្បាប់អនុម័ត (`EXCUSED`)
2. **តារាងវត្តមានបុគ្គលិក (Real-time Attendance Table)**:
   - បង្ហាញឈ្មោះ, នាយកដ្ឋាន, ម៉ោង Check-in/Check-out វេនព្រឹក និងរសៀល
   - បង្ហាញចំនួននាទីយឺត (Late Minutes) និង Badge ស្ថានភាពពណ៌សម្គាល់ងាយស្រួលមើល
3. **ប្រព័ន្ធចម្រាញ់ទិន្នន័យ (Filters & Search)**:
   - ស្វែងរកតាមឈ្មោះ ឬ Code បុគ្គលិក
   - Filter តាម Department និង Date (ជ្រើសរើសថ្ងៃណាមួយក៏បាន)
4. **ការទាញយករបាយការណ៍ (CSV/Excel Export)**:
   - ចុចប៊ូតុង **Export** ដើម្បីទាញយកឯកសារ `.csv` នៃទិន្នន័យដែលបាន filter រួច សម្រាប់យកទៅគណនាប្រាក់បៀវត្សរ៍ (Payroll)។

---

## ២. ផ្ទាំងបង្ហាញកូដ QR ការិយាល័យ (Dynamic QR Office Kiosk)

- **URL**: `/admin/qr/kiosk`
- **សិទ្ធិចូលប្រើ**: `system_admin`, `hr_admin`

### សមត្ថភាពស្នូល:
1. **អេក្រង់ពេញ (Kiosk Fullscreen Display)**:
   - រចនាឡើងយ៉ាងស្រស់ស្អាត ស័ក្តិសមសម្រាប់ដាក់បង្ហាញលើ Smart TV, iPad, ឬ Tablet នៅមាត់ទ្វារការិយាល័យ។
2. **ប្តូរកូដស្វ័យប្រវត្តិតាមវិនាទី (Auto-rotating QR Code)**:
   - QR Code នឹងធ្វើ Refresh បង្កើត Token ថ្មីរៀងរាល់ 30 វិនាទី (ឬតាមការកំណត់ក្នុង Settings)។
   - មាន **Circular Countdown Progress Bar** បង្ហាញចំនួនវិនាទីដែលនៅសល់។
3. **កម្រិតសុវត្ថិភាពខ្ពស់**:
   - រាល់ Token ត្រូវបាន Hash ជា SHA-256 ការពារការបន្លំ ឬលួចរូបថតចាស់មកស្កេន។

---

## ៣. ផ្ទាំងបុគ្គលិក និងការស្កេនវត្តមាន (Staff Portal & Mobile Scanner)

- **URL**: `/staff/dashboard`
- **សិទ្ធិចូលប្រើ**: `staff`, `hr_admin`, `system_admin`

### សមត្ថភាពស្នូល:
1. **ម៉ាស៊ីនស្កេន QR តាម Web Camera (Integrated HTML5 QR Scanner)**:
   - ដំណើរការបានលើគ្រប់ទូរស័ព្ទ (iOS Safari, Android Chrome) និង Laptop ដោយពុំចាំបាច់ Install App ឡើយ។
   - គ្រាន់តែចុចប៊ូតុង **"ស្កេនវត្តមាន"** រួចចង្អុលកាមេរ៉ាទៅកាន់ផ្ទាំង Kiosk។
2. **ការឆ្លើយតបភ្លាមៗ (Instant Audio/Visual Feedback)**:
   - បង្ហាញផ្ទាំងជូនដំណឹងជោគជ័យពណ៌បៃតង ព្រមទាំងបញ្ជាក់ថាជាការ **Check-in** ឬ **Check-out** វេនព្រឹក ឬរសៀល។
3. **តារាងប្រវត្តិវត្តមានផ្ទាល់ខ្លួន (Personal Attendance History)**:
   - បុគ្គលិកអាចពិនិត្យមើលវត្តមាន និងចំនួននាទីយឺតរបស់ខ្លួនឯងរាល់ថ្ងៃបានដោយតម្លាភាព។
4. **ការប្តូរពាក្យសម្ងាត់ (Change Password)**:
   - បុគ្គលិកអាចផ្លាស់ប្តូរ Password ផ្ទាល់ខ្លួនបានដោយសុវត្ថិភាព។

---

## ៤. ប្រព័ន្ធគ្រប់គ្រងច្បាប់សម្រាក (Leave Management System)

### ក. សម្រាប់បុគ្គលិក (Staff):
- **ដាក់ពាក្យសុំច្បាប់**: ជ្រើសរើសប្រភេទច្បាប់ (`ANNUAL`, `SICK`, `MATERNITY`, `SPECIAL`), កាលបរិច្ឆេទចាប់ផ្តើម-បញ្ចប់, និងមូលហេតុ។
- **តាមដានស្ថានភាព**: មើលឃើញស្ថានភាព `PENDING`, `APPROVED`, ឬ `REJECTED`។
- **លុបច្បាប់វិញ (Cancel)**: អាច Cancel បាន ប្រសិនបើ Admin មិនទាន់ចុច Approve/Reject។

### ខ. សម្រាប់ Admin / HR:
- **URL**: `/admin/leaves`
- **Review & Approval**: ពិនិត្យមើលរាល់ពាក្យសុំច្បាប់ទាំងអស់ដែលមានស្ថានភាព `PENDING`។
- **ស្វ័យប្រវត្តិកម្មវត្តមាន (Auto Attendance Sync)**:
  - នៅពេលចុច **Approve**, ប្រព័ន្ធនឹងបង្កើតកំណត់ត្រាវត្តមាន `EXCUSED` សម្រាប់ថ្ងៃដែលសុំច្បាប់ដោយស្វ័យប្រវត្តិ ធានាមិនឱ្យធ្លាក់ជា `ABSENT`។

---

## ៥. ការគ្រប់គ្រងបុគ្គលិក (Staff CRUD Management)

- **URL**: `/admin/staff`
- **សិទ្ធិចូលប្រើ**: `system_admin`, `hr_admin`

### សមត្ថភាពស្នូល:
1. **បង្កើតបុគ្គលិកថ្មី (Create Staff)**:
   - បញ្ចូលឈ្មោះ, អ៊ីមែល, Employee Code (e.g. `FLC-005`), លេខទូរស័ព្ទ, Department, Role, និង Work Schedule។
2. **កែប្រែព័ត៌មានបុគ្គលិក (Edit Staff)**:
   - កែប្រែព័ត៌មានទូទៅ និងអាច Reset Password ជូនបុគ្គលិក។
3. **បិទ/បើកដំណើរការគណនី (Toggle Status Active/Inactive)**:
   - ចុច Toggle មួយឃ្លីកដើម្បីបើក ឬបិទគណនីបុគ្គលិកភ្លាមៗ។
4. **ប្រព័ន្ធការពារ Smart Delete**:
   - រារាំងមិនឱ្យលុបបុគ្គលិកដែលមានទិន្នន័យវត្តមានចាស់ៗ ដើម្បីរក្សាភាពត្រឹមត្រូវនៃ Audit Logs។

---

## ៦. កំណត់ត្រាសវនកម្ម និងការកែតម្រូវ (Audit Logs & Manual Adjustments)

- **URL**: `/admin/audit-logs`
- **សិទ្ធិចូលប្រើ**: `system_admin`, `hr_admin`

### សមត្ថភាពស្នូល:
1. **ការកែតម្រូវដោយ Admin (Manual Attendance Adjustment)**:
   - ក្នុងករណីបុគ្គលិកភ្លេចទូរស័ព្ទ ឬមានធុរៈការងារក្រៅការិយាល័យ Admin អាចកែម៉ោង Check-in/Check-out ដោយផ្ទាល់បាន។
   - **លក្ខខណ្ឌតម្រូវ**: Admin ត្រូវតែបញ្ចូល **មូលហេតុ (Reason for adjustment)** ជាកាតព្វកិច្ច។
2. **កំណត់ត្រាសវនកម្មមិនអាចលុបបាន (Immutable Audit Trail)**:
   - រាល់ការកែតម្រូវនឹងបង្កើត Record ក្នុង `audit_logs` បញ្ជាក់ច្បាស់អំពី៖
     - អ្នកណាជាអ្នកកែប្រែ (Admin User ID & Name)
     - ទិន្នន័យចាស់ (Old Values) និងទិន្នន័យថ្មី (New Values)
     - IP Address និងកាលបរិច្ឆេទជាក់ស្តែង។

---

## ៧. ការកំណត់ប្រព័ន្ធទូទៅ (System Settings)

- **URL**: `/admin/settings`
- **សិទ្ធិចូលប្រើ**: `system_admin`

### ប៉ារ៉ាម៉ែត្រដែលអាចកែសម្រួលបាន:
- **Late Threshold Minutes**: រយៈពេលអនុគ្រោះមុនពេលគិតយឺត (លំនាំដើម: `30` នាទី)
- **QR Rotation Seconds**: រយៈពេលរលត់/ប្តូរកូដ QR ថ្មីលើ Kiosk (លំនាំដើម: `30` វិនាទី)
- **Work Hours**: ម៉ោងចាប់ផ្តើម និងបញ្ចប់ការងារផ្លូវការ។

