# 🏗️ Panduan Lengkap Pengembangan Villa Agency dengan Laravel 12 + Filament 3

## 📋 Daftar Isi
1. [Konsep Pengembangan](#konsep-pengembangan)
2. [Persiapan Awal](#persiapan-awal)
3. [Setup Laravel 12](#setup-laravel-12)
4. [Setup Filament 3](#setup-filament-3)
5. [Database & Migrations](#database--migrations)
6. [Models & Relationships](#models--relationships)
7. [Filament Admin Panel](#filament-admin-panel)
8. [Frontend Development](#frontend-development)
9. [Testing & Deployment](#testing--deployment)

---

## 🎯 Konsep Pengembangan

### Arsitektur Aplikasi
```
Villa Agency Application
├── Frontend (Public Website)
│   ├── Homepage dengan slider properties
│   ├── Properties listing dengan filter
│   ├── Property detail page
│   └── Contact form
│
└── Backend (Filament Admin Panel)
    ├── Property Management (CRUD)
    ├── Property Types Management
    ├── Contact Messages Management
    ├── Visit Schedule Management
    ├── Agent Management
    └── Settings Management
```

### Teknologi Stack
- **Framework**: Laravel 12
- **Admin Panel**: Filament 3
- **Database**: MySQL/PostgreSQL
- **Frontend**: Blade Templates (dari template HTML yang ada)
- **Assets**: Bootstrap 5, jQuery, Owl Carousel

---

## 🚀 Persiapan Awal

### 1. Requirements
Pastikan sudah terinstall:
- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL/PostgreSQL
- Git

### 2. Persiapan Folder
```bash
# Backup folder template HTML yang ada
# Folder ini akan menjadi referensi untuk assets dan design
```

---

## 📦 Setup Laravel 12

### Step 1: Install Laravel 12
```bash
# Buat project Laravel baru
composer create-project laravel/laravel villa-agency-laravel "^12.0"

# Masuk ke folder project
cd villa-agency-laravel
```

### Step 2: Setup Environment
```bash
# Copy file .env
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 3: Konfigurasi Database
Edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=villa_agency
DB_USERNAME=root
DB_PASSWORD=
```

### Step 4: Copy Assets dari Template HTML
```bash
# Copy folder assets ke public/
# Di Windows PowerShell:
Copy-Item -Path "..\VillaAgency\assets" -Destination "public\assets" -Recurse
Copy-Item -Path "..\VillaAgency\vendor" -Destination "public\vendor" -Recurse

# Atau manual copy folder assets/ dan vendor/ ke public/
```

---

## 🎨 Setup Filament 3

### Step 1: Install Filament
```bash
composer require filament/filament:"^3.0"
```

### Step 2: Install Filament Panel
```bash
php artisan filament:install --panels
```

### Step 3: Buat Admin User
```bash
php artisan make:filament-user
# Isi email, name, dan password untuk admin
```

### Step 4: Test Admin Panel
```bash
# Jalankan server
php artisan serve

# Buka browser: http://localhost:8000/admin
# Login dengan user yang baru dibuat
```

---

## 🗄️ Database & Migrations

### Step 1: Buat Migrations

#### Migration: Property Types
```bash
php artisan make:migration create_property_types_table
```

Edit migration:
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Apartment, Villa House, Penthouse
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_types');
    }
};
```

#### Migration: Properties
```bash
php artisan make:migration create_properties_table
```

Edit migration:
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_type_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('address');
            $table->string('city');
            $table->string('state')->nullable();
            $table->string('country');
            $table->decimal('price', 15, 2);
            $table->decimal('area', 10, 2); // dalam m2
            $table->integer('bedrooms');
            $table->integer('bathrooms');
            $table->integer('floor')->nullable();
            $table->integer('parking_spots')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('status')->default('available'); // available, sold, reserved
            $table->string('video_url')->nullable();
            $table->json('features')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
```

#### Migration: Property Images
```bash
php artisan make:migration create_property_images_table
```

Edit migration:
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
            $table->string('image_path');
            $table->boolean('is_primary')->default(false);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_images');
    }
};
```

#### Migration: Contacts
```bash
php artisan make:migration create_contacts_table
```

Edit migration:
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject')->nullable();
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
```

#### Migration: Visit Schedules
```bash
php artisan make:migration create_visit_schedules_table
```

Edit migration:
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visit_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->dateTime('scheduled_at');
            $table->text('message')->nullable();
            $table->string('status')->default('pending'); // pending, confirmed, cancelled
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visit_schedules');
    }
};
```

#### Migration: Agents
```bash
php artisan make:migration create_agents_table
```

Edit migration:
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agents', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('photo')->nullable();
            $table->text('bio')->nullable();
            $table->json('social_links')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agents');
    }
};
```

#### Migration: Settings
```bash
php artisan make:migration create_settings_table
```

Edit migration:
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('text'); // text, image, json
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
```

### Step 2: Run Migrations
```bash
php artisan migrate
```

---

## 📝 Models & Relationships

### Step 1: Buat Models

#### Model: PropertyType
```bash
php artisan make:model PropertyType
```

Edit `app/Models/PropertyType.php`:
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PropertyType extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class);
    }
}
```

#### Model: Property
```bash
php artisan make:model Property
```

Edit `app/Models/Property.php`:
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    protected $fillable = [
        'property_type_id',
        'title',
        'slug',
        'description',
        'address',
        'city',
        'state',
        'country',
        'price',
        'area',
        'bedrooms',
        'bathrooms',
        'floor',
        'parking_spots',
        'is_featured',
        'is_active',
        'status',
        'video_url',
        'features',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'area' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'features' => 'array',
    ];

    public function propertyType(): BelongsTo
    {
        return $this->belongsTo(PropertyType::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderBy('order');
    }

    public function primaryImage()
    {
        return $this->hasOne(PropertyImage::class)->where('is_primary', true)
            ->orWhere(function($query) {
                $query->orderBy('order')->limit(1);
            });
    }

    public function visitSchedules(): HasMany
    {
        return $this->hasMany(VisitSchedule::class);
    }
}
```

#### Model: PropertyImage
```bash
php artisan make:model PropertyImage
```

Edit `app/Models/PropertyImage.php`:
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyImage extends Model
{
    protected $fillable = [
        'property_id',
        'image_path',
        'is_primary',
        'order',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
```

#### Model: Contact
```bash
php artisan make:model Contact
```

Edit `app/Models/Contact.php`:
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];
}
```

#### Model: VisitSchedule
```bash
php artisan make:model VisitSchedule
```

Edit `app/Models/VisitSchedule.php`:
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitSchedule extends Model
{
    protected $fillable = [
        'property_id',
        'name',
        'email',
        'phone',
        'scheduled_at',
        'message',
        'status',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
```

#### Model: Agent
```bash
php artisan make:model Agent
```

Edit `app/Models/Agent.php`:
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'photo',
        'bio',
        'social_links',
        'is_active',
    ];

    protected $casts = [
        'social_links' => 'array',
        'is_active' => 'boolean',
    ];
}
```

#### Model: Setting
```bash
php artisan make:model Setting
```

Edit `app/Models/Setting.php`:
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
    ];
}
```

