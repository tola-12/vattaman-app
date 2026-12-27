# បញ្ជី Routes និងសិទ្ធិចូលប្រើប្រាស់ (API & Route Registry)

ឯកសារនេះបង្ហាញពីបញ្ជី Routes ទាំងអស់នៅក្នុង [routes/web.php](file:///Users/mac/Projects/vattaman-app/routes/web.php), Controller Actions, HTTP Methods, Middleware, និងសិទ្ធិ Role ដែលអនុញ្ញាតឱ្យចូលប្រើប្រាស់។

---

## ១. តារាង Route សាធារណៈ (Public Routes)

| Method | URI | Route Name | Controller Action | Middleware | ការពិពណ៌នា |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | Closure (redirect បើ login រួច, ឬបង្ហាញ `welcome`) | - | ទំព័រដើម (`staff` $\rightarrow$ `staff.dashboard`, admin $\rightarrow$ `admin.attendance.dashboard`) |
| `GET` | `/login` | `login` | `AuthController@showLogin` | `guest` | បង្ហាញផ្ទាំង Login |
| `POST` | `/login` | - | `AuthController@login` | `guest` | ដំណើរការ Login ផ្ទៀងផ្ទាត់គណនី |

---

## ២. តារាង Route សម្រាប់បុគ្គលិក (Staff Portal Routes)

គ្រប់ Route ទាំងអស់ក្នុងផ្នែកនេះត្រូវបានការពារដោយ `middleware('auth', 'role:staff,hr_admin,system_admin')` និងមាន URL Prefix `/staff`៖

| Method | URI | Route Name | Controller Action | ការពិពណ៌នា |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/staff/dashboard` | `staff.dashboard` | `StaffDashboardController@index` | ផ្ទាំងផ្ទាល់ខ្លួនរបស់បុគ្គលិក (មើលវត្តមាន និងកាមេរ៉ាស្កេន QR) |
| `PUT` | `/staff/password` | `staff.password.update` | `StaffDashboardController@updatePassword` | ផ្លាស់ប្តូរពាក្យសម្ងាត់ផ្ទាល់ខ្លួន |
| `POST` | `/staff/scan/verify` | `staff.scan.verify` | `QrAttendanceController@verifyScan` | ផ្ទៀងផ្ទាត់ Raw QR Token និងកត់ត្រាវត្តមាន |
| `POST` | `/staff/leave-requests`| `staff.leave.store` | `LeaveRequestController@store` | ដាក់ពាក្យស្នើសុំច្បាប់សម្រាកថ្មី |
| `DELETE`| `/staff/leave-requests/{id}` | `staff.leave.cancel` | `LeaveRequestController@cancel` | លុបពាក្យសុំច្បាប់វិញ (ប្រសិនបើនៅ `PENDING`) |
| `POST` | `/staff/tasks` | `staff.tasks.store` | `TaskController@store` | បង្កើតកិច្ចការថ្មី (Day, Week, Month, Year) |
| `PATCH`| `/staff/tasks/{task}/toggle` | `staff.tasks.toggle` | `TaskController@toggle` | ប្តូរស្ថានភាពកិច្ចការ (Pending $\leftrightarrow$ Completed) |
| `DELETE`| `/staff/tasks/{task}` | `staff.tasks.destroy` | `TaskController@destroy` | លុបកិច្ចការចេញពី To-Do List |

---

## ៣. តារាង Route សម្រាប់រដ្ឋបាល (Admin & HR Routes)

គ្រប់ Route ទាំងអស់ក្នុងផ្នែកនេះត្រូវបានការពារដោយ `middleware('auth', 'role:hr_admin,system_admin')` និងមាន URL Prefix `/admin`៖

| Method | URI | Route Name | Controller Action | ការពិពណ៌នា |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/admin/dashboard` | `admin.dashboard` | `AttendanceDashboardController@index` | Dashboard វត្តមានសរុបប្រចាំថ្ងៃ |
| `GET` | `/admin/attendance/dashboard` | `admin.attendance.dashboard` | `AttendanceDashboardController@index` | Alias ទៅកាន់ Dashboard វត្តមាន |
| `GET` | `/admin/attendance/export` | `admin.attendance.export` | `AttendanceDashboardController@exportCsv` | ទាញយករបាយការណ៍វត្តមានជាឯកសារ CSV |
| `POST` | `/admin/attendance/adjust` | `admin.attendance.adjust` | `AttendanceAdjustmentController@store` | Admin កែតម្រូវម៉ោងវត្តមានដោយផ្ទាល់ (មាន Audit Log) |
| `GET` | `/admin/leaves` | `admin.leaves.index` | `AdminLeaveController@index` | បញ្ជីពាក្យសុំច្បាប់របស់បុគ្គលិកទាំងអស់ |
| `PATCH`| `/admin/leaves/{id}/approve` | `admin.leaves.approve` | `AdminLeaveController@approve` | អនុម័តច្បាប់ និង Auto-Sync វត្តមានជា `EXCUSED` |
| `PATCH`| `/admin/leaves/{id}/reject` | `admin.leaves.reject` | `AdminLeaveController@reject` | បដិសេធពាក្យសុំច្បាប់ |
| `GET` | `/admin/staff` | `admin.staff.index` | `StaffController@index` | បញ្ជីបុគ្គលិកទាំងអស់ក្នុងអង្គការ |
| `GET` | `/admin/staff/create` | `admin.staff.create` | `StaffController@create` | ទម្រង់បង្កើតបុគ្គលិកថ្មី |
| `POST` | `/admin/staff` | `admin.staff.store` | `StaffController@store` | រក្សាទុកបុគ្គលិកថ្មីក្នុង Database |
| `GET` | `/admin/staff/{id}/edit` | `admin.staff.edit` | `StaffController@edit` | ទម្រង់កែប្រែព័ត៌មានបុគ្គលិក |
| `PUT` | `/admin/staff/{id}` | `admin.staff.update` | `StaffController@update` | រក្សាទុកការកែប្រែព័ត៌មានបុគ្គលិក |
| `DELETE`| `/admin/staff/{id}` | `admin.staff.destroy` | `StaffController@destroy` | លុបបុគ្គលិក (ការពារដោយ Smart Delete Safeguard) |
| `PATCH`| `/admin/staff/{id}/toggle` | `admin.staff.toggle` | `StaffController@toggleStatus` | បិទ/បើក ដំណើរការគណនី (Active/Inactive) |
| `GET` | `/admin/qr/kiosk` | `admin.qr.kiosk` | `QrAttendanceController@showKiosk` | បង្ហាញផ្ទាំង Kiosk Fullscreen នៅមាត់ទ្វារការិយាល័យ |
| `GET` | `/admin/qr/active-token` | `admin.qr.active-token` | `QrAttendanceController@getActiveToken` | ទាញយក Token ថ្មីរៀងរាល់ 30 វិនាទីសម្រាប់ Kiosk |
| `GET` | `/admin/audit-logs` | `admin.audit-logs.index` | `AuditLogController@index` | មើលកំណត់ត្រាសវនកម្មរាល់ការកែប្រែទិន្នន័យ |
| `GET` | `/admin/settings` | `admin.settings.index` | `SettingController@index` | ទម្រង់កែប្រែ System Settings |
| `PUT` | `/admin/settings` | `admin.settings.update` | `SettingController@update` | រក្សាទុកការកំណត់ប្រព័ន្ធ (Threshold, Rotation) ជាមួយ Audit Log (`old_values`/`new_values`) |
| `GET` | `/admin/schedules` | `admin.schedules.index` | `WorkScheduleController@index` | បញ្ជីកាលវិភាគម៉ោងធ្វើការ និងបុគ្គលិក |
| `POST` | `/admin/schedules` | `admin.schedules.store` | `WorkScheduleController@store` | បង្កើតកាលវិភាគថ្មី (validate `H:i` & order, auto-calc scan window ±30m) |
| `POST` | `/admin/schedules/assign` | `admin.schedules.assign` | `WorkScheduleController@assignToStaff` | កំណត់កាលវិភាគធ្វើការឱ្យបុគ្គលិក |
| `PUT` | `/admin/profile/password` | `admin.profile.password` | `AdminProfileController@updatePassword` | ប្តូរពាក្យសម្ងាត់ Admin |

---

## ៤. ដំណើរការ Logout & AI Chat (Authenticated)

| Method | URI | Route Name | Controller Action | Middleware |
| :--- | :--- | :--- | :--- | :--- |
| `POST` | `/logout` | `logout` | `AuthController@logout` | `auth` (CSRF protected — `GET /logout` ត្រូវបានដកចេញ) |
| `POST` | `/ai/chat` | `ai.chat` | Closure (`VattamanAiService@ask`) | `auth`, `throttle:30,1` |

