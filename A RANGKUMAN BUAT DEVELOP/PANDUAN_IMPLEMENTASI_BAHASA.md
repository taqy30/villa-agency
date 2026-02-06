# 🌐 Panduan Implementasi Fitur Bahasa (English & Indonesia)

Panduan lengkap implementasi fitur session bahasa English & Indonesia di semua halaman website Villa Agency.

---

## ✅ Yang Sudah Diimplementasikan

### **1. Middleware SetLocale**
- File: `backend/app/Http/Middleware/SetLocale.php`
- Fungsi: Mengatur locale berdasarkan session
- Sudah terdaftar di route middleware

### **2. Route Language Switcher**
- Route: `/lang/{locale}` (en atau id)
- File: `backend/routes/web.php`
- Fungsi: Mengubah bahasa dan menyimpan di session

### **3. File Translation**
- `backend/resources/lang/en.json` - Bahasa Inggris
- `backend/resources/lang/id.json` - Bahasa Indonesia
- Berisi semua teks yang digunakan di website

### **4. Language Switcher Component**
- File: `backend/resources/views/components/language-switcher.blade.php`
- Component reusable untuk semua halaman
- Menampilkan tombol EN | ID

### **5. Update Semua View**
- `index.blade.php` - Homepage
- `contact.blade.php` - Contact page
- `properties.blade.php` - Properties listing
- `property-details.blade.php` - Property detail

---

## 📝 Cara Menggunakan Translation

### **Di Blade Template:**

```blade
{{ __('Home') }}
{{ __('Properties') }}
{{ __('Contact Us') }}
```

### **Di JavaScript:**

```javascript
const translations = {
  nameRequired: '{{ __("Name is required.") }}',
  emailRequired: '{{ __("Email is required.") }}'
};
```

---

## 🔧 Struktur File Translation

### **en.json (English)**
```json
{
  "Home": "Home",
  "Properties": "Properties",
  "Contact Us": "Contact Us",
  "Full Name": "Full Name",
  "Email Address": "Email Address",
  "Send Message": "Send Message"
}
```

### **id.json (Indonesia)**
```json
{
  "Home": "Beranda",
  "Properties": "Properti",
  "Contact Us": "Kontak",
  "Full Name": "Nama Lengkap",
  "Email Address": "Alamat Email",
  "Send Message": "Kirim Pesan"
}
```

---

## 🎯 Language Switcher Component

### **Penggunaan:**
```blade
@include('components.language-switcher')
```

### **Lokasi:**
- Sudah ditambahkan di semua halaman (index, contact, properties, property-details)
- Muncul di navbar menu

---

## 📋 Daftar Translation yang Tersedia

### **Navigation:**
- Home
- Properties
- Property Details
- Contact Us
- Schedule a visit
- Menu

### **Property:**
- Bedrooms
- Bathrooms
- Area
- Location
- Status
- Type
- Price
- Property
- Property Address
- Property Image
- View Details

### **Contact Form:**
- Full Name
- Email Address
- Subject
- Message
- Send Message
- Your Name
- Your E-mail
- Your Message

### **Status & Messages:**
- Sending...
- Name is required.
- Email is required.
- Invalid email format.
- Message is required.
- Please verify that you are not a robot.
- Thank you! Your message has been sent. We will contact you soon.

### **Property Details:**
- Total Flat Space
- Safety
- 24/7 Under Control
- Contract
- Contract Ready
- Payment
- Payment Process
- Select Property to View Details

---

## 🚀 Cara Menambah Translation Baru

### **Step 1: Tambahkan di en.json**
```json
{
  "New Text": "New Text in English"
}
```

### **Step 2: Tambahkan di id.json**
```json
{
  "New Text": "Teks Baru dalam Bahasa Indonesia"
}
```

### **Step 3: Gunakan di View**
```blade
{{ __('New Text') }}
```

---

## 🔄 Cara Kerja Language Switcher

1. **User klik EN atau ID** di language switcher
2. **Route `/lang/{locale}`** dipanggil
3. **Session disimpan** dengan locale yang dipilih
4. **Middleware SetLocale** membaca session
5. **Laravel set locale** sesuai session
6. **Semua `__()` function** otomatis menggunakan locale yang dipilih

---

## 📍 Lokasi Language Switcher

Language switcher muncul di:
- ✅ Homepage (index.blade.php)
- ✅ Contact page (contact.blade.php)
- ✅ Properties listing (properties.blade.php)
- ✅ Property details (property-details.blade.php)

**Posisi:** Di navbar menu, setelah menu "Schedule a visit"

---

## 💡 Tips & Best Practices

### **1. Menambah Translation Baru**
- Selalu tambahkan di **kedua file** (en.json & id.json)
- Gunakan key yang sama di kedua file
- Key harus unik dan deskriptif

### **2. Menggunakan Translation di JavaScript**
- Buat variabel `translations` di dalam script tag
- Gunakan `{{ __() }}` untuk mendapatkan translation
- Contoh sudah ada di `contact.blade.php` dan `property-details.blade.php`

### **3. Testing**
- Test semua halaman dengan bahasa EN
- Test semua halaman dengan bahasa ID
- Pastikan semua teks berubah sesuai bahasa
- Test form validation message juga

---

## ✅ Checklist Implementasi

- [x] Middleware SetLocale sudah dibuat
- [x] Route language switcher sudah ada
- [x] File translation en.json & id.json sudah lengkap
- [x] Language switcher component sudah dibuat
- [x] Semua view sudah menggunakan translation
- [x] JavaScript sudah menggunakan translation
- [x] Language switcher sudah ditambahkan di semua halaman

---

## 🎉 Selesai!

Fitur bahasa English & Indonesia sudah diimplementasikan di semua halaman. User bisa switch bahasa dengan klik EN atau ID di navbar.

**Cara Test:**
1. Buka website
2. Klik "EN" atau "ID" di navbar
3. Semua teks akan berubah sesuai bahasa yang dipilih
4. Bahasa akan tersimpan di session

---

**Dibuat untuk: Villa Agency Project**  
**Tanggal: 2024**  
**Versi: 1.0**




























