# 🌐 Panduan Multi-Bahasa di Semua Halaman (English & Indonesia)

Panduan lengkap untuk membuat inputan di Filament yang bisa menyimpan teks dalam 2 bahasa (English & Indonesia) di **SEMUA HALAMAN**, dan teks akan otomatis berubah sesuai bahasa yang dipilih user di frontend.

---

## 🎯 Tujuan
Membuat field di Filament yang bisa menyimpan teks dalam 2 bahasa untuk **SEMUA HALAMAN** (index, properties, property-details, contact), sehingga ketika user switch bahasa di frontend, teks yang ditampilkan juga berubah sesuai bahasa yang dipilih.

---

## ✅ Halaman yang Sudah Diimplementasikan

### **1. Homepage (index.blade.php)**
- ✅ Featured Section: `featured_badge`, `featured_title`
- ✅ Video Section: `video_badge`, `video_title`
- ✅ Best Deal Section: `best_deal_badge`, `best_deal_title`

### **2. Properties Page (properties.blade.php)**
- ✅ Breadcrumb Text: `breadcrumb_text`
- ✅ Title Text: `title_text`

### **3. Contact Page (contact.blade.php)**
- ✅ Badge: `contact_badge`
- ✅ Title: `contact_title`
- ✅ Description: `contact_description`

### **4. Property Details Page (property-details.blade.php)**
- ✅ Menggunakan translation file untuk semua teks

---

## 📝 Step-by-Step Setup

### **STEP 1: Run Migration**

Jalankan migration untuk menambahkan field multi-bahasa:

```bash
cd backend
php artisan migrate
```

Ini akan menambahkan field multi-bahasa di:
- `site_settings` table (untuk homepage)
- `properties_page_settings` table (untuk properties page)
- `contact_settings` table (untuk contact page - sudah ada sebelumnya)

---

### **STEP 2: Update Model (Sudah Selesai)**

Semua model sudah memiliki method `getLocalizedText()`:

**SiteSetting.php:**
```php
public function getLocalizedText($field, $fallback = null)
{
    $locale = app()->getLocale();
    $localeField = $field . '_' . $locale;
    
    $localizedValue = $this->getAttribute($localeField);
    
    if (!empty($localizedValue)) {
        return $localizedValue;
    }
    
    $defaultValue = $this->getAttribute($field);
    if (!empty($defaultValue)) {
        return $defaultValue;
    }
    
    return $fallback;
}
```

**PropertiesPageSetting.php:**
- Sama seperti SiteSetting

**ContactSetting.php:**
- Sama seperti SiteSetting

---

### **STEP 3: Update Filament Resource (Sudah Selesai)**

Semua Filament Resource sudah menggunakan Tabs untuk memisahkan input English dan Indonesia:

**SiteSettingResource.php:**
- Tab "English" & "Indonesia" untuk:
  - Featured Section (badge, title)
  - Video Section (badge, title)
  - Best Deal Section (badge, title)

**PropertiesPageSettingResource.php:**
- Tab "English" & "Indonesia" untuk:
  - Breadcrumb Text
  - Title Text

**ContactSettingResource.php:**
- Tab "English" & "Indonesia" untuk:
  - Badge
  - Title
  - Description

---

### **STEP 4: Update View (Sudah Selesai)**

Semua view sudah menggunakan `getLocalizedText()`:

**index.blade.php:**
```blade
{{ $siteSetting->getLocalizedText('featured_badge', __('| Featured')) }}
{{ $siteSetting->getLocalizedText('featured_title', __('Best Appartment & Sea View')) }}
{{ $siteSetting->getLocalizedText('video_badge', __('| Video View')) }}
{{ $siteSetting->getLocalizedText('video_title', __('Get Closer View & Different Feeling')) }}
{{ $siteSetting->getLocalizedText('best_deal_badge', __('| Best Deal')) }}
{{ $siteSetting->getLocalizedText('best_deal_title', __('Find Your Best Deal Right Now!')) }}
```

