# 🌐 Panduan Multi-Bahasa di Filament (English & Indonesia)

Panduan lengkap untuk membuat inputan di Filament yang bisa menyimpan teks dalam 2 bahasa (English & Indonesia), dan teks akan otomatis berubah sesuai bahasa yang dipilih user di frontend.

---

## 🎯 Tujuan
Membuat field di Filament yang bisa menyimpan teks dalam 2 bahasa, sehingga ketika user switch bahasa di frontend, teks yang ditampilkan juga berubah sesuai bahasa yang dipilih.

---

## ✅ Yang Sudah Diimplementasikan

### **1. Migration Multi-Bahasa**
- File: `backend/database/migrations/2025_01_20_000001_add_multilang_fields_to_contact_settings_table.php`
- Menambahkan field dengan suffix `_en` dan `_id` untuk setiap field yang perlu multi-bahasa

### **2. Model dengan Helper Method**
- File: `backend/app/Models/ContactSetting.php`
- Method `getLocalizedText()` untuk mengambil teks sesuai locale yang aktif

### **3. Filament Resource dengan Tabs**
- File: `backend/app/Filament/Resources/ContactSettingResource.php`
- Menggunakan Tabs untuk memisahkan input English dan Indonesia

### **4. View yang Menggunakan Localized Text**
- File: `backend/resources/views/contact.blade.php`
- Menggunakan `getLocalizedText()` untuk menampilkan teks sesuai bahasa

---

## 📝 Step-by-Step Setup

### **STEP 1: Run Migration**

Jalankan migration untuk menambahkan field multi-bahasa:

```bash
cd backend
php artisan migrate
```

Ini akan menambahkan field:
- `contact_badge_en` & `contact_badge_id`
- `contact_title_en` & `contact_title_id`
- `contact_description_en` & `contact_description_id`

---

### **STEP 2: Update Model (Sudah Selesai)**

Model `ContactSetting` sudah memiliki method `getLocalizedText()`:

```php
public function getLocalizedText($field, $fallback = null)
{
    $locale = app()->getLocale();
    $localeField = $field . '_' . $locale;
    
    // Try to get localized version
    $localizedValue = $this->getAttribute($localeField);
    
    if (!empty($localizedValue)) {
        return $localizedValue;
    }
    
    // Fallback to default field
    $defaultValue = $this->getAttribute($field);
    if (!empty($defaultValue)) {
        return $defaultValue;
    }
    
    return $fallback;
}
```

---

### **STEP 3: Update Filament Resource (Sudah Selesai)**

Filament Resource sudah menggunakan Tabs untuk memisahkan input English dan Indonesia:

- **Tab "English"**: Field dengan suffix `_en`
- **Tab "Indonesia"**: Field dengan suffix `_id`
- **Legacy Fields**: Field tanpa suffix (untuk backward compatibility)

---

### **STEP 4: Update View (Sudah Selesai)**

View sudah menggunakan `getLocalizedText()`:

```blade
{{ $contactSetting->getLocalizedText('contact_badge', __('| Contact Us')) }}
{{ $contactSetting->getLocalizedText('contact_title', __('Get In Touch With Our Agents')) }}
{{ $contactSetting->getLocalizedText('contact_description') }}
```

---

## 🔧 Cara Menggunakan di Filament

### **1. Login ke Filament Admin Panel**
- Buka: `http://localhost/admin`
- Login dengan kredensial admin

### **2. Buka Menu "Pengaturan Contact"**
- Klik menu **"Pengaturan Contact"**
- Klik **"Edit"** pada record yang ada

### **3. Isi Field Multi-Bahasa**

Di section **"Konten Halaman (Multi-Bahasa)"**:

**Tab "English":**
- Badge (English): `| Contact Us`
- Judul Utama (English): `Get In Touch With Our Agents`
- Deskripsi (English): `When you really need to download free CSS templates...`

**Tab "Indonesia":**
- Badge (Indonesia): `| Kontak`
- Judul Utama (Indonesia): `Hubungi Agen Kami`
- Deskripsi (Indonesia): `Ketika Anda benar-benar membutuhkan template CSS gratis...`

### **4. Save**
- Klik **"Save"**
- Data akan tersimpan di database

---

## 🎯 Cara Kerja

