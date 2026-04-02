# AI Agent Prompt: MU Green Web Application — Phase 1 Frontend (Data Entry Module)

---

## 🎯 ROLE & OBJECTIVE

You are an expert **Laravel Full-Stack Developer**. Your task is to build the **Phase 1 Frontend** of the **MU Green Web Application** — an environmental data management system for Mahidol University (มหาวิทยาลัยมหิดล). This phase focuses exclusively on the **data entry (ข้อเสนอ/การนำเข้าข้อมูล) frontend UI**, without backend computation or dashboard logic.

---

## 📋 PROJECT CONTEXT

**Project Name:** ระบบ MU Green (MU Green Environmental Data Management System)

**Owner:** กองกายภาพและสิ่งแวดล้อม มหาวิทยาลัยมหิดล

**Purpose:** Collect, manage, and report environmental data covering GHG emissions (Scope 1, 2, 3), energy, water, waste, buildings, procurement, travel, and investments across all Mahidol University faculties/departments.

**Budget:** 800,000 THB | **Timeline:** 635 days (21 months)

---

## 🛠️ TECH STACK

| Layer | Technology |
|---|---|
| Framework | **Laravel 12** (PHP 8.2+) |
| Frontend Styling | **Tailwind CSS v4** |
| JavaScript | **Alpine.js** (or Livewire for reactivity) |
| Icons | **Heroicons** |
| Charts (placeholder) | **Chart.js** (stub only in Phase 1) |
| Database | **MySQL 8** |
| Authentication | **Laravel Breeze** (with role middleware) |
| File Upload | Laravel Storage (local disk for dev) |
| Localization | Thai (th) as default, English (en) as secondary |

**Laravel 12 Specific Notes:**
- Use PHP 8.2+ features (readonly properties, enums for roles/statuses)
- Routing: use `Route::resource()` and `Route::apiResource()`; all route files remain in `routes/` directory
- Middleware registration: use the fluent `->middleware()` chain in `bootstrap/app.php` (no `Http/Kernel.php`)
- Model casting: use native `Enum` casts for `role`, `energy_type`, `usage_type`, `travel_type`
- Validation: use `#[Validate]` attribute (Laravel 12 feature) on Form Request properties where applicable
- Breeze stack: install with `php artisan breeze:install blade --dark` for Blade + Alpine.js stack
- Tailwind CSS v4: use `@import "tailwindcss"` syntax in CSS entry file (no `tailwind.config.js` required unless customizing); use Vite plugin `@tailwindcss/vite`
- Do NOT use `Http/Kernel.php` — it no longer exists in Laravel 12
- Do NOT use `app/Providers/RouteServiceProvider.php` — routes are auto-discovered via `bootstrap/app.php`

**Naming conventions:**
- PHP: PSR-12, snake_case for DB columns, camelCase for variables
- Blade: kebab-case for component names
- Routes: `resource` + `api` prefix for AJAX endpoints
- All UI text must appear in **Thai** with English labels in parentheses where applicable

---

## 👥 USER ROLES & PERMISSIONS

Build a **Role-Based Access Control (RBAC)** system with 4 roles:

| Role | Thai Name | Permissions |
|---|---|---|
| `mu_super_admin` | MU Super Admin (กองกายภาพฯ) | Full access: edit all data, view all dashboards, manage users, manage master data |
| `mu_executive` | MU Executive (ผู้บริหาร ม.) | View MU Dashboard, view all raw data (read-only) |
| `faculty_executive` | Faculty Executive (ผู้บริหารคณะ) | View Faculty Dashboard, view faculty raw data (read-only) |
| `faculty_staff` | Faculty Staff (เจ้าหน้าที่คณะ) | Edit faculty data, add/remove users within faculty |

**Implementation:**
- Create `roles` table and `role_user` pivot (or use `role` column on `users`)
- Create `RoleMiddleware` and register in `bootstrap/app.php` using Laravel 12's fluent middleware API
- Gate definitions for each permission group
- All authenticated routes protected; guest can only see public dashboard (stubbed in Phase 1)

