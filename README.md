# 🩸 DonasiDarah - Aplikasi Donasi Darah Laravel

Aplikasi mini sosial berbasis web untuk menghubungkan pendonor darah dengan
yang membutuhkan. Dibuat dengan Laravel + MySQL + Tailwind CSS.

---

## 📁 Struktur File yang Perlu Dibuat

```
donasi-darah/
├── app/
│   ├── Http/Controllers/
│   │   └── DonorController.php        ← COPY dari file controller
│   └── Models/
│       └── Donor.php                  ← COPY dari file model
├── database/migrations/
│   └── xxxx_create_donors_table.php   ← COPY dari file migration
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php              ← COPY dari file layout
│   └── donors/
│       ├── index.blade.php            ← Halaman utama
│       ├── create.blade.php           ← Form tambah donor
│       ├── edit.blade.php             ← Form edit donor
│       └── show.blade.php             ← Detail donor
└── routes/
    └── web.php                        ← COPY dari file routes
```

---

## 🚀 Langkah Setup dari Awal

### 1. Buat Project Laravel
```bash
composer create-project laravel/laravel donasi-darah
cd donasi-darah
```

### 2. Install Tailwind CSS
```bash
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p
```

Edit `tailwind.config.js`:
```js
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
  ],
  theme: { extend: {} },
  plugins: [],
}
```

Edit `resources/css/app.css`:
```css
@tailwind base;
@tailwind components;
@tailwind utilities;
```

### 3. Konfigurasi Database di .env
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=donasi_darah
DB_USERNAME=root
DB_PASSWORD=
```

Buat database di phpMyAdmin:
```sql
CREATE DATABASE donasi_darah;
```

### 4. Salin Semua File
Salin semua file yang sudah disediakan ke lokasi yang sesuai:
- `DonorController.php` → `app/Http/Controllers/`
- `Donor.php`           → `app/Models/`
- `web.php`             → `routes/`
- `app.blade.php`       → `resources/views/layouts/`
- `index.blade.php`     → `resources/views/donors/`
- `create.blade.php`    → `resources/views/donors/`
- `edit.blade.php`      → `resources/views/donors/`
- `show.blade.php`      → `resources/views/donors/`

Untuk migration, salin file ke `database/migrations/`
dan rename sesuai format: `2024_01_01_000000_create_donors_table.php`

### 5. Jalankan Migration
```bash
php artisan migrate
```

### 6. Jalankan Aplikasi
```bash
# Terminal 1
php artisan serve

# Terminal 2
npm run dev
```

Buka browser: http://localhost:8000

---

## 📋 Fitur CRUD

| Fitur    | URL                    | Method     | Keterangan              |
|----------|------------------------|------------|-------------------------|
| READ     | /donors                | GET        | Lihat semua donor       |
| CREATE   | /donors/create         | GET        | Form tambah donor       |
| STORE    | /donors                | POST       | Simpan donor baru       |
| SHOW     | /donors/{id}           | GET        | Detail donor            |
| EDIT     | /donors/{id}/edit      | GET        | Form edit donor         |
| UPDATE   | /donors/{id}           | PUT/PATCH  | Simpan perubahan        |
| DELETE   | /donors/{id}           | DELETE     | Hapus donor             |

---

## 🌿 Upload ke GitHub

```bash
git init
git add .
git commit -m "feat: aplikasi donasi darah - UTS"
git remote add origin https://github.com/USERNAME/donasi-darah.git
git branch -M main
git push -u origin main
```

> ⚠️ File `.env` sudah otomatis di `.gitignore` oleh Laravel.
> Jangan pernah commit file `.env` ke GitHub!

---

## 🛠 Tech Stack

- **Backend**  : Laravel 11
- **Database** : MySQL
- **Frontend** : Blade + Tailwind CSS
- **Font**     : Plus Jakarta Sans (Google Fonts)