**properties.blade.php:**
```blade
{{ $propertySettings->getLocalizedText('breadcrumb_text', __('Home / Properties')) }}
{{ $propertySettings->getLocalizedText('title_text', __('Properties')) }}
```

**contact.blade.php:**
```blade
{{ $contactSetting->getLocalizedText('contact_badge', __('| Contact Us')) }}
{{ $contactSetting->getLocalizedText('contact_title', __('Get In Touch With Our Agents')) }}
{{ $contactSetting->getLocalizedText('contact_description') }}
```

---

## 🔧 Cara Menggunakan di Filament

### **1. Homepage Settings (SiteSetting)**

1. Login ke Filament Admin Panel
2. Buka menu **"Pengaturan Situs"**
3. Klik **"Edit"**

**Featured Section:**
- Tab "English" → Isi: `| Featured`, `Best Appartment & Sea View`
- Tab "Indonesia" → Isi: `| Unggulan`, `Apartemen Terbaik & Pemandangan Laut`

**Video Section:**
- Tab "English" → Isi: `| Video View`, `Get Closer View & Different Feeling`
- Tab "Indonesia" → Isi: `| Tonton Video`, `Dapatkan Pandangan Lebih Dekat & Perasaan Berbeda`

**Best Deal Section:**
- Tab "English" → Isi: `| Best Deal`, `Find Your Best Deal Right Now!`
- Tab "Indonesia" → Isi: `| Penawaran Terbaik`, `Temukan Penawaran Terbaik Anda Sekarang!`

### **2. Properties Page Settings**

1. Buka menu **"Properties Page Settings"**
2. Klik **"Edit"**

**Text Settings:**
- Tab "English" → Isi: `Home / Properties`, `Properties`
- Tab "Indonesia" → Isi: `Beranda / Properti`, `Properti`

### **3. Contact Settings**

1. Buka menu **"Pengaturan Contact"**
2. Klik **"Edit"**

**Konten Halaman:**
- Tab "English" → Isi badge, title, description dalam bahasa Inggris
- Tab "Indonesia" → Isi badge, title, description dalam bahasa Indonesia

---

## 🎯 Cara Kerja

### **1. User Input di Filament:**
- Admin input teks dalam 2 bahasa (English & Indonesia)
- Data disimpan di field terpisah: `featured_title_en` dan `featured_title_id`

### **2. User Switch Bahasa di Frontend:**
- User klik "EN" atau "ID" di language switcher
- Session locale berubah: `en` atau `id`

### **3. View Menampilkan Teks:**
- View memanggil: `$siteSetting->getLocalizedText('featured_title')`
- Method `getLocalizedText()` membaca locale dari session
- Jika locale = `en` → ambil dari `featured_title_en`
- Jika locale = `id` → ambil dari `featured_title_id`
- Jika field multi-bahasa kosong → fallback ke field legacy
- Jika field legacy juga kosong → fallback ke translation file

### **4. Teks Otomatis Berubah:**
- Teks yang ditampilkan sesuai dengan bahasa yang dipilih user
- Tidak perlu refresh manual
- Berfungsi di semua halaman

---

## 📊 Struktur Database

### **SiteSettings Table:**
```
featured_badge          (legacy - fallback)
featured_badge_en       (English)
featured_badge_id       (Indonesia)

featured_title          (legacy - fallback)
featured_title_en       (English)
featured_title_id       (Indonesia)

video_badge             (legacy - fallback)
video_badge_en          (English)
video_badge_id          (Indonesia)

video_title             (legacy - fallback)
video_title_en          (English)
video_title_id          (Indonesia)

best_deal_badge         (legacy - fallback)
best_deal_badge_en      (English)
best_deal_badge_id      (Indonesia)

best_deal_title         (legacy - fallback)
best_deal_title_en      (English)
best_deal_title_id      (Indonesia)
```

