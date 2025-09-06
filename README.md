# 📰 Blog Website

Project ini adalah aplikasi **Blog Website** berbasis **Laravel** dengan fitur manajemen konten menggunakan **Filament Admin Panel**, **MySQL** sebagai database, dan **Tailwind CSS** untuk tampilan frontend.

---

## 🚀 Fitur Utama
- **Homepage** menampilkan daftar artikel terbaru.
- **Detail Artikel** dengan URL slug.
- **Admin Panel (Filament)** untuk manajemen:
  - Artikel (CRUD)
  - Kategori (CRUD)
  - Komentar (CRUD)
  - Tag (CRUD)
- **Autentikasi Admin** menggunakan Filament.
- **Database Migration** untuk struktur tabel.

---

## 🛠️ Teknologi yang Digunakan
- [Laravel](https://laravel.com/) - Backend Framework
- [Filament](https://filamentphp.com/) - Admin Panel
- [MySQL](https://www.mysql.com/) - Database
- [Tailwind CSS](https://tailwindcss.com/) - Styling

---

## 📂 Struktur Routing
```php
Route::get('/', [UserController::class, 'index'])->name('home');

Route::get('/article/{slug}', [UserController::class, 'details'])->name('details');
```

- `/` → Homepage (list artikel)
- `/article/{slug}` → Detail artikel berdasarkan slug
- `/admin` → Admin panel Filament

---

## ⚙️ Instalasi & Setup

### 1. Clone Repository
```bash
git clone https://github.com/username/blog-website.git
cd blog-website
```

### 2. Install Dependencies
```bash
composer install
npm install && npm run dev
```

### 3. Konfigurasi Environment
Salin file `.env.example` menjadi `.env` lalu sesuaikan:
```bash
cp .env.example .env
```
Atur database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blog_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Key
```bash
php artisan key:generate
```

### 5. Jalankan Migration
```bash
php artisan migrate
```

### 6. Jalankan Server
```bash
php artisan serve
```

Buka aplikasi di:  
👉 `http://127.0.0.1:8000`

---

## 🔑 Login Admin Filament
Akses Admin Panel melalui:  
👉 `http://127.0.0.1:8000/admin`

> Buat akun admin terlebih dahulu menggunakan seeder atau register manual sesuai setup Anda.

---

## 📌 Catatan
- Pastikan Node.js dan Composer sudah terinstall.
- Gunakan `php artisan migrate:fresh --seed` saat ingin reset database dengan seeder.
- Tailwind digunakan untuk styling frontend agar lebih fleksibel.

---

## 📄 Lisensi
Proyek ini dirilis dengan lisensi [MIT](LICENSE).
