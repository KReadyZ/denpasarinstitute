# Panduan Pemisahan Modul E-Journal di Web Denpasar Institute (DI)

Dokumen ini memetakan seluruh file khusus **E-Journal** dan seluruh file **gabungan (DI + E-Journal)** agar pengembangan fitur E-Journal di web utama (`Denpasar-institute`) tetap rapi, modular, dan menggunakan **1 database tunggal** (`db_denpasarinstitute`) tanpa bentrok tabel.

---

## 1. File Khusus Modul E-Journal (Terpisah Total dari DI)

Seluruh file di bawah ini **100% milik modul E-Journal** dan bisa dikembangkan secara independen:

| Lapisan | Lokasi File / Folder | Keterangan |
|---|---|---|
| **Routes** | `routes/ejournal.php` | Seluruh route Public Portal (`/ejournal/*`) & Backoffice (`/backoffice/ejournal/*`) |
| **Controllers** | `app/Http/Controllers/Ejournal/PortalController.php` | Controller halaman publik (Home, Prosiding, Book, Book Detail, Reputable Journal, Form Pengelola, Form Reputable, Form Buku) |
| **Controllers** | `app/Http/Controllers/Ejournal/Backoffice/*` | 7 controller terpisah per resource (`JournalController`, `CategoryController`, `ProceedingController`, `BookController`, `TeamMemberController`, `ManagerApplicationController`, `SettingController`) + `Concerns/HandlesEjournalUploads` |
| **Services** | `app/Services/Ejournal/BookCatalogService.php` | Service terpusat katalog buku (validasi, harga, slug, specs, sinopsis, upload `Storage::disk('public')`, hapus file yatim, impor JSON) |
| **Console Commands** | `app/Console/Commands/Ejournal/SyncEjournalBooks.php` | Command sinkronisasi katalog buku E-Journal ke tabel `ejournal_books` via `Http` client tanpa menimpa data internal |
| **Models** | `app/Models/Ejournal/*` | 9 Model memakai koneksi default (single DB) dengan tabel berawalan `ejournal_*` (`ejournal_books`, `ejournal_categories`, `ejournal_journals`, `ejournal_manager_applications`, `ejournal_partners`, `ejournal_portal_links`, `ejournal_proceedings`, `ejournal_site_settings`, `ejournal_team_members`) + `Concerns/HasIndexingLinks` |
| **Migrations** | `database/migrations/ejournal/*` | 17 file migrasi khusus modul E-Journal di folder terpisah (didaftarkan di `AppServiceProvider` agar otomatis jalan saat `php artisan migrate` ke DB utama) |
| **Seeder & Data** | `database/seeders/EjournalSeeder.php`, `database/data/ejournal_books.json` | Seeder lengkap (Settings, Categories, Journals, Team, Portal Links, Proceedings, Partners, Sample Application, Roles, serta impor awal katalog buku bila tabel kosong) |
| **Public Views** | `resources/views/ejournal/*` | Layout (`layouts/app`), halaman utama (`home`), sub-halaman (`proceedings`, `reputable-journals`, `books`, `book-detail`), & modal (`partials/*`) |
| **Public Assets** | `public/ejournal-assets/{app.css,app.js,theme.css,books.css}` | Stylesheet & script statis portal E-Journal (termasuk style katalog buku yang bisa di-cache browser) |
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
2. **`app/Http/Controllers/Backoffice/AuthController.php`**
   - Redirect setelah login untuk role `jurnal` → `backoffice.ejournal.journals.index`
3. **`app/Http/Controllers/Backoffice/DashboardController.php`**
   - Import model E-Journal, pemuatan statistik `$showEjournalStats`, dan helper `loadEjournalStats()` / `loadRecentEjournalApplications()`
4. **`resources/views/backoffice/layouts/app.blade.php`**
   - `@include('backoffice.ejournal.partials.sidebar-menu')` untuk role `superadmin` dan `jurnal`
5. **`resources/views/backoffice/dashboard.blade.php`**
   - `@include('backoffice.ejournal.partials.dashboard-stats')`
6. **`resources/views/layouts/app.blade.php`**
   - Link fallback menu `E-Journal` (`/ejournal`) pada navbar & footer publik DI
7. **`database/migrations/2026_12_23_000001_update_whatsapp_contacts.php`**
   - Sinkronisasi email kontak pada `ejournal_site_settings`
8. **`app/Providers/AppServiceProvider.php`**
   - Memuat folder migrasi `database/migrations/ejournal` via `$this->loadMigrationsFrom(...)`

---

## 3. Perintah Artisan (Single DB)

```bash
# Jalankan seluruh migrasi DI + E-Journal ke 1 database utama
php artisan migrate

# Seed data awal E-Journal (opsional jika tabel masih kosong)
php artisan db:seed --class=EjournalSeeder

# Jalankan seluruh test modul E-Journal (Public Portal + Backoffice + Migrations)
php artisan test tests/Feature/Ejournal
```
