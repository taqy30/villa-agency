# ⚡ Quick Start Guide - Villa Agency Laravel 12 + Filament 3

Panduan cepat untuk memulai pengembangan dalam 30 menit.

## 🚀 Langkah Cepat (Quick Steps)

### 1. Install Laravel & Setup (5 menit)
```bash
# Install Laravel 12
composer create-project laravel/laravel villa-agency-laravel "^12.0"
cd villa-agency-laravel

# Setup environment
cp .env.example .env
php artisan key:generate

# Edit .env - setup database
# DB_DATABASE=villa_agency
```

### 2. Install Filament (2 menit)
```bash
composer require filament/filament:"^3.0"
php artisan filament:install --panels
php artisan make:filament-user
```

### 3. Copy Assets (1 menit)
```bash
# Windows PowerShell
Copy-Item -Path "..\VillaAgency\assets" -Destination "public\assets" -Recurse
Copy-Item -Path "..\VillaAgency\vendor" -Destination "public\vendor" -Recurse
```

### 4. Buat Migrations (10 menit)
```bash
php artisan make:migration create_property_types_table
php artisan make:migration create_properties_table
php artisan make:migration create_property_images_table
php artisan make:migration create_contacts_table
php artisan make:migration create_visit_schedules_table
php artisan make:migration create_agents_table
php artisan make:migration create_settings_table
```

**Copy isi migration dari file `contoh-implementasi/migration_properties.php` atau dari `LARAVEL_FILAMENT_STRUCTURE.md`**

### 5. Run Migrations (1 menit)
```bash
php artisan migrate
```

### 6. Buat Models (5 menit)
```bash
php artisan make:model PropertyType
php artisan make:model Property
php artisan make:model PropertyImage
php artisan make:model Contact
php artisan make:model VisitSchedule
php artisan make:model Agent
php artisan make:model Setting
```

**Setup relationships di setiap model (lihat contoh di `LARAVEL_FILAMENT_STRUCTURE.md`)**

### 7. Buat Filament Resources (5 menit)
```bash
php artisan make:filament-resource PropertyType
php artisan make:filament-resource Property --generate
php artisan make:filament-resource Contact
php artisan make:filament-resource VisitSchedule
php artisan make:filament-resource Agent
```

### 8. Buat Controllers (2 menit)
```bash
php artisan make:controller HomeController
php artisan make:controller PropertyController
php artisan make:controller ContactController
php artisan make:controller VisitScheduleController
```

### 9. Setup Routes (1 menit)
Edit `routes/web.php`:
```php
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/properties/{property:slug}', [PropertyController::class, 'show'])->name('properties.show');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::post('/visit-schedule', [VisitScheduleController::class, 'store'])->name('visit-schedule.store');
```

### 10. Test (1 menit)
```bash
php artisan serve
# Buka http://localhost:8000/admin untuk test admin panel
# Buka http://localhost:8000 untuk test frontend
```

---

## 📋 Checklist Cepat

- [ ] Laravel 12 installed
- [ ] Filament 3 installed
- [ ] Database configured
- [ ] Assets copied
- [ ] Migrations created & run
- [ ] Models created with relationships
- [ ] Filament resources created
- [ ] Controllers created
- [ ] Routes setup
- [ ] Admin user created
- [ ] Server running

---

## 🎯 Next Steps

Setelah quick start selesai, lanjutkan dengan:

1. **Setup Filament Resources** - Konfigurasi form dan table di setiap resource
2. **Buat Blade Views** - Convert HTML template ke Blade
3. **Implementasi Logic** - Tambahkan business logic di controllers
4. **Testing** - Test semua fitur
5. **Optimasi** - Cache, image optimization, dll

Lihat `PANDUAN_PENGEMBANGAN.md` untuk detail lengkap.

---

## 💡 Tips

- Gunakan `php artisan make:model ModelName -m` untuk membuat model + migration sekaligus
- Gunakan `php artisan make:controller ControllerName --resource` untuk membuat resource controller
- Gunakan `php artisan route:list` untuk melihat semua routes
- Gunakan `php artisan tinker` untuk test database queries

---

**Total waktu estimasi: ~30 menit untuk setup dasar**

