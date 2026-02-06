# 🔧 Solusi: Install Laravel 12 di Folder yang Sudah Ada

## ❌ Masalah
Error: `Project directory is not empty` karena folder `VillaAgency` sudah berisi file template HTML.

## ✅ Solusi: Buat Folder Baru untuk Laravel Project

### Opsi 1: Install di Folder Baru (DISARANKAN)

```powershell
# 1. Kembali ke folder parent
cd ..

# 2. Buat folder baru untuk Laravel project
composer create-project laravel/laravel villa-agency-laravel "^12.0"

# 3. Masuk ke folder Laravel
cd villa-agency-laravel

# 4. Setup environment
copy .env.example .env
php artisan key:generate

# 5. Copy assets dari folder template HTML ke public/
Copy-Item -Path "..\VillaAgency\assets" -Destination "public\assets" -Recurse
Copy-Item -Path "..\VillaAgency\vendor" -Destination "public\vendor" -Recurse

# 6. Copy file HTML sebagai referensi (optional)
New-Item -ItemType Directory -Path "template-reference"
Copy-Item -Path "..\VillaAgency\*.html" -Destination "template-reference\" -Recurse
```

### Opsi 2: Install di Subfolder (Alternatif)

Jika ingin tetap di folder `VillaAgency`:

```powershell
# 1. Buat subfolder untuk Laravel
cd "C:\CODINGAN TAQY\VS CODE RUBICWEB PKL\VillaAgency"
New-Item -ItemType Directory -Name "laravel-app"

# 2. Install Laravel di subfolder
composer create-project laravel/laravel="^12.0" laravel-app

# 3. Masuk ke folder Laravel
cd laravel-app

# 4. Setup environment
copy .env.example .env
php artisan key:generate

# 5. Copy assets ke public/
Copy-Item -Path "..\assets" -Destination "public\assets" -Recurse
Copy-Item -Path "..\vendor" -Destination "public\vendor" -Recurse
```

### Opsi 3: Backup Template, Install Laravel, Restore Assets

```powershell
# 1. Backup folder assets dan vendor
New-Item -ItemType Directory -Path "backup-template"
Copy-Item -Path "assets" -Destination "backup-template\assets" -Recurse
Copy-Item -Path "vendor" -Destination "backup-template\vendor" -Recurse
Copy-Item -Path "*.html" -Destination "backup-template\" -Recurse

# 2. Pindahkan file HTML ke folder lain (atau hapus jika tidak perlu)
New-Item -ItemType Directory -Path "template-files"
Move-Item -Path "*.html" -Destination "template-files\"

# 3. Install Laravel di folder kosong
composer create-project laravel/laravel="^12.0" .

# 4. Copy assets kembali
Copy-Item -Path "backup-template\assets" -Destination "public\assets" -Recurse
Copy-Item -Path "backup-template\vendor" -Destination "public\vendor" -Recurse
```

---

## 🎯 Rekomendasi: Opsi 1 (Folder Baru)

**Struktur folder yang disarankan:**

```
C:\CODINGAN TAQY\VS CODE RUBICWEB PKL\
├── VillaAgency\              (Template HTML asli - sebagai referensi)
│   ├── assets\
│   ├── vendor\
│   ├── *.html
│   └── ...
│
└── villa-agency-laravel\     (Project Laravel baru)
    ├── app\
    ├── public\
    │   ├── assets\          (copy dari VillaAgency)
    │   └── vendor\          (copy dari VillaAgency)
    ├── routes\
    └── ...
```

**Keuntungan:**
- ✅ Template HTML tetap utuh sebagai referensi
- ✅ Project Laravel terpisah dan bersih
- ✅ Mudah untuk development
- ✅ Tidak ada konflik file

---

## 📝 Langkah Lengkap Setelah Install

Setelah Laravel terinstall, lanjutkan dengan:

### 1. Install Filament 3
```powershell
composer require filament/filament:"^3.0"
php artisan filament:install --panels
php artisan make:filament-user
```

### 2. Setup Database
Edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=villa_agency
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Test Install
```powershell
php artisan serve
# Buka http://localhost:8000
# Buka http://localhost:8000/admin
```

---

## ⚠️ Catatan Penting

1. **Jangan install Laravel di folder yang sudah ada file** - Akan error
2. **Selalu backup template HTML** - Sebagai referensi design
3. **Copy assets ke public/** - Setelah Laravel terinstall
4. **Gunakan folder terpisah** - Untuk development yang lebih rapi

---

## 🆘 Jika Masih Error

1. Pastikan folder tujuan kosong atau tidak ada
2. Pastikan PHP dan Composer sudah terinstall dengan benar
3. Cek versi PHP: `php -v` (harus >= 8.2)
4. Cek Composer: `composer --version`

---

**Pilih Opsi 1 untuk hasil terbaik! 🚀**