---

## 🗄️ DATABASE SCHEMA (Phase 1 required tables)

Create migrations for the following tables:

```sql
-- Core auth
users (id, name, email, password, role, faculty_id, is_active, created_at, updated_at)

-- Organizational structure
universities (id, name_th, name_en)
campuses (id, university_id, name_th, name_en)
faculties (id, campus_id, name_th, name_en, env_policy_url)
departments (id, faculty_id, name_th, name_en)
locations (id, faculty_id, address, gps_lat, gps_lng, description)

-- Area & Population
faculty_areas (id, faculty_id, fiscal_year, total_area_sqm, green_horizontal_sqm, green_vertical_sqm, parking_sqm)
faculty_populations (id, faculty_id, fiscal_year, students, staff, visitors, contractors)

-- Buildings
buildings (id, faculty_id, name, floors, ground_floor_area_sqm, total_usable_area_sqm, ac_area_sqm, is_smart_building, fiscal_year)
building_smart_options (id, building_id, option_key, selected)
smart_building_options_master (id, option_key, label_th, fiscal_year, is_active)

-- Procurement (วัตถุดิบและบริการ)
procurement_categories (id, name_th, fiscal_year, is_active, created_by)
procurement_items (id, faculty_id, fiscal_year, category_id, name, quantity, unit, price, purchased_by, transport_method, transport_distance_km, usage_type, created_by)

-- Energy (พลังงานไฟฟ้า)
energy_records (id, faculty_id, fiscal_year, month, energy_type, source, quantity_kwh, building_id, usage_type, created_by)
-- energy_type: grid | solar_central | solar_self | clean_other
-- usage_type: self | tenant | from_landlord

-- Water (น้ำใช้)
water_records (id, faculty_id, fiscal_year, month, water_source, quantity_m3, building_id, usage_type, created_by)

-- Waste (กากของเสีย)
waste_categories (id, name_th, fiscal_year, is_active)
waste_records (id, faculty_id, fiscal_year, period_type, period_value, waste_category_id, quantity_kg, management_method, building_id, created_by)
-- period_type: daily | monthly | quarterly | annual

-- Travel (การเดินทาง)
travel_records (id, faculty_id, fiscal_year, travel_type, origin, destination, distance_km, vehicle_type, fuel_type, traveler_count, created_by)
-- travel_type: business_trip | commute

-- Sold Products (สินค้าที่จำหน่าย)
product_records (id, faculty_id, fiscal_year, name, quantity, unit, price, transport_method, transport_distance_km, ghg_production, ghg_use, ghg_disposal, created_by)

-- Investments (การลงทุน)
investment_records (id, faculty_id, fiscal_year, name, investment_unit, amount, ghg_per_unit, created_by)

-- File attachments
attachments (id, attachable_type, attachable_id, filename, original_name, path, uploaded_by)

-- Fiscal year settings
fiscal_years (id, year, is_active)
```

---

## 📁 LARAVEL PROJECT STRUCTURE

```
app/
  Http/
    Controllers/
      Auth/
      Admin/           ← MU Super Admin controllers
      Faculty/         ← Faculty Staff/Executive controllers
      Public/          ← Public-facing (no auth)
    Middleware/
      RoleMiddleware.php
      CheckFacultyAccess.php
  Models/
    User.php, Faculty.php, Building.php, EnergyRecord.php ...
  Policies/
resources/
  views/
    layouts/
      app.blade.php       ← Main authenticated layout
      public.blade.php    ← Public layout
    components/
      sidebar.blade.php
      topbar.blade.php
      card.blade.php
      form/
        input.blade.php
        select.blade.php
        file-upload.blade.php
    pages/
      auth/
      admin/
      faculty/
        dashboard.blade.php
        general-info/
        buildings/
        procurement/
        energy/
        water/
        waste/
        travel/
        products/
        investments/
      public/
routes/
  web.php
  api.php
database/
  migrations/
  seeders/
    RoleSeeder.php
    FacultySeeder.php        ← Seed sample faculties
    FiscalYearSeeder.php
    SmartBuildingOptionSeeder.php
```