---

## 🎛️ Filament Admin Panel

### Step 1: Install Package untuk Slug
```bash
composer require cviebrock/eloquent-sluggable
```

### Step 2: Buat Filament Resources

#### Resource: PropertyType
```bash
php artisan make:filament-resource PropertyType
```

Edit `app/Filament/Resources/PropertyTypeResource.php`:
```php
<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PropertyTypeResource\Pages;
use App\Models\PropertyType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PropertyTypeResource extends Resource
{
    protected static ?string $model = PropertyType::class;
    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $navigationLabel = 'Property Types';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('slug', \Str::slug($state))),
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Forms\Components\Textarea::make('description')
                    ->rows(3),
                Forms\Components\Toggle::make('is_active')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManagePropertyTypes::route('/'),
        ];
    }
}
```

#### Resource: Property
```bash
php artisan make:filament-resource Property --generate
```

Edit `app/Filament/Resources/PropertyResource.php` sesuai kebutuhan (lihat contoh di LARAVEL_FILAMENT_STRUCTURE.md)

### Step 3: Buat Seeders untuk Data Awal

```bash
php artisan make:seeder PropertyTypeSeeder
```

Edit `database/seeders/PropertyTypeSeeder.php`:
```php
<?php

namespace Database\Seeders;

use App\Models\PropertyType;
use Illuminate\Database\Seeder;

class PropertyTypeSeeder extends Seeder
{
    public function run(): void
    {
        PropertyType::create([
            'name' => 'Apartment',
            'slug' => 'apartment',
            'description' => 'Modern apartment units',
            'is_active' => true,
        ]);

        PropertyType::create([
            'name' => 'Villa House',
            'slug' => 'villa-house',
            'description' => 'Luxury villa houses',
            'is_active' => true,
        ]);

        PropertyType::create([
            'name' => 'Penthouse',
            'slug' => 'penthouse',
            'description' => 'Premium penthouse units',
            'is_active' => true,
        ]);
    }
}
```

Run seeder:
```bash
php artisan db:seed --class=PropertyTypeSeeder
```

---

## 🎨 Frontend Development

### Step 1: Buat Layout Blade

Buat `resources/views/layouts/app.blade.php`:
```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <title>@yield('title', 'Villa Agency')</title>
    
    <!-- Bootstrap core CSS -->
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    
    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-villa-agency.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
    
    @stack('styles')
</head>
<body>
    <!-- Preloader -->
    <div id="js-preloader" class="js-preloader">
        <div class="preloader-inner">
            <span class="dot"></span>
            <div class="dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>

    @include('partials.header')
    
    @yield('content')
    
    @include('partials.footer')

    <!-- Scripts -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/isotope.min.js') }}"></script>
    <script src="{{ asset('assets/js/owl-carousel.js') }}"></script>
    <script src="{{ asset('assets/js/counter.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>
    
    @stack('scripts')
</body>
</html>
```

### Step 2: Buat Partials

