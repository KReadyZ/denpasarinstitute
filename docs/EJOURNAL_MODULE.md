# Panduan Pemisahan Modul E-Journal di Web Denpasar Institute (DI)

Dokumen ini memetakan seluruh file khusus **E-Journal** dan seluruh file **gabungan (DI + E-Journal)** agar pengembangan fitur E-Journal mudah, aman, dan tidak mengganggu fitur utama Denpasar Institute.

---

## 1. File Khusus Modul E-Journal (Terpisah Total dari DI)

Seluruh file di bawah ini **100% milik modul E-Journal** dan bisa dikembangkan secara independen:

| Lapisan | Lokasi File / Folder | Keterangan |
|---|---|---|
| **Routes** | `routes/ejournal.php` | Seluruh route Public Portal (`/ejournal/*`) & Backoffice (`/backoffice/ejournal/*`) |
| **Controllers** | `app/Http/Controllers/Ejournal/PortalController.php` | Controller halaman publik (Home, Prosiding, Book, Book Detail, Reputable Journal, Form Pengelola, Form Reputable, Form Buku) |
| **Controllers** | `app/Http/Controllers/Ejournal/BackofficeController.php` | CRUD Backoffice E-Journal (Journals, Categories, Proceedings, Books, Team, Applications, Settings, Links, Partners) |
| **Console Commands** | `app/Console/Commands/Ejournal/SyncEjournalBooks.php` | Command sinkronisasi katalog buku E-Journal |
| **Models** | `app/Models/Ejournal/*` | 8 Model (`EjournalCategory`, `EjournalJournal`, `EjournalManagerApplication`, `EjournalPartner`, `EjournalPortalLink`, `EjournalProceeding`, `EjournalSiteSetting`, `EjournalTeamMember`) + `Concerns/HasIndexingLinks` (semua memakai koneksi DB `ejournal`) |
| **Migrations** | `database/migrations/ejournal/*` | 16 file migrasi khusus koneksi database `ejournal` (tidak tercampur dengan migrasi DI) |
| **Seeder & Data** | `database/seeders/EjournalSeeder.php`, `database/data/ejournal_books.json` | Seeder lengkap (Settings, Categories, Journals, Team, Portal Links, Proceedings, Partners, Sample Application, Roles) & katalog buku |
| **Public Views** | `resources/views/ejournal/portal.blade.php` | View utama Portal Publik E-Journal |
| **Public Components** | `resources/views/components/ejournal/*` | `journal-card`, `proceeding-card`, `partnership-section`, `portal-brand` |
| **Backoffice Views** | `resources/views/backoffice/ejournal/*` | CRUD views (`journals`, `categories`, `proceedings`, `books`, `team`, `applications`, `settings`) |
| **Backoffice Partials** | `resources/views/backoffice/ejournal/partials/*` | `sidebar-menu.blade.php` & `dashboard-stats.blade.php` (di-include dari layout/dashboard DI) |
| **Tests** | `tests/Feature/Ejournal/*` | `EjournalBackofficeTest.php` & `EjournalPortalTest.php` |
| **Static Assets** | `public/images/{academic-banner.jpg,denpasar-institute-logo.png,journal-dummy.jpg}` & `storage/app/public/{branding/hero-slides,journals}` | Aset gambar & cover E-Journal |

---

## 2. File Gabungan (DI + E-Journal) dengan Pemisah Standar

Setiap file yang **wajib digabung** antara DI dan E-Journal diberi penanda blok standar:

```
[MODULE: EJOURNAL] — BEGIN
...
[MODULE: EJOURNAL] — END
```

Cari kata kunci `[MODULE: EJOURNAL]` di seluruh workspace untuk menemukan semua titik integrasi secara instan:

1. **`routes/web.php`**
   - Redirect role `jurnal` di `/backoffice`
   - `require __DIR__ . '/ejournal.php';` di bagian bawah
2. **`config/database.php`**
   - Koneksi database terpisah `'ejournal'` (`EJOURNAL_DB_*`)
3. **`.env.example`** (dan `.env`)
   - Variabel environment `EJOURNAL_DB_HOST`, `EJOURNAL_DB_PORT`, `EJOURNAL_DB_DATABASE`, `EJOURNAL_DB_USERNAME`, `EJOURNAL_DB_PASSWORD`
4. **`app/Http/Controllers/Backoffice/AuthController.php`**
   - Redirect setelah login untuk role `jurnal` → `backoffice.ejournal.journals.index`
5. **`app/Http/Controllers/Backoffice/DashboardController.php`**
   - Import model E-Journal, pemuatan statistik `$showEjournalStats`, dan helper `loadEjournalStats()` / `loadRecentEjournalApplications()`
6. **`resources/views/backoffice/layouts/app.blade.php`**
   - `@include('backoffice.ejournal.partials.sidebar-menu')` untuk role `superadmin` dan `jurnal`
7. **`resources/views/backoffice/dashboard.blade.php`**
   - `@include('backoffice.ejournal.partials.dashboard-stats')`
8. **`resources/views/layouts/app.blade.php`**
   - Link fallback menu `E-Journal` (`/ejournal`) pada navbar & footer publik DI

---

## 3. Perintah Artisan Khusus Modul E-Journal

```bash
# Jalankan migrasi database khusus E-Journal (koneksi ejournal)
php artisan migrate --database=ejournal --path=database/migrations/ejournal

# Seed data awal E-Journal
php artisan db:seed --class=EjournalSeeder

# Jalankan seluruh test modul E-Journal (Public Portal + Backoffice + Migrations)
php artisan test tests/Feature/Ejournal
```