---

## 🖥️ PAGES TO BUILD IN PHASE 1

### A. Authentication Pages

1. **Login** (`/login`) — Email + Password, show MU Green logo, Thai UI
2. **Forgot Password** — Standard Laravel Breeze flow

---

### B. Layout & Navigation

**Sidebar** (authenticated users) — show menu items based on role:
- หน้าหลัก (Dashboard stub)
- ข้อมูลส่วนงาน
  - ข้อมูลทั่วไป
  - ประชากร
  - อาคาร
- การนำเข้าข้อมูล
  - วัตถุดิบและบริการ
  - พลังงานไฟฟ้า
  - น้ำใช้
  - กากของเสีย
  - การเดินทาง
  - สินค้าที่จำหน่าย
  - การลงทุน
- จัดการผู้ใช้งาน (mu_super_admin & faculty_staff only)
- ตั้งค่าระบบ (mu_super_admin only)

**Topbar:** Show logged-in user name, role badge, faculty name, and logout button.

---

### C. Step 1: Department & Fiscal Year Selection

**Route:** `GET /select-context`

This is the **first page after login**. User must select:
- คณะ/ส่วนงาน (Faculty/Department) — Dropdown listing all accessible faculties
- Location ย่อย — Sub-location dropdown (populated via AJAX based on faculty)
- ปีงบประมาณ — Fiscal Year dropdown (from `fiscal_years` table)

Store selection in session (`session(['selected_faculty_id' => ..., 'fiscal_year' => ...])`). Show persistent context indicator in topbar after selection.

---

### D. ข้อมูลทั่วไป (General Information)

**Route:** `GET /faculty/general-info`

**Form sections:**

**6.1.1 ข้อมูลหน่วยงาน (Organization Info)**
- ชื่อคณะ/ส่วนงาน (read-only, from DB)
- ชื่อสังกัด / วิทยาเขต / มหาวิทยาลัย (read-only hierarchy display)
- ที่อยู่ (text area)
- GPS Location (lat/lng inputs with map picker button — stub the map UI, wire up later)
- นโยบายสิ่งแวดล้อม URL (text input with validation `url`)
- รางวัลด้านสิ่งแวดล้อม (text input + URL)
- โครงการด้านสิ่งแวดล้อม (URL input)
- ไฟล์ประชาสัมพันธ์ (file upload, accept: PDF, images)

**6.1.2 ขนาดพื้นที่ (Area)**
- พื้นที่ทั้งหมด (m²)
- พื้นที่สีเขียวแนวราบและพื้นที่ป่า (m²)
- พื้นที่สีเขียวแนวตั้งหรือในอาคาร (m²)
- พื้นที่จอดรถทุกชั้น (m²)

**6.1.3 ประชากร (Population)** — for selected fiscal year
- นักศึกษา (number input)
- บุคลากร (number input)
- ผู้ใช้บริการ (number input)
- ผู้รับเหมาช่วง (number input)

All inputs: number validation, positive values only. Show summary card at top when data exists.

---

### E. อาคาร (Buildings) — 6.2

**Route:** `GET /faculty/buildings` → List all buildings for selected faculty/fiscal year

**Building List Page:**
- Sortable table with columns: ชื่ออาคาร, จำนวนชั้น, พื้นที่ใช้สอย (m²), Smart Building badge, Actions (Edit/Delete)
- "เพิ่มอาคาร" button → modal or dedicated form page

