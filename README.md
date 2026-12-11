# 💍 Wedding Invitation Digital

Platform profesional untuk membuat, mengelola, dan membagikan undangan pernikahan digital secara elegan dan praktis. 

Dibangun dengan standar pengembangan website modern menggunakan **Laravel 12**, platform ini mendukung sistem *multi-role* (Admin & Customer), kustomisasi tema, hingga manajemen tamu dan *RSVP Tracker*.

---

## 🎯 Visi & Tujuan
Membantu calon pengantin membuat undangan pernikahan digital yang interaktif, profesional, dan ramah lingkungan tanpa memerlukan keahlian *coding*. Semua dapat dilakukan mandiri melalui *Dashboard Customer* yang intuitif.

---

## 🛠️ Teknologi yang Digunakan

Proyek ini dibangun menggunakan *stack* teknologi terkini untuk memastikan performa yang cepat, keamanan tingkat tinggi, dan *maintenance* yang mudah.

- **Backend Framework**: Laravel 12.x (PHP 8.3+)
- **Database**: MySQL (Relational Database Management System)
- **Frontend**: Blade Templating Engine
- **Styling**: Vanilla CSS3 terstruktur (diproses via Vite)
- **Icons**: FontAwesome 6
- **Architecture**: MVC (Model-View-Controller)
- **Authentication**: Laravel Session Auth Middleware

---

## 👥 Sistem Hak Akses (Roles)

Platform ini memiliki arsitektur *multi-role* dengan pembagian tugas yang jelas:

### 1. 🛡️ Administrator (`admin`)
Bertanggung jawab atas pengelolaan seluruh sistem dan data master.
- **Dashboard Admin**: Melihat *overview* statistik keseluruhan (Total User, Total Undangan, Pendapatan, dll).
- **Kelola Pengguna**: Menambah, mengedit, menghapus, atau memblokir pengguna (Customer).
- **Kelola Tema (Themes)**: Mengunggah template baru, mengelompokkan kategori tema (Elegant, Minimalist, dll), dan mengatur harga (Premium/Free).
- **Kelola Undangan**: Memantau seluruh undangan digital yang telah dibuat oleh Customer.

### 2. 👩‍❤️‍👨 Customer (`customer`)
Pengguna akhir (calon pengantin) yang mendaftar untuk membuat undangan.
- **Dashboard Customer**: Ringkasan undangan, *countdown* hari-H, dan statistik RSVP.
- **Manajemen Undangan**: Mengisi data mempelai, detail acara (Akad & Resepsi), kisah cinta (*love story*), dan memilih tema.
- **Manajemen Tamu**: Menambahkan daftar nama tamu yang akan diundang.
- **RSVP Tracker**: Memantau konfirmasi kehadiran tamu secara *real-time*.

---

## ✨ Fitur Utama (Key Features)

### 🌍 Area Publik (Public Area)
1. **Landing Page**: Halaman utama yang responsif dengan *Hero Section*, *Features*, dan *Pricing*.
2. **Template Gallery**: Katalog tema undangan yang bisa difilter berdasarkan kategori (Minimalist, Floral, Rustic, dll).
3. **FAQ (Frequently Asked Questions)**: Halaman dinamis dengan *Accordion* berisi tanya-jawab seputar layanan.
4. **Otentikasi**: Sistem *Login* dan *Register* yang aman dengan proteksi CSRF.

### 🖥️ Area Dashboard
1. **Interactive Sidebar**: Navigasi responsif (menyusut di versi *mobile*) untuk perpindahan menu yang cepat.
2. **Real-time Stats**: Kartu metrik (Jumlah Tamu, Konfirmasi Hadir, dll) yang dinamis.
3. **Form Builder**: Formulir *multi-step* atau lengkap untuk memasukkan data acara pernikahan.
4. **Theme Selection**: Memilih tema secara instan yang otomatis teraplikasi pada *link* undangan publik.

---

## 🚀 Panduan Instalasi (Mulai dari Nol)

Bagi pengembang (Developer) yang ingin menjalankan proyek ini secara lokal, ikuti langkah-langkah standar berikut:

### 1. Persyaratan Sistem (*Requirements*)
- PHP >= 8.2 (Direkomendasikan PHP 8.3.x)
- Composer 2.x
- Node.js (>= 18.x) & NPM
- MySQL Server (via XAMPP / WAMP / Laragon)
- Git (Opsional)

