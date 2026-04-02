# MU Green — Phase 1

เว็บแอปสำหรับกรอกและจัดการข้อมูลสิ่งแวดล้อมของมหาวิทยาลัยมหิดล (Phase 1: หน้า UI นำเข้าข้อมูล ไม่รวมการคำนวณ GHG และ Dashboard จริง)

## เทคโนโลยี

- Laravel 12, PHP 8.2+
- Laravel Breeze (Blade + Alpine.js)
- Tailwind CSS v4 (`@tailwindcss/vite`)
- MySQL 8 (หรือ SQLite สำหรับพัฒนา)

## การติดตั้ง

```bash
composer install
cp .env.example .env
php artisan key:generate
```

ตั้งค่า `.env`: `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` สำหรับ MySQL หรือใช้ SQLite (ค่าเริ่มต้นใน `.env.example`)

```bash
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

## บัญชีทดสอบ (หลัง seed)

- MU Super Admin: `admin@mahidol.ac.th` / `password`
- Faculty Staff: `staff@mahidol.ac.th` / `password`

## โครงสร้างสำคัญ

- หลังล็อกอิน: เลือกคณะ / location / ปีงบ (`/select-context`) เก็บใน session
- ข้อมูลคณะ: `/faculty/*` (ต้องมีบริบทใน session)
- ผู้ดูแลระบบ: `/admin/users`, `/admin/settings`
- API สำหรับ AJAX (session): `/api/faculties/{id}/locations`, `/api/buildings`

## ความปลอดภัยและ PDPA

- ไม่บันทึกรหัสผ่านหรือข้อมูลส่วนบุคคลลง log
- อัปโหลดไฟล์เก็บนอก `public/` (disk `local`)
- ตรวจสอบสิทธิ์ด้วย middleware และตรรกะใน controller

## การทดสอบ

```bash
php artisan test
```
