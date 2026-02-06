# 📝 Contoh Kode Lengkap - Villa Agency Laravel 12 + Filament 3

File ini berisi contoh kode lengkap yang siap digunakan untuk mempercepat pengembangan.

---

## 🎛️ Filament Resources

### PropertyResource.php (Lengkap)

```php
<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PropertyResource\Pages;
use App\Models\Property;
use App\Models\PropertyType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PropertyResource extends Resource
{
    protected static ?string $model = Property::class;
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'Properties';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Basic Information')
                    ->schema([
                        Forms\Components\Select::make('property_type_id')
                            ->label('Property Type')
                            ->relationship('propertyType', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('slug', Str::slug($state))),
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Forms\Components\Textarea::make('description')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                
                Forms\Components\Section::make('Location')
                    ->schema([
                        Forms\Components\TextInput::make('address')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('city')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('state')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('country')
                            ->required()
                            ->maxLength(255)
                            ->default('USA'),
                    ])
                    ->columns(2),
                
                Forms\Components\Section::make('Property Details')
                    ->schema([
                        Forms\Components\TextInput::make('price')
                            ->numeric()
                            ->prefix('$')
                            ->required()
                            ->step(0.01),
                        Forms\Components\TextInput::make('area')
                            ->numeric()
                            ->suffix('m²')
                            ->required()
                            ->step(0.01),
                        Forms\Components\TextInput::make('bedrooms')
                            ->numeric()
                            ->required()
                            ->default(0),
                        Forms\Components\TextInput::make('bathrooms')
                            ->numeric()
                            ->required()
                            ->default(0),
                        Forms\Components\TextInput::make('floor')
                            ->numeric(),
                        Forms\Components\TextInput::make('parking_spots')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(3),
                
                Forms\Components\Section::make('Status & Settings')
                    ->schema([
                        Forms\Components\Toggle::make('is_featured')
                            ->label('Featured Property')
                            ->default(false),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                        Forms\Components\Select::make('status')
                            ->options([
                                'available' => 'Available',
                                'sold' => 'Sold',
                                'reserved' => 'Reserved',
                            ])
                            ->default('available')
                            ->required(),
                        Forms\Components\TextInput::make('video_url')
                            ->url()
                            ->label('Video URL (YouTube)'),
                    ])
                    ->columns(2),
                
                Forms\Components\Section::make('Images')
                    ->schema([
                        Forms\Components\FileUpload::make('images')
                            ->multiple()
                            ->image()
                            ->directory('properties')
                            ->maxFiles(10)
                            ->imageEditor()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('primaryImage.image_path')
                    ->label('Image')
                    ->circular()
                    ->defaultImageUrl(url('/assets/images/property-01.jpg')),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->limit(30),
                Tables\Columns\TextColumn::make('propertyType.name')
                    ->label('Type')
                    ->sortable()
                    ->badge(),
                Tables\Columns\TextColumn::make('price')
                    ->money('usd')
                    ->sortable(),
                Tables\Columns\TextColumn::make('city')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean()
                    ->label('Featured'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'available' => 'success',
                        'sold' => 'danger',
                        'reserved' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('property_type_id')
                    ->label('Property Type')
                    ->relationship('propertyType', 'name')
                    ->preload(),
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Featured'),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active'),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'available' => 'Available',
                        'sold' => 'Sold',
                        'reserved' => 'Reserved',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProperties::route('/'),
            'create' => Pages\CreateProperty::route('/create'),
            'edit' => Pages\EditProperty::route('/{record}/edit'),
        ];
    }
}
```

---

## 🎮 Controllers

### HomeController.php

```php
<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyType;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Featured property
        $featuredProperty = Property::with(['propertyType', 'images'])
            ->where('is_featured', true)
            ->where('is_active', true)
            ->first();

        // Properties untuk slider
        $sliderProperties = Property::with('primaryImage')
            ->where('is_active', true)
            ->limit(3)
            ->get();

        // Properties untuk listing
        $properties = Property::with(['propertyType', 'primaryImage'])
            ->where('is_active', true)
            ->latest()
            ->limit(6)
            ->get();

        // Property types untuk tabs
        $propertyTypes = PropertyType::where('is_active', true)->get();

        // Statistics
        $stats = [
            'buildings' => Property::where('is_active', true)->count(),
            'years' => 12, // bisa dari settings
            'awards' => 24, // bisa dari settings
        ];

        return view('home.index', compact(
            'featuredProperty',
            'sliderProperties',
            'properties',
            'propertyTypes',
            'stats'
        ));
    }
}
```

### PropertyController.php