**Building Form (Add/Edit):**
- ชื่ออาคาร (text, required)
- จำนวนชั้น (integer, min: 1)
- พื้นที่ชั้นล่าง (m²), พื้นที่ใช้สอยทุกชั้น (m²), พื้นที่ปรับอากาศ (m²)
- ฟังก์ชันการใช้งาน (textarea)
- Smart Building checklist — render checkboxes from `smart_building_options_master` table for the fiscal year. If ≥ 5 checked → show "🏢 Smart Building" badge automatically (Alpine.js reactive counter)

---

### F. วัตถุดิบและบริการ (Procurement) — 6.3

**Route:** `GET /faculty/procurement`

**List Page:** Table with pagination (15 rows/page). Columns: ชื่อรายการ, หมวดหมู่, จำนวน, ราคา, ผู้จัดซื้อ, วิธีขนส่ง, Actions.

**Add/Edit Form:**
- หมวดหมู่ (dropdown from `procurement_categories`)
- ชื่อรายการวัตถุดิบ/บริการ
- จำนวน (number) + หน่วย (text)
- ราคา (number, Thai Baht)
- จัดซื้อโดย: Radio — "ส่วนงานจัดซื้อเอง" / "ผู้จ้างเหมา"
- วิธีการขนส่ง (dropdown: ทางบก / ทางน้ำ / ทางอากาศ / ไม่มีการขนส่ง)
- ระยะทางขนส่ง (km, show/hide based on transport method)
- ประเภทการใช้งาน (dropdown: ส่วนงานใช้เอง / ผู้เช่า/ร้านค้า / ใช้จากผู้ให้เช่า)

**Import Excel button** → file upload input (`.xlsx` only), store file, show "รอประมวลผล" status badge (actual processing in Phase 2).

---

### G. พลังงานไฟฟ้า (Energy) — 6.4

**Route:** `GET /faculty/energy`

**List Page:** Filter by month + energy type. Table with: เดือน, ประเภทพลังงาน, แหล่งพลังงาน, ปริมาณ (kWh), อาคาร, ผู้ใช้.

**Add/Edit Form:**
- เดือน (month picker: Jan–Dec of fiscal year)
- ประเภทพลังงาน (dropdown):
  - ไฟฟ้าจากการไฟฟ้า (Grid)
  - พลังงานแสงอาทิตย์ (ติดตั้งโดยมหาวิทยาลัย)
  - พลังงานแสงอาทิตย์ (ติดตั้งเอง)
  - พลังงานสะอาดอื่นๆ
- ปริมาณการใช้ (kWh, decimal)
- อาคารที่อยู่ภายใต้มิเตอร์ (multi-select from buildings list, AJAX load)
- ประเภทผู้ใช้ (dropdown: ส่วนงานใช้เอง / ผู้เช่า/ร้านค้า / เราใช้จากผู้ให้เช่า)

> Note: MU Super Admin can import bulk data via Excel upload (same UI pattern as procurement).

---

### H. น้ำใช้ (Water) — 6.5

**Route:** `GET /faculty/water`

Same UI pattern as Energy. Fields:
- เดือน
- แหล่งน้ำ (dropdown: การประปานครหลวง / การประปาส่วนภูมิภาค / น้ำบาดาล / น้ำฝน / อื่นๆ)
- ปริมาณการใช้ (m³, decimal)
- อาคารที่อยู่ภายใต้มิเตอร์ (multi-select)
- ประเภทผู้ใช้ (same 3 options as energy)

---

### I. กากของเสีย (Waste) — 6.6

**Route:** `GET /faculty/waste`

**List Page:** Filter by waste category + period type.

**Add/Edit Form:**
- ประเภทกากของเสีย (dropdown from `waste_categories`)
- ช่วงเวลารายงาน (radio): รายวัน / รายเดือน / รายไตรมาส / รายปี
  - Show appropriate date/period picker based on selection
- ปริมาณ (kg)
- วิธีการจัดการ (dropdown: ฝังกลบ / เผา / รีไซเคิล / Composting / อื่นๆ)
- อาคารที่เกิดของเสีย (single-select from buildings)

---

### J. การเดินทาง (Travel) — 6.7

**Route:** `GET /faculty/travel`

