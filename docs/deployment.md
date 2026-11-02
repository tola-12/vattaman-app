# ការដំឡើង និងការដាក់ឱ្យដំណើរការ (Deployment & Environment Guide)

ឯកសារនេះណែនាំលម្អិតអំពីរបៀបរៀបចំ **Local Development Environment** និងការដាក់ឱ្យដំណើរការលើ **Cloud Hosting / Server (Vercel, TiDB Cloud, VPS)** ព្រមទាំងវិធីដោះស្រាយបញ្ហាបច្ចេកទេសទូទៅ (Troubleshooting)។

---

## ១. ការរៀបចំលើ Localhost (Local Development Setup)

### ក. តម្រូវការជាមុន (Prerequisites)
- **PHP**: កំណែ `8.3` ឬខ្ពស់ជាងនេះ (ជាមួយ Extensions: `pdo_mysql`, `mbstring`, `openssl`, `bcmath`, `curl`)
- **Composer**: កំណែចុងក្រោយ
- **Node.js**: កំណែ `18.x` ឬ `20.x` និង `npm`
- **MySQL Database**: កំណែ `8.0+` (ឧ. ដំណើរការតាមរយៈ ServBay, Docker, ឬ Homebrew)

### ខ. ជំហានដំឡើងលើម៉ាស៊ីន (Setup Steps)
```bash
# ១. Clone repository និងចូលទៅកាន់ Folder
cd flc-attendance-system
git checkout develop

# ២. ដំឡើង PHP Dependencies
composer install

# ៣. ដំឡើង NPM Packages & Build Frontend Assets
npm install
npm run build

# ៤. រៀបចំ Environment File (.env)
cp .env.example .env
php artisan key:generate
```

### គ. ការកំណត់ `.env` សម្រាប់ Local MySQL (ឧ. ServBay):
```ini
APP_NAME="FLC Attendance System"
APP_ENV=local
APP_KEY=base64:YOUR_APP_KEY_HERE
APP_DEBUG=true
APP_TIMEZONE=Asia/Phnom_Penh
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=flc_attendance_db
DB_USERNAME=root
DB_PASSWORD=ServBay.dev
MYSQL_ATTR_SSL_CA=

SESSION_DRIVER=database
SESSION_LIFETIME=120
QUEUE_CONNECTION=database
CACHE_STORE=database
```