### 2. Langkah Instalasi
**A. Clone atau Ekstrak Folder Proyek**
Pastikan Anda berada di direktori server lokal (contoh: `c:\wamp64\www\` atau `htdocs`).
```bash
cd c:\wamp64\www\
# Jika menggunakan git: git clone <url-repo> wedding-laravel
cd wedding-laravel
```

**B. Install Dependensi PHP (Composer)**
```bash
composer install
```

**C. Install Dependensi Frontend (NPM)**
```bash
npm install
```

**D. Konfigurasi Environment**
Gandakan file `.env.example` menjadi `.env`.
```bash
cp .env.example .env
```
Buka file `.env` dan sesuaikan koneksi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wedding_laravel
DB_USERNAME=root
DB_PASSWORD=
```

**E. Generate Application Key**
```bash
php artisan key:generate
```

**F. Migrasi Database dan Seeding**
Perintah ini akan membuat struktur tabel dan mengisi data awal (akun Admin dan Tema dummy).
```bash
php artisan migrate:fresh --seed
```

**G. Link Storage (Untuk Upload Gambar)**
```bash
php artisan storage:link
```

### 3. Menjalankan Aplikasi
Buka dua terminal terpisah di direktori proyek:

**Terminal 1 (Menjalankan Asset Bundler - Vite):**
```bash
npm run dev
```

**Terminal 2 (Menjalankan Server Laravel):**
*Opsional jika tidak menggunakan WAMP/XAMPP virtual host.*
```bash
php artisan serve
```

### 4. Akses Web & Kredensial Uji Coba

Jika menggunakan WAMP secara langsung, akses melalui:
👉 **URL Utama**: `http://wedding-laravel.test/`
👉 **Alternatif**: `http://localhost/wedding-laravel/public/`

> **Keamanan:** jangan membuka root proyek (`/wedding-laravel/`) di browser. File `.htaccess` di root memblokir akses ke `.env`, `.git`, `storage`, dan database. Untuk produksi, arahkan `DocumentRoot` Apache ke folder `public/`.
>
> Virtual host `wedding-laravel.test` sudah ditambahkan di `httpd-vhosts.conf` dan hosts file. Jika memakai mesin lain, tambahkan `127.0.0.1 wedding-laravel.test` ke hosts lalu restart Apache.

Gunakan kredensial berikut untuk menguji sistem (hasil dari *Database Seeder*):

**Akses Admin Panel:**
- Email: `admin@wedding.com`
- Password: `admin123`

**Akses Customer Dashboard:**
Daftar melalui halaman `/register`, atau tambahkan akun customer dari Admin Panel.

---

## 📁 Struktur Direktori Penting

- `app/Http/Controllers/` : Logika bisnis dan pemrosesan data (dipisah per *namespace*: Admin, Dashboard, Public).
- `app/Models/` : Representasi tabel database (Eloquent ORM).
- `resources/views/` : File template antarmuka (*Blade HTML*).
  - `/admin` : Halaman dashboard admin.
  - `/dashboard` : Halaman dashboard customer.
  - `/layouts` : Kerangka utama UI (sidebar, topbar, dll).
  - `/public` : Halaman *landing page*, *template*, *faq*.
  - `/invitation-templates` : 11 file template undangan digital mandiri.
- `resources/css/` : Source file CSS utama yang diproses oleh Vite.
- `routes/web.php` : Daftar seluruh rute (URL) yang diizinkan dalam aplikasi.

---

## 📋 Catatan Perubahan & Penambahan Modul (Changelog)

Semua penambahan modul, perbaikan *bug*, serta pengembangan fitur dicatat di bagian ini:

### 1. 🎨 Modul 11 Template Undangan Digital Interaktif
- **Lokasi Direktori**: `resources/views/invitation-templates/`
- **Daftar Tema**:
  1. `basic-bugis.blade.php` — Adat Bugis-Makassar dengan ornamen khas dan nuansa budaya.
  2. `elegant-gold.blade.php` — Nuansa hitam dan emas mewah dengan tipografi premium.
  3. `romance-heritage.blade.php` — Nuansa adat Batak maroon dan emas dengan ornamen gorga serta bunga mawar.
  4. `islamic-gold.blade.php` — Sentuhan Islami (Basmalah, ayat Ar-Rum, ornamen arabesque).
  5. `elegant-minimalist.blade.php` — Nuansa kertas vellum hangat dengan calla lily, wax seal, dan tata letak editorial.
  6. `tayang-perdana.blade.php` — Nuansa sinematik ala film dengan cover tiket premiere dan cerita berscene.
  7. `timeless-noir.blade.php` — Sinematik hitam-ivory dengan foto full-bleed, kartu kaca gelap, dan aksen maroon.
  8. `rustic-garden.blade.php` — Tema alam/garden party beraksen kayu dan dedaunan hangat.
  9. `sage-green.blade.php` — Warna sage green menenangkan, modern, dan estetik.
  10. `majestic-prada.blade.php` — Nuansa warisan Jawa/keraton dengan pintu regol emas, gunungan, dan hijau lacquer.
  11. `traditional-javanese.blade.php` — Ornamen batik dan aksen budaya Jawa tradisional.
- **Fitur Standar Tiap Template**:
  - Modal amplop buka undangan dengan animasi pembuka.
  - Pemutar audio musik latar otomatis (*Background Music*) dengan tombol kontrol play/pause terapung.
  - Hero Cover, Profil Lengkap Mempelai Pria & Wanita beserta Orang Tua.
  - Detail Rangkaian Acara (Akad Nikah & Resepsi) beserta integrasi peta Google Maps.
  - *Countdown Timer* hari-H pernikahan secara *real-time*.
  - Bagian Cerita Cinta (*Our Love Journey*) berformat zig-zag dengan foto dan keterangan momen.
  - Galeri Foto Berbahagia (Masonry / Flex Grid) yang responsif.
  - Bagian Amplop Digital (Hadiah Pernikahan) dengan tombol salin instan.
  - Form RSVP dan Buku Tamu interaktif yang tersimpan ke database.

### 2. 💖 Modul Cerita Cinta (Our Love Journey — Zigzag Story)
- **Migrasi Database**: `database/migrations/2024_01_01_000011_add_love_story_milestones_to_wedding_invitations_table.php` menambahkan kolom `love_story_milestones` bertipe `json` (nullable).
- **Model**: Ditambahkan ke `$fillable` dan `$casts => ['love_story_milestones' => 'array']` pada `app/Models/WeddingInvitation.php`.
- **Formulir Interaktif (Dashboard Customer)**:
  - Menggunakan native array HTML inputs (`milestones[index][title]`, `date`, `description`, `photo`, `existing_photo`).
  - Dinamis menambah momen dengan tombol `+ Tambah Momen` dan tombol `Hapus`.
  - Preview thumbnail foto yang tersimpan dan fitur upload foto momen baru ke storage `invitations/milestones/`.
- **Backend Controller**:
  - `InvitationController@store` dan `InvitationController@update` memproses array momen dan upload file secara native, tanpa ketergantungan JavaScript transfer yang rentan gagal.
- **Tampilan Live**:
  - Ditampilkan dalam susunan zig-zag berselang-seling (foto kiri / teks kanan, lalu foto kanan / teks kiri) di semua 11 template undangan.

### 3. 🎁 Modul Amplop Digital / Hadiah Pernikahan
- **Migrasi Database**: `database/migrations/2024_01_01_000009_add_bank_details_to_wedding_invitations_table.php` menambahkan kolom:
  - `bank_name` (string)
  - `bank_account_number` (string)
  - `bank_account_name` (string)
- **Tampilan di Undangan Live**:
  - Kartu rekening elegan dengan informasi nama bank, nomor rekening, dan nama pemilik.
  - Tombol interaktif "Salin Nomor Rekening" yang menyalin langsung ke *clipboard* perangkat tamu dengan animasi feedback visual.
- **Input Data**:
  - Form isian Amplop Digital terintegrasi di form buat dan edit undangan pada Dashboard Customer.

### 4. 👤 Modul Manajemen Pengguna & Profil (Admin & Customer CRUD)
- **Admin**:
  - Penambahan menu dan view Buat User Baru (`/admin/users/create` & `UserController@create / store`).
  - Edit pengguna, ganti role (Admin/Customer), reset password, dan status aktif/nonaktif.
  - Detail undangan lengkap per pengguna di `/admin/invitations/{id}`.
- **Customer**:
  - Modul Profil Saya di `/dashboard/profile` (`ProfileController@edit / update`) untuk mengganti nama, email, dan kata sandi mandiri.
  - Edit data tamu via Modal interaktif di `/dashboard/guests` tanpa perlu meninggalkan halaman tabel.

### 5. 🔔 Sistem Notifikasi & Feedback Validasi Error Terpusat
- **File**: `resources/views/layouts/dashboard.blade.php` & `resources/views/layouts/admin.blade.php`
- Penambahan kotak notifikasi kesalahan validasi `@if($errors->any())` dengan daftar error jelas dan spesifik, mencegah kegagalan simpan tanpa pesan yang membingungkan pengguna.
- Perbaikan format waktu acara (`wedding_time` & `akad_time`) agar menerima input waktu dengan aman baik format `H:i` maupun format detik MySQL (`H:i:s`).

### 6. 🤖 Modul AI Wedding Assistant (Gemini API)
- **File**: `app/Services/GeminiAIService.php`, `app/Http/Controllers/AIController.php`, `config/ai.php`.
- Fitur pembuatan ucapan doa pernikahan dan kata mutiara undangan secara cerdas menggunakan Google Gemini API.

### 7. 🐛 Perbaikan Bug & Optimasi Kode (Bug Fixes)
- **Fix Form Hijacking**: Menambahkan atribut `id="invitationForm"` pada form undangan di `create.blade.php` dan `edit.blade.php` agar tidak lagi tertukar dengan form logout di sidebar dashboard.
- **Fix Path Gambar**: Penyeragaman pembacaan foto di seluruh template menggunakan helper `str_starts_with($path, 'http') ? $path : asset('storage/' . $path)` untuk mencegah tautan rusak (*broken image*).
- **Vite & CSS**: Kompilasi aset frontend berjalan bersih tanpa *syntax error* pada `npm run build`.

### 8. 📱 Perbaikan Responsivitas Mobile-First (Semua 11 Template)
**Tanggal**: 2026-11-18

**Dashboard CSS** (`resources/css/dashboard.css`):
- Sistem grid responsif baru: class `.form-grid-2`, `.form-grid-3`, `.form-grid-span-2`, `.form-grid-span-3`, `.form-actions`.
- Media query `@media (max-width: 992px)` — form grid jadi 1 kolom di tablet.
- Media query `@media (max-width: 768px)` — sidebar slide dari kiri (`mobile-open`), page-header stack vertikal, stats-card 2 kolom.
- Media query `@media (max-width: 576px)` — stats-grid 1 kolom, stat-card compact, header user minimal.
- Form `create.blade.php` dan `edit.blade.php` undangan dimigrasi ke class responsif (tidak lagi `style="display:grid..."` hardcoded).

**Template Undangan** (semua 11 file di `resources/views/invitation-templates/`):
- **Countdown Timer**: Semua template diubah ke `display: grid; grid-template-columns: repeat(4, 1fr)` di mobile agar 4 blok hitungan mundur tampil dalam satu baris rapi (tidak overflow/terpotong).
- **Navbar Mobile**: `.nav-menu` jadi dropdown slidedown (`position: absolute; mobile-open`), tombol hamburger terlihat, logo dibatasi lebar agar tidak overflow.
- **Hero Section**: Gunakan `min-height: 100svh` untuk support viewport Android; font nama mempelai diperkecil (`2.2–2.8rem` di mobile).
- **Layout Grid**: Couple, Events, Story, Gallery, RSVP — semua berubah dari multi-kolom ke 1-kolom di mobile.
- **Story Zigzag**: Di mobile arah zigzag diratakan (`direction: ltr`), foto selalu di atas teks (`order: -1`).
- **Amplop Digital**: Nomor rekening `word-break: break-all`, tombol salin full-width.
- **Close Nav on Link Click**: JS `toggleNav()` menutup menu saat link diklik di mobile.

**Template yang telah diperbaiki**:
| Template | Countdown | Navbar | Hero | Grid 1-col | Story | Amplop |
|---|---|---|---|---|---|---|
| `basic-bugis` | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| `elegant-gold` | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| `romance-heritage` | ✅ | ✅ | ✅ | ✅ | – | ✅ |
| `islamic-gold` | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| `elegant-minimalist` | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| `tayang-perdana` | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| `timeless-noir` | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| `rustic-garden` | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| `sage-green` | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| `majestic-prada` | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| `traditional-javanese` | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |

---
*Dibuat untuk memberikan solusi elegan dalam merayakan hari bahagia.* 🥂
