# PRODUCT REQUIREMENTS DOCUMENT (PRD)

- **Project Name:** Terrawood.co.id Corporate Website
- **Reference Design:** [Luzen Webflow Template](https://luzen-temlis.webflow.io/) (Clean, Minimalist, Elegant)
- **Platform:** Web (Responsive Desktop, Tablet, Mobile)
- **Status:** Draft V1.0

---

## 1. Project Overview

Membangun website perusahaan untuk **Terrawood** dengan mengadopsi struktur visual elegan dari referensi **Luzen**. Website terdiri dari 5 halaman utama: **Home**, **Our Product**, **FAQ**, **Contact Us**, dan **About Us**.

Syarat mutlak dari sistem ini adalah fungsionalitas **Headless/Dynamic CMS**, di mana setiap teks, angka, gambar, urutan, dan visibilitas setiap blok pada antarmuka publik dapat diubah secara real-time melalui halaman Admin.

---

## 2. Struktur Halaman Home & Mapping CMS Admin

Halaman Home adalah representasi paling kompleks. Berdasarkan desain Luzen, halaman ini dibagi menjadi beberapa Section berurutan. Tim developer wajib menyediakan pengaturan per Section di halaman Admin.

| Section | Struktur Front-End (Desain Luzen) | Kebutuhan Back-End (Form di Halaman Admin) |
| :--- | :--- | :--- |
| **Navbar & Header** | Logo di kiri, Menu di tengah, Tombol CTA (*Get in Touch*) di kanan. | **Global Settings:**<br>- Upload Logo (Format SVG/PNG).<br>- Dynamic Menu Manager (Tambah/hapus/urutkan menu).<br>- Input Teks & URL untuk Tombol CTA. |
| **Hero Section** | Teks utama besar (*"We are experts..."*), Sub-teks, Tombol Konsultasi, dan 3 Angka Statistik (contoh: 250 Projects, 90 Clients, dll) di bawahnya. | **Modul Hero Section:**<br>- Text Input: Main Headline & Sub-headline.<br>- Text & URL Input: Tombol Konsultasi.<br>- Image/Video Uploader: Background/Hero Image.<br>- CRUD untuk 3 Angka Statistik (Angka & Label). |
| **01. About Us (Snippet)** | Blok berisi teks perkenalan filosofis (*"Let's create a space..."*) diiringi 2 atau lebih foto estetis yang diatur secara asimetris. | **Modul Home - About Snippet:**<br>- Input Section Label/Subtitle & Headline.<br>- Rich Text Editor untuk teks perkenalan.<br>- 2+ Slot Image Uploader dengan input Caption masing-masing gambar. |
| **02. Our Success / Milestones** | Grid yang menampilkan pencapaian perusahaan (misal: *"250+ clients trust us"*) dengan tipografi angka berukuran besar. | **Modul Home - Milestones:**<br>- CRUD Milestones (Input Angka, Simbol/Plus, dan Deskripsi Singkat).<br>- Admin bisa tambah atau kurangi jumlah blok. |
| **03. Featured Products** | *(Adaptasi dari section 'Projects' di Luzen)*. Menampilkan slider atau grid produk unggulan Terrawood. | **Modul Home - Featured Products:**<br>- Input Section Title & Subtitle.<br>- Sistem Select/Checklist: Admin cukup memilih produk mana dari **Master Data Produk** yang ingin dimunculkan di halaman utama. |
| **04. FAQs (Snippet)** | Daftar pertanyaan umum dengan gaya Accordion (buka-tutup saat diklik) yang sangat bersih. | **Modul Home - FAQ:**<br>- Input Section Title & Subtitle.<br>- Sistem Select/Checklist untuk memilih FAQ unggulan dari **Master Data FAQ**. |
| **05. Bottom CTA (Let's Begin)** | Teks tebal di bagian bawah sebelum footer (*"Transforming interiors... Get in Touch"*). | **Modul Home - Bottom CTA:**<br>- Text Input: Teks Ajakan (Call to Action) & Sub-teks.<br>- Input Teks & Link/URL untuk Tombol. |
| **Footer** | Link navigasi lengkap, informasi lokasi/sosmed, dan copyright. | **Global Settings:**<br>- Form alamat, email, nomor HP/WA, teks copyright.<br>- Slot URL media sosial perusahaan (Instagram, LinkedIn, Facebook, WhatsApp, dll). |

---

## 3. Detail Halaman Lain & Fungsionalitas Admin

### A. Halaman "Our Product"
- **Front-End:** Mengadopsi tampilan halaman *Projects* di Luzen. Menampilkan grid layout elegan berisi foto produk kayu/furnitur, judul produk, dan kategori (dengan filter kategori). Jika produk diklik, akan masuk ke **Product Detail Page** (Teks penjelasan, galeri foto lengkap, dan spesifikasi).
- **Back-End (Admin):**
  - CRUD (*Create, Read, Update, Delete*) Data Produk & Kategori Produk.
  - Form input: Nama Produk, Slug URL, Kategori, Deskripsi Singkat, Deskripsi Panjang (Rich Text), Spesifikasi (Dimensi, Material, Finishing, dll), dan Multiple Image Upload untuk Galeri.
  - Fitur **Status Publish**: `Draft` atau `Published`.
  - Fitur **SEO**: Meta Title, Meta Description, Slug.

### B. Halaman "FAQ"
- **Front-End:** Menampilkan keseluruhan accordion pertanyaan pelanggan secara vertikal rapi, dibagi berdasarkan kategori (misal: *"Tentang Produk"*, *"Pengiriman"*, *"Pemesanan & Kustomisasi"*).
- **Back-End (Admin):**
  - CRUD FAQ (Pertanyaan, Jawaban, Kategori).
  - Fitur **Drag & Drop Ordering**: Admin bisa menarik (*drag*) pertanyaan ke atas atau bawah untuk mengatur urutan kemunculannya di halaman publik secara manual.

### C. Halaman "About Us"
- **Front-End:** Layout storytelling yang mengandalkan gambar besar beresolusi tinggi, narasi panjang (Visi, Misi, Sejarah, Nilai Perusahaan), dan elemen angka/statistik.
- **Back-End (Admin):**
  - Menggunakan pendekatan **Dynamic Section Builder** khusus halaman About. Admin dapat menambah, mengedit, mengatur urutan, dan mengaktifkan/menonaktifkan blok section (Hero About, Story/Narasi + Gambar, Visi & Misi, Statistik/Angka, Galeri/Workshop), serta mengunggah gambar-gambar latar.

### D. Halaman "Contact Us"
- **Front-End:** Halaman dengan dua kolom:
  - **Kiri:** Judul, sub-teks, Alamat lengkap, Email, Telepon/WhatsApp, Jam Operasional, dan tautan sosial media / peta.
  - **Kanan:** Form input simpel berisi Nama, Email, Nomor Telepon/WA (opsional), Subjek, Pesan, dan Tombol Submit (semua label dan placeholder dapat diatur dari Admin).
- **Back-End (Admin):**
  - **Modul Inbox/Pesan:** Admin memiliki menu khusus untuk membaca semua leads atau pesan yang masuk melalui form "Contact Us" dari pengunjung (status belum dibaca/sudah dibaca, hapus pesan).
  - **Fitur Notifikasi Email Opsional:** Setiap ada form masuk, sistem dapat mengirim email alert ke alamat email admin Terrawood (dapat diaktifkan/dinonaktifkan dan dikonfigurasi SMTP/email tujuannya di Admin).

---

## 4. Kebutuhan Teknis Mutlak (Developer Notes)

1. **No Hardcoding Rule:** Developer dilarang menaruh teks "statis" di dalam kode HTML/Blade/PHP. Semua elemen kata, kalimat, label tombol, tautan, dan gambar harus menggunakan variabel yang dipanggil dari database.
2. **Section Visibility Toggles:** Pada halaman Admin, developer harus memberikan tombol Switch (`Aktif` / `Nonaktif`) serta pengatur urutan untuk setiap blok section di Halaman Home (dan About Us). Jika Terrawood belum punya data untuk *"Our Success"*, admin bisa mematikan switch-nya agar section tersebut hilang dari tampilan publik tanpa merusak desain.
3. **Image Optimization:** Karena desain Luzen sangat *image-heavy* (mengandalkan foto resolusi tinggi), sistem back-end harus dilengkapi dengan **Auto-Compression** (mengubah gambar raster JPG/PNG menjadi format `.webp` secara otomatis dengan kompresi optimal menggunakan ekstensi GD PHP) agar loading website tetap instan.
4. **SEO Ready:** Setiap Master Data Produk dan setiap Halaman Utama wajib dilengkapi input `Meta Title`, `Meta Description`, `OG Image`, dan pengubahan `URL/Slug` di Admin.