```php
<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyType;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with(['propertyType', 'primaryImage'])
            ->where('is_active', true);

        // Filter by type
        if ($request->has('type') && $request->type) {
            $query->whereHas('propertyType', function($q) use ($request) {
                $q->where('slug', $request->type);
            });
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('address', 'like', '%' . $request->search . '%')
                  ->orWhere('city', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by price range
        if ($request->has('min_price') && $request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price') && $request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        // Filter by bedrooms
        if ($request->has('bedrooms') && $request->bedrooms) {
            $query->where('bedrooms', '>=', $request->bedrooms);
        }

        $properties = $query->latest()->paginate(12);
        $types = PropertyType::where('is_active', true)->get();

        return view('properties.index', compact('properties', 'types'));
    }

    public function show(Property $property)
    {
        if (!$property->is_active) {
            abort(404);
        }

        $property->load(['propertyType', 'images', 'visitSchedules']);
        
        // Related properties
        $relatedProperties = Property::where('property_type_id', $property->property_type_id)
            ->where('id', '!=', $property->id)
            ->where('is_active', true)
            ->with('primaryImage')
            ->limit(3)
            ->get();

        return view('properties.show', compact('property', 'relatedProperties'));
    }
}
```

### ContactController.php

```php
<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact.index');
    }

    public function store(ContactRequest $request)
    {
        $contact = Contact::create($request->validated());

        // Send email notification (optional)
        // Mail::to(config('mail.admin_email'))->send(new ContactNotification($contact));

        return redirect()->route('contact.index')
            ->with('success', 'Terima kasih! Pesan Anda telah terkirim. Kami akan menghubungi Anda segera.');
    }
}
```

---

## 📋 Form Requests

### ContactRequest.php

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'message.required' => 'Pesan wajib diisi.',
        ];
    }
}
```

---

## 🎨 Blade Views

### layouts/app.blade.php

```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <title>@yield('title', 'Villa Agency') - Real Estate</title>
    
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
    
    <main>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
    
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

### home/index.blade.php

```blade
@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Main Banner -->
<div class="main-banner">
    <div class="owl-carousel owl-banner">
        @foreach($sliderProperties as $property)
        <div class="item item-{{ $loop->iteration }}">
            <div class="header-text">
                <span class="category">{{ $property->city }}, <em>{{ $property->country }}</em></span>
                <h2>{{ $property->title }}</h2>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Featured Section -->
@if($featuredProperty)
<div class="featured section">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="left-image">
                    <img src="{{ asset('storage/' . $featuredProperty->primaryImage->image_path ?? 'assets/images/featured.jpg') }}" alt="">
                    <a href="{{ route('properties.show', $featuredProperty->slug) }}">
                        <img src="{{ asset('assets/images/featured-icon.png') }}" alt="" style="max-width: 60px; padding: 0px;">
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="section-heading">
                    <h6>| Featured</h6>
                    <h2>{{ $featuredProperty->title }}</h2>
                </div>
                <!-- Accordion content -->
            </div>
            <div class="col-lg-3">
                <div class="info-table">
                    <ul>
                        <li>
                            <img src="{{ asset('assets/images/info-icon-01.png') }}" alt="" style="max-width: 52px;">
                            <h4>{{ $featuredProperty->area }} m²<br><span>Total Flat Space</span></h4>
                        </li>
                        <!-- More info items -->
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Properties Section -->
<div class="properties section">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 offset-lg-4">
                <div class="section-heading text-center">
                    <h6>| Properties</h6>
                    <h2>We Provide The Best Property You Like</h2>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach($properties as $property)
            <div class="col-lg-4 col-md-6">
                <div class="item">
                    <a href="{{ route('properties.show', $property->slug) }}">
                        <img src="{{ asset('storage/' . $property->primaryImage->image_path ?? 'assets/images/property-01.jpg') }}" alt="">
                    </a>
                    <span class="category">{{ $property->propertyType->name }}</span>
                    <h6>${{ number_format($property->price, 0, ',', '.') }}</h6>
                    <h4><a href="{{ route('properties.show', $property->slug) }}">{{ $property->address }}</a></h4>
                    <ul>
                        <li>Bedrooms: <span>{{ $property->bedrooms }}</span></li>
                        <li>Bathrooms: <span>{{ $property->bathrooms }}</span></li>
                        <li>Area: <span>{{ $property->area }}m²</span></li>
                        <li>Floor: <span>{{ $property->floor ?? 'N/A' }}</span></li>
                        <li>Parking: <span>{{ $property->parking_spots }} spots</span></li>
                    </ul>
                    <div class="main-button">
                        <a href="{{ route('properties.show', $property->slug) }}">Schedule a visit</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
```

---

## 🔧 Helper Functions

### app/helpers.php

```php
<?php

if (!function_exists('setting')) {
    function setting($key, $default = null) {
        $setting = \App\Models\Setting::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }
}

if (!function_exists('format_price')) {
    function format_price($price) {
        return '$' . number_format($price, 0, ',', '.');
    }
}
```

Register di `composer.json`:
```json
{
    "autoload": {
        "files": [
            "app/helpers.php"
        ]
    }
}
```

Lalu run: `composer dump-autoload`

---

## 📦 Package Tambahan yang Disarankan

```bash
# Untuk slug otomatis
composer require cviebrock/eloquent-sluggable

# Untuk image management
composer require spatie/laravel-medialibrary

# Untuk search advanced
composer require laravel/scout
composer require meilisearch/meilisearch-php
```

---

**Gunakan contoh kode ini sebagai starting point dan sesuaikan dengan kebutuhan project Anda!**