### **PropertiesPageSettings Table:**
```
breadcrumb_text         (legacy - fallback)
breadcrumb_text_en      (English)
breadcrumb_text_id      (Indonesia)

title_text              (legacy - fallback)
title_text_en           (English)
title_text_id           (Indonesia)
```

### **ContactSettings Table:**
```
contact_badge           (legacy - fallback)
contact_badge_en        (English)
contact_badge_id        (Indonesia)

contact_title           (legacy - fallback)
contact_title_en        (English)
contact_title_id        (Indonesia)

contact_description     (legacy - fallback)
contact_description_en (English)
contact_description_id  (Indonesia)
```

---

## 💡 Contoh Penggunaan

### **Homepage (index.blade.php):**

**Di Filament:**
- Featured Title (English): `Best Appartment & Sea View`
- Featured Title (Indonesia): `Apartemen Terbaik & Pemandangan Laut`

**Di Frontend:**
- User pilih bahasa **English** → Tampil: `Best Appartment & Sea View`
- User pilih bahasa **Indonesia** → Tampil: `Apartemen Terbaik & Pemandangan Laut`

### **Properties Page:**

**Di Filament:**
- Title Text (English): `Properties`
- Title Text (Indonesia): `Properti`

**Di Frontend:**
- User pilih bahasa **English** → Tampil: `Properties`
- User pilih bahasa **Indonesia** → Tampil: `Properti`

### **Contact Page:**

**Di Filament:**
- Title (English): `Get In Touch With Our Agents`
- Title (Indonesia): `Hubungi Agen Kami`

**Di Frontend:**
- User pilih bahasa **English** → Tampil: `Get In Touch With Our Agents`
- User pilih bahasa **Indonesia** → Tampil: `Hubungi Agen Kami`

---

## ✅ Checklist Setup

- [x] Migration untuk SiteSetting sudah dibuat
- [x] Migration untuk PropertiesPageSetting sudah dibuat
- [x] Migration untuk ContactSetting sudah dibuat (sebelumnya)
- [x] Model SiteSetting sudah memiliki method `getLocalizedText()`
- [x] Model PropertiesPageSetting sudah memiliki method `getLocalizedText()`
- [x] Model ContactSetting sudah memiliki method `getLocalizedText()`
- [x] Filament Resource SiteSetting sudah menggunakan Tabs multi-bahasa
- [x] Filament Resource PropertiesPageSetting sudah menggunakan Tabs multi-bahasa
- [x] Filament Resource ContactSetting sudah menggunakan Tabs multi-bahasa
- [x] View index.blade.php sudah menggunakan localized text
- [x] View properties.blade.php sudah menggunakan localized text
- [x] View contact.blade.php sudah menggunakan localized text
- [x] Translation file sudah lengkap
- [ ] Run migration: `php artisan migrate`
- [ ] Test input di Filament (English & Indonesia) untuk semua halaman
- [ ] Test switch bahasa di frontend untuk semua halaman
- [ ] Verifikasi teks berubah sesuai bahasa di semua halaman

---

## 🎉 Selesai!

Setelah semua step di atas selesai, inputan di Filament akan bisa menyimpan teks dalam 2 bahasa untuk **SEMUA HALAMAN**, dan teks akan otomatis berubah sesuai bahasa yang dipilih user di frontend.

**Cara Test:**
1. Run migration: `php artisan migrate`
2. Login ke Filament Admin Panel
3. Isi field multi-bahasa untuk semua halaman:
   - Homepage (SiteSetting)
   - Properties Page (PropertiesPageSetting)
   - Contact Page (ContactSetting)
4. Save semua perubahan
5. Buka frontend, test semua halaman:
   - Homepage (index)
   - Properties listing
   - Property details
   - Contact page
6. Switch bahasa (EN/ID) di setiap halaman
7. Verifikasi teks berubah sesuai bahasa di semua halaman!

---

**Dibuat untuk: Villa Agency Project**  
**Tanggal: 2024**  
**Versi: 2.0 (Semua Halaman)**




























