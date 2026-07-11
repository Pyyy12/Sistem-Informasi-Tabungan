<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
</p>

# 💰 Aplikasi Pencatatan Pemasukan & Pengeluaran Tabungan Pribadi

Aplikasi berbasis web yang dibangun menggunakan **Laravel 11** dan **Bootstrap 5** untuk membantu melakukan pencatatan serta monitoring keuangan pribadi (arus kas) secara harian. Aplikasi ini dilengkapi dengan sistem keamanan otentikasi (login) untuk memastikan data keuangan bersifat privat.

---

## 🚀 Fitur Utama

*   **Sistem Otentikasi Aman:** Akses aplikasi diproteksi penuh menggunakan sistem Login dan Logout bawaan session Laravel.
*   **Dashboard Finansial Harian (Today):** Menampilkan rangkuman total pemasukan, total pengeluaran, dan sisa saldo bersih yang otomatis terfilter khusus untuk **hari ini**.
*   **Manajemen Transaksi Full CRUD:** Fitur lengkap untuk Menambah, Melihat, Mengubah (Edit via Bootstrap Modal), dan Menghapus data transaksi.
*   **Klasifikasi Arus Kas:** Pemisahan pencatatan yang jelas antara tipe `Pemasukan` dan `Pengeluaran`.
*   **Multi-User Data Protection:** Data transaksi diproteksi ketat di tingkat Controller, sehingga user tidak akan bisa melihat atau memanipulasi data transaksi milik user lain.

---

## 🛠️ Persyaratan Sistem (Prerequisites)

Sebelum menjalankan projek ini, pastikan perangkat kamu sudah terinstall:
*   PHP (Minimal versi 8.2)
*   Composer
*   MySQL / MariaDB (melalui Laragon, XAMPP, atau sejenisnya)

---

## 📥 Langkah Instalasi

Ikuti langkah-langkah berikut untuk menjalankan projek di komputer lokal kamu:

### 1. Kloning Projek / Siapkan Direktori
Pastikan seluruh file source code projek (Migration, Model, Controller, Route, dan Views) yang telah dibuat sudah berada di dalam folder projek Laravel kamu.

### 2. Konfigurasi Environment (`.env`)
Salin file `.env.example` menjadi `.env` atau buka file `.env` yang sudah ada, kemudian sesuaikan nama database Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_tabungan_pribadi
DB_USERNAME=root
DB_PASSWORD=
