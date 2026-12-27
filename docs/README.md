# Vattaman Attendance System Documentation

> **ប្រព័ន្ធគ្រប់គ្រងវត្តមានបុគ្គលិក Vattaman (Vattaman Smart HR & Attendance System)**  
> ឯកសារបច្ចេកទេស និងសេចក្តីណែនាំលម្អិតអំពីស្ថាបត្យកម្មប្រព័ន្ធ លំហូរការងារ មូលដ្ឋានទិន្នន័យ និងមុខងារទាំងអស់នៃគម្រោង។

---

## 📚 មាតិកាឯកសារ (Documentation Index)

សូមជ្រើសរើសឯកសារដែលលោកអ្នកចង់អានតាមផ្នែកនីមួយៗដូចខាងក្រោម៖

| ឯកសារ (Document) | ខ្លឹមសារសង្ខេប (Summary) |
| :--- | :--- |
| **[1. ស្ថាបត្យកម្មប្រព័ន្ធ (Architecture)](./architecture.md)** | បច្ចេកវិទ្យាប្រើប្រាស់, រចនាសម្ព័ន្ធ Folder, Security Layer, Design Patterns |
| **[2. លំហូរការងារប្រព័ន្ធ (Workflows & Flows)](./flows.md)** | លំហូរ QR Kiosk, ការគណនាវត្តមាន/យឺត, ការសុំច្បាប់, Auto-Absent Cron |
| **[3. មូលដ្ឋានទិន្នន័យ (Database Schema & ERD)](./database.md)** | ដ្យាក្រាម ERD, តារាងទិន្នន័យទាំង ២៥, Foreign Keys, Smart Delete Safeguard |
| **[4. កាតាឡុកមុខងារ (Features Inventory)](./features.md)** | Admin Dashboard, Staff Portal, Kiosk Display, Leave Management, Audit Logs |
| **[5. ការដំឡើង និងដាក់ឱ្យដំណើរការ (Deployment)](./deployment.md)** | Local ServBay Setup, TiDB Cloud, Vercel Serverless, SSL CA & Troubleshooting |
| **[6. បញ្ជី Routes & Permissions (API & Routes)](./api-routes.md)** | តារាង Route ទាំងអស់, HTTP Methods, Middleware, និងសិទ្ធិចូលប្រើប្រាស់ |
| **[7. បច្ចុប្បន្នភាព & Smart HR Roadmap](./current-status.md)** | ស្ថិតិគម្រោង, មុខងារដែលមានរួច, គម្លាត & ផែនទីបង្ហាញផ្លូវទៅ Smart HR System |

---

## 🌟 ទិដ្ឋភាពទូទៅនៃគម្រោង (Project Overview)

**Vattaman Attendance System** គឺជាប្រព័ន្ធគ្រប់គ្រងវត្តមានបុគ្គលិកឆ្លាតវៃតាមរយៈ **Dynamic QR Code** ដែលរចនាឡើងដើម្បីផ្តល់នូវ៖
1. **សុក្រឹតភាពខ្ពស់ (High Integrity)**: QR Code នៅលើផ្ទាំង Kiosk ប្តូរកូដថ្មីស្វ័យប្រវត្តិរៀងរាល់ 30 វិនាទី (ការពារមិនឱ្យបុគ្គលិកថតរូបផ្ញើឱ្យគ្នាស្កេនជំនួស)។
2. **ការគណនាយឺតតាមក្បួនជាក់លាក់ (Configurable Late Calculation - Mode B)**: អនុញ្ញាតឱ្យស្កេនក្នុងចន្លោះពេល Scan Window និងគណនាចំនួននាទីយឺតយ៉ាងសុក្រឹតផ្អែកលើ Start Time នៃវេននីមួយៗ (ព្រឹក/រសៀល)។
3. **ការគ្រប់គ្រងច្បាប់សម្រាកពេញលេញ (Full Leave Lifecycle)**: បុគ្គលិកអាចសុំច្បាប់តាមទូរស័ព្ទ ហើយនៅពេល Admin អនុម័ត ប្រព័ន្ធនឹងកែប្រែស្ថានភាពវត្តមានទៅជា `EXCUSED` ដោយស្វ័យប្រវត្តិ។
4. **ការការពារទិន្នន័យប្រវត្តិសាស្ត្រ (Smart Delete Safeguards)**: មិនអនុញ្ញាតឱ្យលុបបុគ្គលិកដែលមានប្រវត្តិកត់ត្រាវត្តមានរួចនោះទេ ដើម្បីការពារបាត់បង់ទិន្នន័យសវនកម្ម (Audit trail)។

---

## 🛠️ បច្ចេកវិទ្យាស្នូល (Core Tech Stack)

```
Frontend:  Blade Templates + Tailwind CSS v4 + Alpine.js / HTML5-QRCode Scanner
Backend:   PHP 8.3+ + Laravel 13 Framework (Strict Types, Pint PSR-12)
Database:  MySQL 8.0 / SQLite (Testing) / TiDB Cloud Serverless (Production)
Security:  SHA-256 Dynamic Tokens, Role-Based Access Control (RBAC), CSRF, Throttled AI API
AI:        VattamanAiService (Gemini API via config/services.php + DB fallback)
Hosting:   Localhost Server (Dev) / Vercel Serverless Functions + TiDB (Cloud)
```

---

## 🚀 របៀបចាប់ផ្តើមដំណើរការរហ័ស (Quick Start)

### ១. Local Development (ម៉ាស៊ីនផ្ទាល់)
```bash
# ១. Clone Repository
git clone https://github.com/tola-12/vattaman-app.git
cd vattaman-app

# ២. ដំឡើង Composer & NPM Packages
composer install
npm install && npm run build

# ៣. កំណត់ .env (ប្រើ Local ServBay MySQL)
cp .env.example .env
php artisan key:generate

# ៤. Migrate & Seed Database
php artisan migrate --seed

# ៥. បើក Local Server
php artisan serve
```

ចូលទៅកាន់ Browser: **[http://localhost:8000](http://localhost:8000)**  
គណនី Admin លំនាំដើម (local demo): `admin@vattaman.kh` / `password123` (ប៊ូតុង Demo Quick Fill បង្ហាញតែពេល `APP_ENV=local` ប៉ុណ្ណោះ)

