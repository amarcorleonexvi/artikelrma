# Website Artikel Simpel (`artikelrma`)

Dokumentasi proyek **ArtikelRMA**, aplikasi web artikel berbasis **Laravel**, **Blade**, **Tailwind CSS**, **Alpine.js**, dan **PostgreSQL (Supabase)**.

---

## 1. Aktor & Hak Akses

| Aktor | Hak Akses & Fitur |
| :--- | :--- |
| **Guest** | Membaca daftar dan detail artikel, mencari artikel beserta melihat **Trending Artikel** di *search bar*, melihat kontak footer & navigasi dinamis, serta mengganti bahasa (`ID` / `EN`). |
| **User** | Register & Login, mengelola profil (nama, email, foto profil, kata sandi), menulis komentar pada artikel, serta mengirim pesan **Customer Service** ke Admin. |
| **Admin** | Seluruh akses User ditambah dashboard **CRUD Artikel** (termasuk upload gambar sampul), **Moderasi/Hapus Komentar**, **CRUD Navigasi**, **CRUD Kontak Footer**, dan membalas chat **Customer Service** di Inbox CS. |

---

## 2. Tech Stack

- **Backend & Templating:** Laravel 13 (PHP 8.3+) + Blade
- **Frontend Styling & Interactivity:** Tailwind CSS + Alpine.js
- **Database:** PostgreSQL (Supabase)
- **Local Environment:** Laragon (Windows)
- **Testing:** PHPUnit 12

---

## 3. Fitur yang Telah Diimplementasikan

1. **Artikel & Komentar**
   - Halaman publik beranda (`/`) dan detail artikel (`/articles/{slug}`) dengan dukungan gambar sampul (`storage/app/public/articles`).
   - Kolom pencarian pada *header* dan halaman beranda dilengkapi dropdown **Trending Artikel** (5 artikel dengan komentar terbanyak).
   - Komentar artikel oleh user yang login dan fitur hapus komentar oleh Admin (dengan konfirmasi Alpine.js).
2. **Autentikasi, Profil, & Proteksi Tombol Back Browser**
   - Login, Register (otomatis `role = 'user'`), Logout, dan pembatasan rute admin melalui middleware `EnsureUserIsAdmin`.
   - Halaman pengaturan profil (`/profile`) untuk memperbarui nama, email, foto profil (`storage/app/public/avatars`), dan kata sandi.
   - Middleware `PreventBackHistory` (`Cache-Control: no-store, no-cache`) serta skrip `pageshow` untuk me-reset form auth dan mencegah halaman *cache* akun lama muncul saat menekan tombol Back browser.
3. **Navigasi Dinamis & Kontak Footer (CRUD Admin)**
   - Admin dapat menambah, mengubah, mengaktifkan/menonaktifkan, dan mengatur urutan menu navbar melalui `/admin/navigations`.
   - Admin dapat mengelola kontak footer (Email, Instagram, WhatsApp, Website, dll.) melalui `/admin/contacts`.
4. **Customer Service (Live Chat User ↔ Admin)**
   - Tombol mengambang **Customer Service** mengarahkan user ke `/support` untuk mengirim pesan ke Admin dengan pembaruan otomatis (*polling* 5 detik).
   - Admin memantau dan membalas pesan melalui `/admin/support` lengkap dengan indikator jumlah pesan belum dibaca.
5. **Ubah Bahasa (`ID` / `EN`)**
   - Pemilih bahasa **ID | EN** di navbar menggunakan `LocaleController`, middleware `SetLocale`, serta kamus `lang/id.json` dan `lang/en.json`.

---

## 4. Struktur Database

- **`users`**: `id`, `name`, `email` (unique), `password`, `role` (`'admin'` / `'user'`, default `'user'`), `avatar` (nullable), `timestamps`
- **`articles`**: `id`, `user_id` (FK -> `users.id` cascade), `title`, `slug` (unique), `content`, `image` (nullable), `timestamps`
- **`comments`**: `id`, `article_id` (FK -> `articles.id` cascade), `user_id` (FK -> `users.id` cascade), `body`, `timestamps`
- **`contacts`**: `id`, `label`, `type`, `value`, `url` (nullable), `is_active`, `sort_order`, `timestamps`
- **`navigation_items`**: `id`, `label`, `url`, `open_in_new_tab`, `is_active`, `sort_order`, `timestamps`
- **`support_messages`**: `id`, `user_id` (FK -> `users.id` cascade), `sender_id` (FK -> `users.id` cascade), `message`, `is_read_by_admin`, `timestamps`

---

## 5. Panduan Setup & Menjalankan Proyek

### A. Persiapan PHP di Laragon
Pastikan ekstensi berikut aktif di `php.ini`:
```ini
extension=pdo_pgsql
extension=pgsql
extension=zip
```

### B. Instalasi & Konfigurasi
1. Install dependensi PHP:
   ```bash
   composer install
   ```
2. Salin `.env.example` menjadi `.env` (jika belum ada), lalu atur koneksi PostgreSQL Supabase:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=aws-x-xxxx.pooler.supabase.com
   DB_PORT=5432
   DB_DATABASE=postgres
   DB_USERNAME=postgres.xxxxxxxxxxxx
   DB_PASSWORD=password_database_kamu
   DB_SSLMODE=require
   ```
3. Generate *app key*, buat *symlink* storage, jalankan migrasi dan *seeder*:
   ```bash
   php artisan key:generate
   php artisan storage:link
   php artisan migrate
   php artisan db:seed
   ```
4. Jalankan server lokal:
   ```bash
   php artisan serve
   ```

---

## 6. Akun Bawaan Seeder

Setelah menjalankan `php artisan db:seed`, tersedia akun berikut untuk pengujian:

- **Admin:** `admin@artikelrma.test` / `password`
- **User:** `user@artikelrma.test` / `password`

---

## 7. Pengujian (PHPUnit)

Pengujian fitur menggunakan database SQLite `:memory:` sesuai konfigurasi `phpunit.xml`. Jika ekstensi `pdo_sqlite` belum diaktifkan di `php.ini` Laragon, jalankan dengan flag `-d`:

```bash
php -d extension=pdo_sqlite -d extension=sqlite3 vendor/bin/phpunit
```