**Two tabs:** "เดินทางเชิงธุรกิจ (Business Trip)" | "เดินทางมาทำงาน (Commute)"

**Add/Edit Form (shared fields):**
- ต้นทาง (text)
- ปลายทาง (text)
- ระยะทาง (km)
- ประเภทยานพาหนะ (dropdown: รถยนต์ส่วนตัว / รถโดยสาร / รถไฟ / เครื่องบิน / เรือ / อื่นๆ)
- เชื้อเพลิงที่ใช้ (dropdown: น้ำมันเบนซิน / น้ำมันดีเซล / ไฟฟ้า / ก๊าซ NGV/LPG / อื่นๆ)
- จำนวนผู้เดินทาง (integer, min 1)

---

### K. สินค้าที่จำหน่าย (Sold Products) — 6.8

**Route:** `GET /faculty/products`

**Add/Edit Form:**
- ชื่อสินค้า/ผลิตภัณฑ์
- จำนวน + หน่วย
- ราคา (THB)
- วิธีการขนส่ง + ระยะทาง
- ปริมาณ GHG ในช่วง: การผลิต / การใช้งาน / การกำจัดซาก (tCO₂e each)

---

### L. การลงทุน (Investments) — 6.9

**Route:** `GET /faculty/investments`

**Add/Edit Form:**
- ชื่อรายการการลงทุน
- หน่วยลงทุน (text)
- จำนวนเงิน (THB)
- ปริมาณ GHG ต่อหน่วยลงทุน (tCO₂e)

---

### M. จัดการผู้ใช้งาน (User Management)

**Route:** `GET /admin/users` (mu_super_admin) | `GET /faculty/users` (faculty_staff — limited to own faculty)

- List users table with: ชื่อ, อีเมล, บทบาท, คณะ, สถานะ (Active/Inactive)
- Add/Edit user form: name, email, password (optional on edit), role dropdown (filtered by permission), faculty assignment, is_active toggle
- mu_super_admin can assign any role and any faculty
- faculty_staff can only add Faculty Staff within their own faculty

---

### N. ตั้งค่าระบบ (System Settings) — mu_super_admin only

**Route:** `GET /admin/settings`

Tabs:
1. **Master Data — Smart Building Options:** CRUD for `smart_building_options_master` per fiscal year
2. **Master Data — Waste Categories:** CRUD for `waste_categories` per fiscal year
3. **Master Data — Procurement Categories:** CRUD for `procurement_categories` per fiscal year
4. **Fiscal Years:** Enable/disable fiscal years
5. **Faculty/Department Structure:** View hierarchy (edit in future phase)

---

## 🎨 UI/UX DESIGN GUIDELINES

**Color Palette:**
- Primary: Green (`#16a34a` — Tailwind `green-600`) — represents environmental theme
- Secondary: `gray-800` for sidebar background
- Accent: `emerald-500` for active states
- Warning: `amber-500`, Error: `red-500`, Success: `green-500`

**Component Standards:**
- All form inputs: rounded-lg, border, focus:ring-2 focus:ring-green-500
- Buttons: Primary = `bg-green-600 hover:bg-green-700 text-white`, Secondary = `bg-white border border-gray-300`
- Tables: striped rows (odd `bg-white`, even `bg-gray-50`), sticky header for long tables
- Cards: `bg-white rounded-xl shadow-sm border border-gray-100 p-6`
- Required fields: red asterisk (*) after label
- Inline validation errors: red text below input, shown on blur + submit
- Success/error flash messages: toast notification (top-right, auto-dismiss 4s)

**Responsive:** All pages must work on Desktop (1280px+) and Tablet (768px+). Mobile is optional for Phase 1.

**Language:** All labels, placeholders, validation messages in **Thai**. Use `lang/th.json` for localization.

---

## ✅ VALIDATION RULES

Implement Laravel Form Request validation for every form:

