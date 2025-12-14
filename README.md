# TechShop - Katalog Sederhana Untuk Toko Elektronik

Aplikasi web sederhana untuk mengelola katalog produk elektronik.
Dibangun menggunakan Laravel dan Tailwind CSS.

## 📘 Konteks Proyek
Proyek ini merupakan tugas proyek dalam **Program DigiUp 2025** bidang **Laravel Web Programmer**
yang bertujuan untuk membekali peserta dengan kemampuan membangun aplikasi web
dinamis menggunakan framework Laravel.  

Secara khusus, peserta akan memahami konsep dasar
framework Laravel dan arsitektur MVC (Model–View–Controller), dan peserta dapat mengelola
routing, controller, model, dan view untuk pengembangan aplikasi berbasis web modern.

## ✨ Fitur
- CRUD Kategori Produk
- CRUD Produk Elektronik
- Pencarian Produk
- Detail Produk
- Relasi Produk & Kategori

## 🛠️ Teknologi
- Laravel 12
- PHP >= 8.2
- Tailwind CSS
- MySQL
- Vite

## 🚀 Cara Menjalankan (Development)
1. Clone repository
```bash
git clone https://github.com/Falrafa4/techshop.git
```

2. Masuk ke repository via cmd
```bash
cd techshop
```

3. Install dependency backend
```bash
composer install
```

4. Install dependency frontend
```bash
npm install
npm run dev
```

5. Copy environment
```bash
cp .env.example .env
php artisan key:generate
```
6. Atur konfigurasi database di .env, lalu:
```bash
php artisan migrate
```

7. Jalankan server
```bash
php artisan serve
```

## 🔧 Setup Tambahan

Buat symbolic link agar file upload dapat diakses publik:
```bash
php artisan storage:link
```

## 📦 Build Production
```bash
npm run build
```

## 👤 Author
Muhammad Naufal Rafa Al As'ad  
SMK Telkom Sidoarjo

## 📄 License
This project is licensed under the MIT License.