Buat `resources/views/partials/header.blade.php`:
```blade
<div class="sub-header">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8">
                <ul class="info">
                    <li><i class="fa fa-envelope"></i> {{ setting('email', 'info@company.com') }}</li>
                    <li><i class="fa fa-map"></i> {{ setting('address', 'Sunny Isles Beach, FL 33160') }}</li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-4">
                <ul class="social-links">
                    <li><a href="{{ setting('facebook_url', '#') }}"><i class="fab fa-facebook"></i></a></li>
                    <li><a href="{{ setting('twitter_url', '#') }}"><i class="fab fa-twitter"></i></a></li>
                    <li><a href="{{ setting('linkedin_url', '#') }}"><i class="fab fa-linkedin"></i></a></li>
                    <li><a href="{{ setting('instagram_url', '#') }}"><i class="fab fa-instagram"></i></a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <a href="{{ route('home') }}" class="logo">
                        <h1>Villa</h1>
                    </a>
                    <ul class="nav">
                        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                        <li><a href="{{ route('properties.index') }}" class="{{ request()->routeIs('properties.*') ? 'active' : '' }}">Properties</a></li>
                        <li><a href="{{ route('contact.index') }}" class="{{ request()->routeIs('contact.*') ? 'active' : '' }}">Contact Us</a></li>
                        <li><a href="#"><i class="fa fa-calendar"></i> Schedule a visit</a></li>
                    </ul>
                    <a class='menu-trigger'>
                        <span>Menu</span>
                    </a>
                </nav>
            </div>
        </div>
    </div>
</header>
```

### Step 3: Buat Controllers

```bash
php artisan make:controller HomeController
php artisan make:controller PropertyController
php artisan make:controller ContactController
php artisan make:controller VisitScheduleController
```

### Step 4: Setup Routes

Edit `routes/web.php`:
```php
<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\VisitScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/properties/{property:slug}', [PropertyController::class, 'show'])->name('properties.show');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::post('/visit-schedule', [VisitScheduleController::class, 'store'])->name('visit-schedule.store');
```

---

## ✅ Testing & Deployment

### Step 1: Testing
```bash
# Test semua fitur
# - Homepage
# - Properties listing
# - Property detail
# - Contact form
# - Admin panel CRUD
```

### Step 2: Optimasi
```bash
# Cache routes
php artisan route:cache

# Cache config
php artisan config:cache

# Cache views
php artisan view:cache
```

### Step 3: Setup Storage Link
```bash
php artisan storage:link
```

---

## 📚 Checklist Pengembangan

### Phase 1: Setup (Hari 1-2)
- [ ] Install Laravel 12
- [ ] Install Filament 3
- [ ] Setup database
- [ ] Copy assets dari template HTML
- [ ] Buat admin user

### Phase 2: Database (Hari 3-4)
- [ ] Buat semua migrations
- [ ] Run migrations
- [ ] Buat semua models
- [ ] Setup relationships
- [ ] Buat seeders

### Phase 3: Admin Panel (Hari 5-7)
- [ ] Buat PropertyType Resource
- [ ] Buat Property Resource
- [ ] Buat Contact Resource
- [ ] Buat VisitSchedule Resource
- [ ] Buat Agent Resource
- [ ] Test semua CRUD operations

### Phase 4: Frontend (Hari 8-12)
- [ ] Buat layout Blade
- [ ] Buat partials (header, footer)
- [ ] Buat HomeController & view
- [ ] Buat PropertyController & views
- [ ] Buat ContactController & view
- [ ] Convert semua HTML ke Blade
- [ ] Implementasi form handling

### Phase 5: Features (Hari 13-15)
- [ ] Search & filter properties
- [ ] Image upload & management
- [ ] Email notifications
- [ ] Visit schedule functionality
- [ ] SEO optimization

### Phase 6: Testing & Deployment (Hari 16-17)
- [ ] Test semua fitur
- [ ] Fix bugs
- [ ] Optimasi performa
- [ ] Deploy ke production

---

## 🔧 Tips & Best Practices

1. **Gunakan Helper untuk Settings**
   Buat helper function di `app/helpers.php`:
   ```php
   if (!function_exists('setting')) {
       function setting($key, $default = null) {
           $setting = \App\Models\Setting::where('key', $key)->first();
           return $setting ? $setting->value : $default;
       }
   }
   ```

2. **Image Upload**
   Gunakan Laravel Storage untuk upload gambar:
   ```php
   $path = $request->file('image')->store('properties', 'public');
   ```

3. **Slug Generation**
   Gunakan package `cviebrock/eloquent-sluggable` untuk auto-generate slug

4. **Caching**
   Implementasikan caching untuk properties yang sering diakses:
   ```php
   Cache::remember('featured_properties', 3600, function() {
       return Property::where('is_featured', true)->get();
   });
   ```

---

## 📖 Referensi

- [Laravel 12 Documentation](https://laravel.com/docs/12.x)
- [Filament 3 Documentation](https://filamentphp.com/docs/3.x)
- [Blade Templates](https://laravel.com/docs/12.x/blade)

---

**Selamat mengembangkan! 🚀**

