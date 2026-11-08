# Panduan Deployment cPanel — Terrawood.co.id

Proyek **Terrawood.co.id** dibangun menggunakan **Laravel 10 + MySQL** dengan struktur aset yang sudah ramah untuk **Shared Hosting / cPanel** (seluruh file upload gambar dan aset Webflow disimpan langsung di dalam `public/uploads/` dan `public/assets/`, tanpa bergantung pada `php artisan storage:link` symlink yang sering diblokir di cPanel).

---

## 1. Persiapan Database di cPanel
1. Login ke **cPanel** > buka menu **MySQL® Databases**.
2. Buat database baru (misalnya `u123456_terrawood`).
3. Buat user database baru dan tambahkan user tersebut ke database dengan hak akses **ALL PRIVILEGES**.
4. Buka **phpMyAdmin** di cPanel, pilih database yang baru dibuat, lalu klik tab **Import**.
5. Pilih file [`database_terrawood.sql`](file:///c:/xampp/htdocs/terrawood.co.id/database_terrawood.sql) yang ada di root project ini, lalu klik **Go / Import**.

---

## 2. Upload File ke cPanel File Manager

Terdapat **2 opsi** struktur folder di cPanel (keduanya didukung penuh):

### Opsi A: Langsung di `public_html` (Paling Praktis)
1. Compress seluruh isi folder `terrawood.co.id` menjadi file `.zip` (pastikan file `.htaccess` di root ikut ter-compress).
2. Upload & Extract di dalam `public_html/`.
3. File `.htaccess` di root akan otomatis mengarahkan request ke folder `public/`.

### Opsi B: Dipisah antara `terrawood_core` dan `public_html`
1. Buat folder `terrawood_core` sejajar dengan `public_html` (`/home/username/terrawood_core`).
2. Upload seluruh file project (kecuali isi `public/`) ke `terrawood_core/`.
3. Upload seluruh isi folder `public/` (`index.php`, `.htaccess`, `assets/`, `uploads/`) ke dalam `public_html/`.
4. Edit `public_html/index.php` dan sesuaikan path `autoload.php` & `app.php` menjadi `../terrawood_core/vendor/autoload.php` dan `../terrawood_core/bootstrap/app.php`.

---

## 3. Konfigurasi File `.env` di Server
Edit file `.env` di cPanel dan sesuaikan bagian berikut:

```env
APP_NAME="Terrawood"
APP_ENV=production
APP_KEY=base64:generate_or_keep_existing_key
APP_DEBUG=false
APP_URL=https://terrawood.co.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_cpanel
DB_USERNAME=user_database_cpanel
DB_PASSWORD="password_database_cpanel"

MAIL_MAILER=smtp
MAIL_HOST=mail.terrawood.co.id
MAIL_PORT=465
MAIL_USERNAME=noreply@terrawood.co.id
MAIL_PASSWORD="password_email"
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="noreply@terrawood.co.id"
MAIL_FROM_NAME="${APP_NAME}"
```

---

## 4. Permission Folder & PHP Extensions
1. Pastikan versi PHP di cPanel (**Select PHP Version** / **MultiPHP Manager**) adalah **PHP 8.1** atau **PHP 8.2**.
2. Pastikan ekstensi **`gd`** (untuk fitur Auto-Compression gambar ke `.webp`), `pdo_mysql`, `mbstring`, `openssl`, dan `fileinfo` aktif.
3. Pastikan permission folder berikut adalah `755` atau `775`:
   - `storage/` (beserta seluruh subfoldernya)
   - `bootstrap/cache/`
   - `public/uploads/`
4. Hapus file cache lokal jika ada di dalam `bootstrap/cache/*.php` (kecuali `.gitignore`).

---

## 5. Akses Halaman Admin CMS
- **URL Login Admin:** `https://terrawood.co.id/admin/login`
- **Email Default:** `admin@terrawood.co.id`
- **Password Default:** `admin123`
*(Segera ubah password melalui menu **Global Settings** setelah login di server produksi).*
