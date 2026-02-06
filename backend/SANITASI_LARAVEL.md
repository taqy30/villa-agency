# Sanitasi Laravel - Panduan Singkat

## Apa itu Sanitasi Laravel?

**Sanitasi Laravel** adalah proses pembersihan dan validasi data input dari user sebelum diproses atau disimpan ke database. Tujuannya untuk:

1. **Mencegah XSS (Cross-Site Scripting)** - Serangan dengan menyuntikkan script berbahaya
2. **Mencegah SQL Injection** - Serangan dengan menyuntikkan query SQL berbahaya
3. **Mencegah CSRF (Cross-Site Request Forgery)** - Serangan dengan memanfaatkan session user
4. **Validasi Data** - Memastikan data sesuai format yang diharapkan
5. **Pembersihan Data** - Menghapus karakter berbahaya dan whitespace berlebihan

## Implementasi yang Sudah Diterapkan

### 1. FormRequest dengan Sanitasi Otomatis
File: `app/Http/Requests/ContactFormRequest.php`

**Fitur Sanitasi:**
- ✅ **strip_tags()** - Menghapus semua tag HTML
- ✅ **preg_replace()** - Menghapus karakter kontrol berbahaya
- ✅ **trim()** - Menghapus whitespace di awal/akhir
- ✅ **htmlspecialchars()** - Escape karakter HTML khusus
- ✅ **filter_var()** - Validasi dan sanitasi email
- ✅ **Validasi Regex** - Hanya karakter yang diizinkan

**Contoh Sanitasi:**
```php
// Input user: "<script>alert('XSS')</script>John Doe"
// Setelah sanitasi: "John Doe"

// Input user: "  email@test.com  "
// Setelah sanitasi: "email@test.com"
```

### 2. Blade Template Auto-Escaping
Laravel Blade otomatis escape output dengan `{{ }}`:
```blade
{{ $name }}  <!-- Otomatis escape HTML -->
{!! $name !!}  <!-- TIDAK escape (HATI-HATI!) -->
```

### 3. Eloquent ORM Protection
Laravel Eloquent otomatis melindungi dari SQL Injection:
```php
Property::where('id', $id)->first();  // Aman dari SQL Injection
```

### 4. CSRF Protection
Laravel otomatis melindungi form dengan token CSRF:
```blade
@csrf  <!-- Generate CSRF token -->
```

## Cara Testing Sanitasi

### 1. Test XSS Protection

**Test Case 1: Script Injection**
```
Input di form:
Nama: <script>alert('XSS Attack')</script>John Doe
Email: test@test.com
Message: Test message

Expected Result:
- Nama yang tersimpan: "John Doe" (script dihapus)
- Tidak ada alert popup muncul
- Email tetap berfungsi normal
```

**Test Case 2: HTML Tags**
```
Input:
Message: <h1>Test</h1><p>Hello</p>

Expected Result:
- Message yang tersimpan: "Test Hello" (tag HTML dihapus)
- Tidak ada formatting HTML di email
```

### 2. Test SQL Injection Protection

**Test Case:**
```
Input di form:
Email: test@test.com' OR '1'='1

Expected Result:
- Email tidak valid, validation error muncul
- Tidak ada query SQL yang dieksekusi
- Error message: "Format email tidak valid"
```

### 3. Test Input Validation

**Test Case 1: Nama dengan Karakter Khusus**
```
Input:
Nama: John123!@# Doe

Expected Result:
- Validation error: "Nama hanya boleh berisi huruf, spasi, dan karakter khusus nama"
```

**Test Case 2: Email Invalid**
```
Input:
Email: not-an-email

Expected Result:
- Validation error: "Format email tidak valid"
```

**Test Case 3: Message Terlalu Pendek**
```
Input:
Message: Hi

Expected Result:
- Validation error: "Pesan minimal 10 karakter"
```

### 4. Test Whitespace Sanitization

**Test Case:**
```
Input:
Nama: "   John    Doe   "
Email: "  test@test.com  "

Expected Result:
- Nama tersimpan: "John Doe" (whitespace berlebihan dihapus)
- Email tersimpan: "test@test.com" (whitespace dihapus)
```

### 5. Test Email Output

**Test Case:**
```
Input:
Name: John O'Brien
Email: test+tag@example.com
Message: Line 1\nLine 2

Expected Result di Email:
- Name ditampilkan: "John O'Brien" (aman, tidak ada script)
- Email ditampilkan: "test+tag@example.com" (valid)
- Message ditampilkan dengan line break yang benar
```

## Langkah Testing Manual

### 1. Test Contact Form

1. Buka halaman Contact: `/contact`
2. Isi form dengan data berbahaya:
   ```
   Nama: <script>alert('XSS')</script>Test
   Email: test@test.com
   Message: <img src=x onerror=alert('XSS')>Test message
   ```
3. Submit form
4. **Expected:**
   - Script tidak dieksekusi
   - Data yang tersimpan sudah dibersihkan
   - Email yang diterima tidak mengandung script

### 2. Test dengan Browser DevTools

1. Buka Browser DevTools (F12)
2. Buka tab Console
3. Submit form dengan input berbahaya
4. **Expected:** Tidak ada error JavaScript atau alert popup

### 3. Test Database

1. Submit form dengan data berbahaya
2. Cek database (jika ada):
   ```sql
   SELECT * FROM contact_messages ORDER BY id DESC LIMIT 1;
   ```
3. **Expected:** Data di database sudah bersih, tidak ada tag HTML atau script

### 4. Test Email Output

1. Submit form
2. Cek email yang diterima
3. **Expected:**
   - Email tidak mengandung script
   - HTML di email aman
   - Link tidak berbahaya

## Checklist Testing

- [ ] XSS dengan `<script>` tag
- [ ] XSS dengan `onerror` attribute
- [ ] XSS dengan `javascript:` protocol
- [ ] SQL Injection dengan `' OR '1'='1`
- [ ] HTML tags di input
- [ ] Whitespace berlebihan
- [ ] Karakter khusus yang tidak diizinkan
- [ ] Email format invalid
- [ ] Input terlalu panjang (max length)
- [ ] Input terlalu pendek (min length)
- [ ] CSRF token valid
- [ ] Output di email aman

## Best Practices

1. **Selalu gunakan FormRequest** untuk validasi dan sanitasi
2. **Gunakan `{{ }}` di Blade** untuk auto-escaping
3. **Hindari `{!! !!}`** kecuali benar-benar diperlukan
4. **Validasi di server-side** (jangan hanya di client-side)
5. **Gunakan Eloquent ORM** daripada raw queries
6. **Selalu include `@csrf`** di form
7. **Sanitasi sebelum validasi** (di `prepareForValidation()`)

## File yang Telah Diterapkan Sanitasi

1. ✅ `app/Http/Requests/ContactFormRequest.php` - FormRequest dengan sanitasi lengkap
2. ✅ `app/Http/Controllers/ContactController.php` - Menggunakan FormRequest
3. ✅ `resources/views/emails/contact-form.blade.php` - Auto-escaping dengan `{{ }}`
4. ✅ `resources/views/contact.blade.php` - CSRF protection dengan `@csrf`

## Testing Command (Optional)

Untuk testing otomatis, bisa membuat test file:
```bash
php artisan make:test ContactFormSanitizationTest
```