### ឃ. រៀបចំ Database និងចាប់ផ្តើម Server:
```bash
# បង្កើតតារាង និងបញ្ចូលគណនីគំរូ
php artisan migrate:fresh --seed

# បើកដំណើរការ Development Server
php artisan serve
```
ចូលទៅកាន់: **[http://localhost:8000](http://localhost:8000)**

---

## ២. យុទ្ធសាស្ត្រដាក់ឱ្យដំណើរការលើ Cloud (Production Deployment)

### ជម្រើសទី ១: Vercel Serverless + TiDB Cloud (Singapore)
គម្រោងនេះត្រូវបានរៀបចំរួចជាស្រេចសម្រាប់ Vercel តាមរយៈ [vercel.json](file:///Users/mac/Projects/flc-attendance-system/vercel.json) និង [api/index.php](file:///Users/mac/Projects/flc-attendance-system/api/index.php)។

```
                     ┌──────────────────┐
                     │   User Browser   │
                     │  (Phnom Penh)    │
                     └────────┬─────────┘
                              │ HTTPS
                              ▼
                     ┌──────────────────┐
                     │ Vercel Serverless│
                     │  (api/index.php) │
                     └────────┬─────────┘
                              │ TLS (cacert.pem)
                              ▼
                     ┌──────────────────┐
                     │    TiDB Cloud    │
                     │ (ap-southeast-1) │
                     └──────────────────┘
```

#### ចំណុចសំខាន់សម្រាប់ Vercel:
1. **SSL Certificate Bundle**:
   - TiDB Cloud តម្រូវឱ្យមានការតភ្ជាប់តាមរយៈ TLS/SSL។
   - គម្រោងនេះបានបញ្ចូល Mozilla Root CA bundle នៅក្នុង [config/cacert.pem](file:///Users/mac/Projects/flc-attendance-system/config/cacert.pem)។
   - នៅក្នុង [config/database.php](file:///Users/mac/Projects/flc-attendance-system/config/database.php), ប្រព័ន្ធនឹងដំណើរការ SSL CA ដោយស្វ័យប្រវត្តិប្រសិនបើតភ្ជាប់ទៅកាន់ Remote Host (TiDB Cloud) ប៉ុន្តែ **មិនប្រើ SSL ឡើយ** ប្រសិនបើតភ្ជាប់ទៅកាន់ `127.0.0.1` (Localhost)។
2. **Reverse Proxy & Sessions**:
   - Vercel ដំណើរការពីក្រោយ Reverse Proxy។ នៅក្នុង `bootstrap/app.php`, `$middleware->trustProxies(at: '*')` ត្រូវបានកំណត់ដើម្បីធានាថា Session Cookies មិនត្រូវបាត់បង់នៅពេល Redirect ឡើយ។
3. **Environment Variables លើ Vercel Dashboard**:
   - `APP_KEY`: បញ្ចូលតម្លៃ APP_KEY ដូចគ្នានឹង `.env`
   - `APP_ENV`: `production`
   - `APP_DEBUG`: `false`
   - `DB_HOST`: `gateway01.ap-southeast-1.prod.aws.tidbcloud.com`
   - `DB_PORT`: `4000`
   - `DB_DATABASE`: `flc_attendance`
   - `DB_USERNAME`: `{tidb_username}`
   - `DB_PASSWORD`: `{tidb_password}`
   - `SESSION_DRIVER`: `database`

---

### ជម្រើសទី ២: VPS / Cloud Server នៅ Singapore (ដំណោះស្រាយល្បឿនលឿនបំផុត)
> [!TIP]
> ដោយសារ Vercel Free Plan ដំណើរការ Serverless Functions នៅតំបន់ US-East (ឆ្លងទ្វីបពីកម្ពុជា) ការដាក់ឱ្យដំណើរការលើ **VPS នៅសិង្ហបុរី** (ដូចជា DigitalOcean Singapore Droplet, Linode, ឬ AWS Singapore) គឺជាជម្រើសដ៏ល្អឥតខ្ចោះបំផុតសម្រាប់ Production៖

1. **ដំឡើង Nginx + PHP 8.3-FPM + MySQL លើ VPS**
2. **កំណត់ VirtualHost Nginx**:
```nginx
server {
    listen 80;
    server_name attendance.flc.org.kh;
    root /var/www/flc-attendance-system/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```
3. **បើក SSL ដោយឥតគិតថ្លៃតាមរយៈ Let's Encrypt**:
```bash
sudo certbot --nginx -d attendance.flc.org.kh
```

---

## ៣. ការកំណត់ Cron Job សម្រាប់ដំណើរការស្វ័យប្រវត្តិ (Scheduler)

នៅលើ Server ដំណើរការ command `crontab -e` ហើយបន្ថែមបន្ទាត់ខាងក្រោម៖

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

Laravel Scheduler នឹងដំណើរការស្វ័យប្រវត្តិនូវ៖
- `attendance:mark-absent`: កត់ត្រា Absent រៀងរាល់ថ្ងៃចន្ទ ដល់ សុក្រ វេលាម៉ោង 19:00 (Asia/Phnom_Penh)
- `qr:cleanup --days=1`: សម្អាត QR Tokens ចាស់ៗរាល់ពាក់កណ្តាលអធ្រាត្រ 00:00។

---

## ៤. បញ្ហាបច្ចេកទេស និងដំណោះស្រាយ (Troubleshooting FAQ)

### ១. បញ្ហា: `Cannot connect to MySQL using SSL`
- **មូលហេតុ**: Local MySQL នៅលើ ServBay/XAMPP មិនមានបើក SSL ទេ ប៉ុន្តែប្រព័ន្ធព្យាយាមភ្ជាប់ដោយប្រើ SSL CA។
- **ដំណោះស្រាយ**: ពិនិត្យមើល [config/database.php](file:///Users/mac/Projects/flc-attendance-system/config/database.php)។ ប្រព័ន្ធត្រូវបានកែសម្រួលរួចរាល់ ដោយវានឹងមិនបញ្ជូន SSL CA ឡើយ ប្រសិនបើ `DB_HOST` គឺជា `127.0.0.1` ឬ `localhost`។

### ២. បញ្ហា: `Database file at path [.../database.sqlite] does not exist`
- **មូលហេតុ**: Environment Variables របស់ MySQL មិនត្រូវបានឆ្លងផុតលើ Serverless Function ធ្វើឱ្យ Laravel ងាកទៅប្រើលំនាំដើម `sqlite`។
- **ដំណោះស្រាយ**: ប្រព័ន្ធបានប្តូរ Default Fallback ក្នុង `config/database.php` មកជា `'mysql'` រួចរាល់ ធានាថានឹងមិន crash ដោយសារ sqlite ឡើយ។

### ៣. បញ្ហា: Login ជាប់ហើយ ប៉ុន្តែមិនបញ្ជូនទៅ Dashboard (ជាប់នៅ Login ដដែល)
- **មូលហេតុ**: បញ្ហា Session Cookie មិនត្រូវបាន Save ដោយសារ HTTPS / Proxy Mismatch។
- **ដំណោះស្រាយ**: កំណត់ `$middleware->trustProxies(at: '*')` ក្នុង `bootstrap/app.php` និងកំណត់ `SESSION_DRIVER=database`។

