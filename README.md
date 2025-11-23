# 📖 Guest Book — Laravel 12

Guest Book adalah aplikasi buku tamu sederhana berbasis **Laravel 12**, dibuat untuk mencatat nama, email, dan pesan tamu dengan tampilan modern berbasis Bootstrap.

Sangat cocok sebagai contoh project Laravel dasar untuk pemula ataupun digunakan sebagai fitur nyata dalam aplikasi internal.

---

## ⚙️ Fitur Utama

✨ Laravel 12 (PHP 8.3 compatible)
✨ Tambah tamu dengan form sederhana
✨ Validasi server & JavaScript (live validation)
✨ List tamu ditampilkan berurutan
✨ Tampilan Bootstrap
✨ Format tanggal otomatis
✨ Struktural dan siap dikembangkan lebih lanjut

---

## 🧩 Instalasi

Pastikan sudah terpasang:

* **PHP ≥ 8.3**
* **Composer**
* **Node.js & NPM**

```bash
# Clone repository
git clone https://github.com/username/guestbook-laravel.git

# Masuk ke folder project
cd guestbook-laravel

# Install dependensi PHP
composer install

# Install asset front-end (opsional)
npm install && npm run build

# Copy file environment
cp .env.example .env

# Generate application key
php artisan key:generate

# Jalankan migrasi database
php artisan migrate

# Jalankan server
php artisan serve
```

---

## 🔧 Konfigurasi Database

Edit file `.env`:

```
DB_DATABASE=nama_database
DB_USERNAME=username
DB_PASSWORD=password
```

Kemudian jalankan:

```bash
php artisan migrate
```

---

## 📁 Struktur Folder

```bash
guestbook-laravel/
├── app/
│   ├── Http/Controllers/GuestController.php
│   ├── Models/Guest.php
│   └── ...
├── resources/
│   └── views/
│       └── guestbook.blade.php
├── routes/
│   └── web.php
└── ...
```

---

## 🧑‍💻 Pengembangan

Mode development:

```bash
npm run dev
php artisan serve
```

---

## 📸 Tampilan

* Form input buku tamu
* Daftar tamu terbaru
* Validasi input real-time

---

## 🧾 Lisensi

Proyek ini dirilis di bawah lisensi **MIT**.
Bebas digunakan untuk kebutuhan pribadi maupun komersial.

Dibuat dengan ❤️ oleh **Afrizal Marzuki**

---

## ⭐ Dukungan

Kalau project ini bermanfaat, jangan lupa kasih ⭐ di GitHub!
Dukungan kecil kamu sangat berarti 😊