### **1. User Input di Filament:**
- Admin input teks dalam 2 bahasa (English & Indonesia)
- Data disimpan di field terpisah: `contact_title_en` dan `contact_title_id`

### **2. User Switch Bahasa di Frontend:**
- User klik "EN" atau "ID" di language switcher
- Session locale berubah: `en` atau `id`

### **3. View Menampilkan Teks:**
- View memanggil: `$contactSetting->getLocalizedText('contact_title')`
- Method `getLocalizedText()` membaca locale dari session
- Jika locale = `en` → ambil dari `contact_title_en`
- Jika locale = `id` → ambil dari `contact_title_id`
- Jika field multi-bahasa kosong → fallback ke field legacy

### **4. Teks Otomatis Berubah:**
- Teks yang ditampilkan sesuai dengan bahasa yang dipilih user
- Tidak perlu refresh manual

---

## 📊 Struktur Database

### **Field Multi-Bahasa:**
```
contact_badge          (legacy - fallback)
contact_badge_en       (English)
contact_badge_id       (Indonesia)

contact_title          (legacy - fallback)
contact_title_en       (English)
contact_title_id       (Indonesia)

contact_description    (legacy - fallback)
contact_description_en (English)
contact_description_id (Indonesia)
```

### **Prioritas:**
1. Field multi-bahasa sesuai locale (`contact_title_en` atau `contact_title_id`)
2. Field legacy (`contact_title`)
3. Fallback dari translation file (`__('Get In Touch With Our Agents')`)

---

## 💡 Contoh Penggunaan

### **Di Filament:**
1. Buka "Pengaturan Contact"
2. Tab "English" → Isi: `Get In Touch With Our Agents`
3. Tab "Indonesia" → Isi: `Hubungi Agen Kami`
4. Save

### **Di Frontend:**
- User pilih bahasa **English** → Tampil: `Get In Touch With Our Agents`
- User pilih bahasa **Indonesia** → Tampil: `Hubungi Agen Kami`
- Teks otomatis berubah tanpa refresh!

---

## 🔄 Menambah Field Multi-Bahasa Baru

### **Step 1: Buat Migration**
```php
Schema::table('contact_settings', function (Blueprint $table) {
    if (!Schema::hasColumn('contact_settings', 'new_field_en')) {
        $table->string('new_field_en')->nullable();
    }
    if (!Schema::hasColumn('contact_settings', 'new_field_id')) {
        $table->string('new_field_id')->nullable();
    }
});
```

### **Step 2: Update Model**
```php
protected $fillable = [
    'new_field',
    'new_field_en',
    'new_field_id',
    // ... field lainnya
];
```

### **Step 3: Update Filament Resource**
```php
Forms\Components\TextInput::make('new_field_en')
    ->label('New Field (English)')
    ->maxLength(255),
Forms\Components\TextInput::make('new_field_id')
    ->label('New Field (Indonesia)')
    ->maxLength(255),
```

### **Step 4: Update View**
```blade
{{ $contactSetting->getLocalizedText('new_field', __('Default Text')) }}
```

---

## ✅ Checklist Setup

- [x] Migration untuk field multi-bahasa sudah dibuat
- [x] Model sudah memiliki method `getLocalizedText()`
- [x] Filament Resource sudah menggunakan Tabs (English & Indonesia)
- [x] View sudah menggunakan `getLocalizedText()`
- [x] Translation file sudah lengkap
- [ ] Run migration: `php artisan migrate`
- [ ] Test input di Filament (English & Indonesia)
- [ ] Test switch bahasa di frontend
- [ ] Verifikasi teks berubah sesuai bahasa

---

## 🎉 Selesai!

Setelah semua step di atas selesai, inputan di Filament akan bisa menyimpan teks dalam 2 bahasa, dan teks akan otomatis berubah sesuai bahasa yang dipilih user di frontend.

**Cara Test:**
1. Run migration: `php artisan migrate`
2. Login ke Filament Admin Panel
3. Buka "Pengaturan Contact"
4. Isi field di Tab "English" dan Tab "Indonesia"
5. Save
6. Buka frontend, switch bahasa (EN/ID)
7. Teks akan otomatis berubah!

---

**Dibuat untuk: Villa Agency Project**  
**Tanggal: 2024**  
**Versi: 1.0**




