- All area/quantity/amount fields: `numeric|min:0`
- GPS coordinates: `nullable|numeric` (lat: -90 to 90, lng: -180 to 180)
- URLs: `nullable|url`
- File uploads: `nullable|file|mimes:xlsx,xls|max:10240` (Excel), `nullable|file|mimes:pdf,jpg,png|max:20480` (attachments)
- Email: `required|email|unique:users,email`
- Role: `required|in:mu_super_admin,mu_executive,faculty_executive,faculty_staff`
- Fiscal year: `required|exists:fiscal_years,year`

---

## 🔒 SECURITY REQUIREMENTS

- All routes behind `auth` middleware
- Role checks via Gate/Policy — never trust URL alone
- CSRF protection on all forms (Laravel default)
- Mass assignment protection — use `$fillable` on all models
- File uploads: validate MIME type server-side, store outside `public/` directory
- Passwords: bcrypt (Laravel default), minimum 8 characters
- Sensitive data: do not log passwords or personal data
- Comply with **PDPA (พ.ร.บ. คุ้มครองข้อมูลส่วนบุคคล พ.ศ. 2562)**

---

## 📤 EXPORT / IMPORT STUBS (UI only in Phase 1)

For every data section, show:
- **"นำออกข้อมูล (Export)"** button → opens modal with options: "Excel (ข้อมูลดิบ)" and "PDF (รายงานสรุป)" — show "Coming in Phase 2" tooltip
- **"นำเข้าข้อมูล (Import Excel)"** button → file upload input, accept `.xlsx` only, store file in `storage/app/imports/`, save record in `import_logs` table with status `pending`

---

## 🚀 DELIVERABLES FOR PHASE 1

1. ✅ Laravel 12 project scaffolded with Breeze auth
2. ✅ All database migrations (as defined above)
3. ✅ Seeders: roles, fiscal years, sample faculties (5 faculties), smart building options
4. ✅ RBAC middleware and gates
5. ✅ All Blade views for sections A–N above
6. ✅ Form Request validation classes
7. ✅ Models with relationships and `$fillable`
8. ✅ Controllers (CRUD) for each section
9. ✅ Route file organized by role group
10. ✅ Thai localization file `lang/th.json`
11. ✅ Responsive Tailwind layout (sidebar + topbar)
12. ✅ README.md with setup instructions

---

## ⚙️ SETUP INSTRUCTIONS TO INCLUDE IN README

```bash
composer create-project laravel/laravel mu-green "^12.0"
cd mu-green
php artisan breeze:install blade --dark
cp .env.example .env
php artisan key:generate
# Configure .env: DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

Default seeded accounts:
- MU Super Admin: `admin@mahidol.ac.th` / `password`
- Faculty Staff: `staff@mahidol.ac.th` / `password`

---

## 📝 IMPORTANT NOTES FOR THE AGENT

1. **Do not build GHG calculation logic** in Phase 1 — store raw input only; show placeholder "คำนวณ GHG" text where results will appear.
2. **Do not build Dashboard charts** in Phase 1 — create stub page with "Dashboard จะแสดงในระยะถัดไป" message.
3. **Public homepage** — create a minimal stub page (`/`) showing the MU Green logo and "ระบบกำลังพัฒนา" with a login button.
4. **Fiscal year context** must be preserved in session throughout the user session and displayed in topbar.
5. For **multi-step forms** (e.g., buildings with smart options), prefer a **single-page form with sections** over multi-step wizard for simplicity in Phase 1.
6. All **list pages** must support: search (by name), sort (by created_at), and pagination (15 rows default).
7. **Soft deletes** (`SoftDeletes` trait) on all main data tables to allow recovery.
8. Follow **Laravel best practices**: thin controllers, fat models, use Form Requests, Policies, and Resource Routes.

---

*Prompt prepared from: Functional_Requirement_MU Green 2025 02 26.xlsx & ขอบเขตการดำเนินงาน MU Green_Final 23-03-69.pdf*
*Date: 2 April 2026*
