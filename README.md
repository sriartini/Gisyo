# ✈️ GISYO TRAVEL (Jalan-jalan)

**GISYO TRAVEL** adalah platform Travel Agent modern berbasis web yang mengutamakan kecepatan interaktif dan manajemen data yang terstruktur. Dibangun dengan teknologi terbaru untuk memberikan pengalaman "Real-Time" bagi Admin dan Pengguna.

![Laravel2](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel)
![Livewire](https://img.shields.io/badge/Livewire-3-FB70A9?style=for-the-badge&logo=livewire)
![Tailwind](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=for-the-badge&logo=tailwind-css)

---

## 🌟 Fitur Utama

### 🔐 Sistem Autentikasi Dua Level

| Peran (Role) | Akses Dashboard    | Fitur Registrasi    | Data Wajib                                      |
| :----------- | :----------------- | :------------------ | :---------------------------------------------- |
| **User**     | `/dashboard`       | Bisa Daftar Sendiri | Name, Username, Email, Password, Phone, Country |
| **Admin**    | `/admin/dashboard` | Lewat Seeder/Sistem | Name, Username, Email, Password                 |

### 🛠️ Keunggulan Teknis

- **Real-time Stats:** Monitoring booking dan revenue tanpa refresh menggunakan `wire:poll`.
- **Modular Folders:** Komponen profile user dipisahkan ke folder `user-settings` untuk kerapihan kode.
- **Tailwind 4 Theme:** Menggunakan variabel warna `--color-primary` untuk branding yang konsisten.

---

## 📂 Struktur Folder Kustom

| Lokasi File                               | Deskripsi                                     |
| :---------------------------------------- | :-------------------------------------------- |
| `app/Livewire/UserSettings/`              | Logika Class untuk Update Profile & Password  |
| `resources/views/livewire/user-settings/` | Tampilan Blade untuk pengaturan akun user     |
| `resources/views/admin/`                  | Kumpulan interface khusus panel administrator |
| `database/seeders/AdminSeeder.php`        | Pintu utama pembuatan akun Admin              |

---

## 🚀 Panduan Instalasi & Persiapan

### 1. Persiapan Awal

| Langkah          | Perintah (Query Terminal)                               |
| :--------------- | :------------------------------------------------------ |
| Clone Project    | `git clone https://github.com/Nuuasli/travel-agent.git` |
| Masuk Folder     | `cd travel-agent`                                       |
| Install Composer | `composer install`                                      |
| Install NPM      | `npm install`                                           |

### 2. Konfigurasi Database & Environment

Silakan salin `.env.example` menjadi `.env` dan jalankan perintah berikut:

| Tahapan               | Perintah (Query Terminal)                 |
| :-------------------- | :---------------------------------------- |
| make .env             | `cp .env.example .env`                    |
| Generate Key          | `php artisan key:generate`                |
| Jalankan Migrasi      | `php artisan migrate`                     |
| Jalankan Seeder Admin | `php artisan db:seed --class=AdminSeeder` |

### 3. Menjalankan Server

| Service           | Perintah (Query Terminal) |
| :---------------- | :------------------------ |
| Laravel Server    | `php artisan serve`       |
| Vite (Tailwind 4) | `npm run dev`             |

---

## ⚙️ Variabel Environment (.env)

Berikut adalah konfigurasi penting yang harus diperhatikan di file `.env`:

| Key                  | Value Contoh               | Keterangan                               |
| :------------------- | :------------------------- | :--------------------------------------- |
| `ALLOW_REGISTRATION` | `true` / `false`           | Kontrol akses halaman pendaftaran        |
| `MAIL_MAILER`        | `smtp`                     | Protokol pengiriman email reset password |
| `MAIL_HOST`          | `sandbox.smtp.mailtrap.io` | Host pengiriman email (Dev Mode)         |

---

## 🛡️ Keamanan & Validasi Data

Aplikasi ini menerapkan validasi ketat untuk memastikan integritas data:

1.  **Unique Check:** Username dan Email diverifikasi agar tidak terjadi duplikasi.
2.  **Middleware Protection:** Menjamin User biasa tidak bisa "melompat" ke halaman Admin melalui URL.
3.  **Strict Typing:** `usertype` dikunci pada sistem registrasi untuk mencegah eskalasi hak akses ilegal.

---

## 📄 Lisensi

Proyek ini dikembangkan di bawah lisensi **MIT**.

---

**Build with passion by [Nuuasli](https://github.com/Nuuasli)**
