# Sistem Arsip BPRS HIK Parahyangan — Paket Lengkap

**Versi 1.0 · Semua Fase (1–5) · 7 Modul Arsip**

## Stack Teknologi
- PHP 8.2+ · Laravel 11 · Livewire 3 · Tailwind CSS (CDN) · Alpine.js · MySQL 8.0
- Spatie Laravel-Permission · Maatwebsite Excel · Barryvdh DomPDF

---

## Instalasi (Cara Cepat)

### 1. Buat project Laravel baru
```bash
composer create-project laravel/laravel arsip-bprs-hik
cd arsip-bprs-hik
```

### 2. Install dependencies
```bash
composer require livewire/livewire spatie/laravel-permission
composer require maatwebsite/excel barryvdh/laravel-dompdf
```

### 3. Copy semua file dari paket ini
```bash
# Ekstrak ZIP ini, lalu copy semua folder ke root project
cp -r app/ /path/to/arsip-bprs-hik/
cp -r database/ /path/to/arsip-bprs-hik/
cp -r resources/ /path/to/arsip-bprs-hik/
cp -r routes/ /path/to/arsip-bprs-hik/
cp tailwind.config.js vite.config.js .env.example /path/to/arsip-bprs-hik/
```

### 4. Konfigurasi
```bash
cp .env.example .env
php artisan key:generate
```
Edit `.env` — sesuaikan `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.

### 5. Publish vendor configs
```bash
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
php artisan vendor:publish --provider="Maatwebsite\Excel\ExcelServiceProvider"
```

### 6. Setup database
```bash
mysql -u root -p -e "CREATE DATABASE arsip_hikp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### 7. Register Artisan command (bootstrap/app.php)
Tambahkan ke dalam `bootstrap/app.php`:
```php
->withCommands([
    \App\Console\Commands\UpdateStatusPeminjaman::class,
])
```

### 8. Setup Crontab (Laravel Scheduler)
```bash
# Tambahkan ke crontab server
crontab -e
# Tambahkan baris:
* * * * * cd /path/to/arsip-bprs-hik && php artisan schedule:run >> /dev/null 2>&1
```

### 9. Build & Run
```bash
npm install && npm run build
php artisan serve
```

---

## Akun Default

| Role | Email | Password |
|------|-------|----------|
| Direksi | direksi@hikp.co.id | password |
| **Kabag Sispro** | **kabag.sispro@hikp.co.id** | **password** |
| Petugas Arsip | petugas.arsip@hikp.co.id | password |
| IT Admin | it.admin@hikp.co.id | password |
| Pegawai | pegawai@hikp.co.id | password |

> ⚠️ **Ganti semua password setelah login pertama!**

---

## Struktur File

```
app/
├── Console/Commands/UpdateStatusPeminjaman.php
├── Exports/{ArsipExport,PeminjamanExport}.php
├── Http/Controllers/DashboardController.php
├── Livewire/
│   ├── AuditLogIndex.php
│   ├── Arsip/{ArsipIndex,ArsipCreate,ArsipEdit,FukaManager}.php        — M1
│   ├── Penerimaan/{PenerimaanIndex,PenerimaanCreate}.php               — M2
│   ├── Penyimpanan/{LokasiManager,PenyimpananIndex}.php                — M3
│   ├── Retensi/{RetensiDashboard,PenilaianIndex,PenilaianDetail}.php   — M4
│   ├── Peminjaman/{PeminjamanIndex,PeminjamanCreate,PeminjamanDetail}.php — M5
│   ├── Digitalisasi/{DigitalisasiIndex,DigitalisasiCreate,QcManager}.php — M6
│   ├── Pemusnahan/{UsulanIndex,UsulanCreate,UsulanDetail}.php          — M7
│   ├── Laporan/LaporanIndex.php
│   ├── Parameters/{KodeFungsi,KodeSubFungsi,KodeCabang,UnitKerja,Jra,TingkatKerahasiaan}Manager.php
│   └── Users/{UserIndex,RoleIndex}.php
├── Models/
│   ├── User, Arsip, ArsipDigital, ArsipLokasi
│   ├── KodeFungsi, KodeSubFungsi, KodeCabang, UnitKerja, JraMaster
│   ├── TingkatKerahasiaan, LokasiPenyimpanan
│   ├── LogPenerimaan, LogPeminjaman, PerpanjanganPeminjaman
│   ├── QcDigitalisasi, PenilaianRetensi, PenilaianRetensiDetail
│   ├── UsulanPemusnahan, UsulanPemusnahanDetail, BeritaAcaraPemusnahan
│   ├── Fuka, Notifikasi, AuditLog
└── Services/{ArsipService,DigitalisasiService,PemusnahanService}.php

database/
├── migrations/
│   ├── 000001_create_master_tables.php
│   ├── 000002_create_arsip_tables.php
│   └── 000003_add_columns_to_users_table.php
└── seeders/DatabaseSeeder.php

resources/views/
├── layouts/app.blade.php          ← Sidebar lengkap M1-M7 + Laporan
├── dashboard.blade.php
├── auth/login.blade.php
├── components/{flash,delete-confirm}.blade.php
├── livewire/{arsip,penerimaan,penyimpanan,retensi,peminjaman,digitalisasi,pemusnahan,laporan,parameters,users}/
└── pdf/{berita-acara-pemusnahan,laporan-arsip}.blade.php

routes/
├── web.php       ← SEMUA route dalam 1 file terpadu
└── console.php   ← Scheduler harian
```

---

## Modul Tersedia

| Modul | Fitur Utama |
|-------|-------------|
| Setup | Parameter DKA (13 KF, ~70 KS, 15 KC), User & Role, Audit Log |
| **M1** | Register arsip, auto-kode KF.KS.KC-YYYY-NNN, dual-mode (pembiayaan/non), FUKA |
| **M2** | Form TTA-01 digital, link ke arsip terdaftar, status distribusi |
| **M3** | Lokasi fisik (5 tipe), assign arsip, pindah lokasi, kapasitas bar |
| **M4** | Dashboard retensi, penilaian bulk, workflow Petugas→Kabag→Direksi |
| **M5** | Form PA-01, auto jatuh tempo per SOP, perpanjangan, reminder otomatis |
| **M6** | Upload PDF, hash SHA-256, QC 9 kriteria (3 auto-check), autentikasi |
| **M7** | Usulan pemusnahan, workflow approval, Berita Acara PDF otomatis |
| **Laporan** | Statistik real-time, export Excel (arsip + peminjaman), export PDF |
