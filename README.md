# CEK BEASISWA

Platform pencarian beasiswa, pencocokan kelayakan pintar (*Smart Scholarship Matching Engine*), dan pelacakan lamaran berbasis **Laravel 13 + MySQL + Tailwind CSS** dengan antarmuka **Neumorphism (Soft UI)** yang mengikuti desain di `desain/`.

---

## Fitur Utama

### 1. Website Publik (`Pengunjung`)
- **Beranda**: Hero interaktif dengan Three.js 3D visual, word-by-word heading reveal (GSAP), Trust Bar mitra terverifikasi, filter katalog cepat, kategori beasiswa, dan panduan 4 langkah.
- **Katalog & Pencarian**: Filter berdasarkan kata kunci, jenjang pendidikan, jenis pendanaan (*Full Funded* / *Partial*), kategori, jurusan, provinsi, dan pengurutan (*deadline*, terbaru, terpopuler, minimal IPK) dengan paginasi.
- **Detail Beasiswa**: Tab Kriteria Syarat, Checklist Berkas, Cakupan Manfaat, Timeline Seleksi, status verifikasi mitra, tombol Bookmark, dan beasiswa terkait.
- **Halaman Informasi & SEO**: Panduan Edukasi (`/panduan`), Tentang Kami (`/tentang`), Kontak (`/kontak`), FAQ (`/faq`), Kebijakan Privasi (`/privasi`), Syarat & Ketentuan (`/syarat-ketentuan`), Newsletter, `/sitemap.xml`, dan `public/robots.txt`.

### 2. Dashboard Pelajar (`/pelajar/*`)
- **Ringkasan**: Statistik real-time (beasiswa memenuhi syarat, skor tinggi ≥80%, tersimpan, lamaran berjalan, kelengkapan profil, dan deadline terdekat).
- **Profil Akademik**: Data diri, jenjang, jurusan, slider & input IPK, provinsi domisili, status ekonomi/afirmasi, prestasi, dan minat studi.
- **Smart Scholarship Matching Engine**: Menghitung kelayakan wajib (`is_eligible`) serta skor berbobot (`match_percentage`) yang dapat dikonfigurasi oleh Administrator, menyimpan hasil di `eligibility_checks`, serta menampilkan kriteria terpenuhi, gagal, data kurang, dan saran perbaikan.
- **Bookmark & Application Tracker**: Status lamaran (`saved`, `preparing_documents`, `ready_to_apply`, `applied`, `under_review`, `interview`, `accepted`, `rejected`, `withdrawn`), catatan progres, checklist berkas persyaratan, dan pengingat email.
- **Brankas Dokumen Privat**: Unggah (PDF/JPG/PNG, maks 5 MB), unduh terproteksi policy, dan hapus dari penyimpanan privat (`storage/app/private/student-documents/`).
- **Notifikasi & Pengingat**: Riwayat notifikasi database, pengingat deadline otomatis harian tanpa duplikasi (`scholarships:send-reminders`), serta pengaturan preferensi.

### 3. Portal Penyedia Beasiswa / Mitra (`/mitra/*`)
- **Ringkasan KPI**: Total program aktif, total pelajar cocok, dan konversi lamaran berbasis data MySQL.
- **Profil & Verifikasi Institusi**: Pengelolaan profil lembaga dan unggah dokumen legalitas ke penyimpanan privat.
- **Manajemen Beasiswa**: Buat, ubah, simpan draf, ajukan ke antrean verifikasi Admin, dan hapus program (mitra tidak dapat menyetujui programnya sendiri).
- **Analitik Peminat**: Distribusi pelajar cocok berdasarkan jenjang pendidikan dan rentang IPK, serta performa per program.

### 4. Panel Kontrol Administrator (`/admin/*`)
- **Overview Sistem**: Statistik pengguna, mitra terverifikasi, antrean moderasi, grafik pendaftaran 7 hari terakhir, dan log aktivitas terbaru.
- **Moderasi Beasiswa & Verifikasi Mitra**: Setujui & publikasikan atau tolak dengan alasan wajib, mencatat `VerificationHistory`, `ScholarshipStatusHistory`, `ActivityLog`, dan mengirim notifikasi.
- **Manajemen Pengguna**: Pencarian, filter peran/status, tambah pengguna, ubah peran, suspend/aktifkan akun, dan hapus akun.
- **Kategori, Jenjang & Pengaturan Matching**: CRUD kategori/jenjang dan pengaturan bobot Smart Matching Engine.

---

## Instalasi & Konfigurasi Lokal

### Prasyarat
- PHP >= 8.3 (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
- Composer >= 2.7
- Node.js >= 20 & npm
- MySQL / MariaDB

### Langkah Instalasi

1. **Instal dependensi PHP & Node.js**:
   ```bash
   composer install
   npm install
   ```

2. **Konfigurasi Environment (`.env`)**:
   Pastikan database MySQL sudah dibuat (`cekbeasiswa` dan `cekbeasiswa_testing` untuk pengujian) dan `.env` dikonfigurasi:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cekbeasiswa
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Generate key, migrasi, dan seeder**:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```

4. **Build aset frontend**:
   ```bash
   npm run build
   ```

5. **Jalankan aplikasi**:
   ```bash
   php artisan serve
   ```
   Akses di `http://localhost:8000`.

6. **Scheduler Pengingat Deadline** (opsional untuk cron produksi):
   ```bash
   php artisan scholarships:send-reminders
   ```
   Atau jalankan `php artisan schedule:work` di lingkungan lokal.

---

## Akun Demo & Administrator

Setelah menjalankan `php artisan db:seed`, akun berikut tersedia (kata sandi semua akun: `password`):

| Peran | Email | Kata Sandi |
| :--- | :--- | :--- |
| **Administrator** | `admin@cekbeasiswa.id` | `password` |
| **Pelajar / Mahasiswa** | `pelajar@cekbeasiswa.id` | `password` |
| **Penyedia Beasiswa (Mitra)** | `mitra@cekbeasiswa.id` | `password` |

---

## Laporan Pengujian (QA)

Pengujian otomatis dijalankan menggunakan **PHPUnit** terhadap database MySQL `cekbeasiswa_testing`:
- `PublicAndAuthTest`: Halaman publik, katalog & filter, visibilitas beasiswa terpublikasi vs draf, registrasi, login, dan blokir akun *suspended*.
- `RoleAuthorizationTest`: Otorisasi RBAC antar peran (`student`, `provider`, `admin`), larangan *self-approval* mitra, serta proteksi dokumen dan bookmark antar pengguna.
- `StudentWorkflowTest`: CRUD profil akademik, perhitungan *Smart Matching Engine*, persistensi bookmark & status tracker, unggah/unduh/hapus dokumen privat, dan komando pengingat deadline bebas duplikasi.
- `ProviderAndAdminWorkflowTest`: Pengajuan program oleh mitra, moderasi *approve/reject* oleh admin, verifikasi mitra, dan manajemen status pengguna.

Jalankan seluruh pengujian dengan:
```bash
php artisan test
```
