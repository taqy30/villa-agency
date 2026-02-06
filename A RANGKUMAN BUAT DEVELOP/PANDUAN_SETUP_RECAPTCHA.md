# 📋 Panduan Lengkap Setup Google reCAPTCHA

Panduan step-by-step untuk mengimplementasikan Google reCAPTCHA v2 pada form contact di aplikasi Villa Agency.

---

## 🎯 Tujuan
Menambahkan proteksi spam pada form contact menggunakan Google reCAPTCHA v2 "I'm not a robot" Checkbox.

---

## 🚀 Quick Start - Domain untuk reCAPTCHA

### **Cara Cepat: Isi Domain di Google reCAPTCHA**

**Untuk Project Pribadi/Development (BELUM HOSTING):**
```
localhost
127.0.0.1
```

**Catatan:** 
- Tambahkan keduanya untuk memastikan semua variasi URL localhost bekerja
- Ini cukup untuk project pribadi yang belum di-hosting
- Jika nanti mau hosting, bisa ditambahkan domain production nanti

---

### **💡 Untuk Project Pribadi Saja (Belum Hosting)**

Jika project Anda masih untuk development/pribadi dan belum akan di-hosting, cukup tambahkan:

```
localhost
127.0.0.1
```

**Ini sudah cukup untuk:**
- ✅ Development di komputer lokal
- ✅ Testing form contact
- ✅ Belajar dan eksperimen
- ✅ Project pribadi/portfolio

**Nanti jika mau hosting:**
- Edit Site Key di Google reCAPTCHA Admin
- Tambahkan domain production (contoh: `villaagency.com`)
- Tidak perlu membuat Site Key baru

---

**Untuk Production (website online) - SKIP JIKA BELUM HOSTING:**
```
villaagency.com
www.villaagency.com
```

**Untuk Development + Production (Recommended) - SKIP JIKA BELUM HOSTING:**
```
localhost
127.0.0.1
villaagency.com
www.villaagency.com
```

**Cara menambahkan:**
1. Ketik domain pertama
2. Tekan **Enter** untuk baris baru
3. Ketik domain berikutnya
4. Ulangi jika ada domain lain

**⚠️ PENTING:**
- ❌ JANGAN pakai `http://` atau `https://`
- ❌ JANGAN pakai port seperti `:8000`
- ❌ JANGAN pakai path seperti `/contact`
- ✅ Cukup nama domain saja

**Contoh yang BENAR:**
- ✅ `localhost`
- ✅ `villaagency.com`
- ✅ `www.villaagency.com`

**Contoh yang SALAH:**
- ❌ `http://localhost`
- ❌ `https://villaagency.com`
- ❌ `localhost:8000`
- ❌ `villaagency.com/contact`

---

## 📝 Step-by-Step Setup

### **STEP 1: Daftar di Google reCAPTCHA**

1. **Buka halaman Google reCAPTCHA Admin**
   - Kunjungi: https://www.google.com/recaptcha/admin/create
   - Login dengan akun Google Anda

2. **Isi Form Registrasi**
   - **Label**: Masukkan nama untuk identifikasi (contoh: "Villa Agency Contact Form" atau "Project Pribadi")
   - **reCAPTCHA type**: Pilih **"reCAPTCHA v2"** → **"I'm not a robot" Checkbox**
   - **Domains**: Masukkan domain website Anda
     - **Untuk project pribadi (belum hosting)**: 
       ```
       localhost
       127.0.0.1
       ```
     - **Untuk production (jika sudah hosting)**: `yourdomain.com` atau `www.yourdomain.com`
     - **Catatan**: Anda bisa menambahkan beberapa domain dengan menekan Enter setelah setiap domain

### **📌 PENJELASAN LENGKAP TENTANG DOMAIN**

#### **A. Domain untuk Development (Localhost)**

Jika Anda masih development di komputer lokal:

**Format yang benar:**
```
localhost
```

**Contoh URL yang akan bekerja:**
- ✅ `http://localhost/contact`
- ✅ `http://localhost:8000/contact`
- ✅ `http://127.0.0.1/contact`
- ✅ `http://127.0.0.1:8000/contact`

**Catatan Penting:**
- Jangan tambahkan `http://` atau `https://`
- Jangan tambahkan port number (seperti `:8000`)
- Cukup ketik: `localhost`
- **PENTING:** Jika Anda juga menggunakan `127.0.0.1`, tambahkan juga sebagai domain terpisah

**Jika menggunakan localhost DAN 127.0.0.1:**
```
localhost
127.0.0.1
```

**Mengapa perlu keduanya?**
- Meskipun `localhost` dan `127.0.0.1` secara teknis sama, Google reCAPTCHA memperlakukan mereka sebagai domain terpisah
- Jika Anda hanya menambahkan `localhost`, maka `http://127.0.0.1` tidak akan bekerja
- Jika Anda hanya menambahkan `127.0.0.1`, maka `http://localhost` tidak akan bekerja
- **Solusi terbaik:** Tambahkan keduanya untuk memastikan semua variasi URL localhost bekerja

---

#### **B. Domain untuk Production (Website Live)**

Jika website sudah online:

**Format yang benar:**
```
yourdomain.com
www.yourdomain.com
```

**Contoh nyata:**
```
villaagency.com
www.villaagency.com
```

**Atau jika menggunakan subdomain:**
```
app.villaagency.com
admin.villaagency.com
```

**Cara menambahkan multiple domains:**
1. Ketik domain pertama: `villaagency.com`
2. Tekan **Enter** (akan membuat baris baru)
3. Ketik domain kedua: `www.villaagency.com`
4. Tekan **Enter** lagi jika ada domain lain
5. Dan seterusnya...

**Contoh lengkap di field Domains:**
```
villaagency.com
www.villaagency.com
staging.villaagency.com
```

**Catatan Penting:**
- ❌ JANGAN tambahkan `http://` atau `https://`
- ❌ JANGAN tambahkan path seperti `/contact` atau `/admin`
- ✅ Cukup nama domain saja
- ✅ Tambahkan `www.` sebagai domain terpisah jika website Anda bisa diakses dengan dan tanpa www

---

#### **C. Domain untuk Testing/Staging**

Jika Anda punya server testing/staging:

**Format:**
```
staging.yourdomain.com
test.yourdomain.com
dev.yourdomain.com
```

**Contoh:**
```
staging.villaagency.com
test.villaagency.com
```

---

#### **D. Tips Penting tentang Domain**

1. **Satu reCAPTCHA Site Key bisa untuk multiple domains**
   - Anda bisa menambahkan `localhost`, `villaagency.com`, dan `www.villaagency.com` dalam satu Site Key
   - Ini lebih praktis karena tidak perlu membuat Site Key terpisah

2. **Domain harus sesuai dengan URL yang digunakan user**
   - Jika user akses `http://villaagency.com` → tambahkan `villaagency.com`
   - Jika user akses `http://www.villaagency.com` → tambahkan `www.villaagency.com`
   - Jika user akses `http://localhost:8000` → tambahkan `localhost`

3. **Jika domain belum tersedia saat ini**
   - Anda bisa menambahkan domain production nanti
   - Edit Site Key di Google reCAPTCHA Admin
   - Tambahkan domain baru
   - Save (tidak perlu membuat Site Key baru)

4. **Format yang SALAH:**
   - ❌ `http://localhost` (jangan pakai http://)
   - ❌ `https://villaagency.com` (jangan pakai https://)
   - ❌ `localhost:8000` (jangan pakai port)
   - ❌ `villaagency.com/contact` (jangan pakai path)
   - ❌ `www.villaagency.com/admin` (jangan pakai path)

5. **Format yang BENAR:**
   - ✅ `localhost`
   - ✅ `villaagency.com`
   - ✅ `www.villaagency.com`
   - ✅ `staging.villaagency.com`

---

#### **E. Contoh Setup Domain Lengkap**

**Skenario 1: Project Pribadi/Development (BELUM HOSTING) - RECOMMENDED UNTUK ANDA**
```
localhost
127.0.0.1
```
✅ **Ini yang Anda butuhkan untuk project pribadi!**

**Skenario 2: Development + Production (jika sudah hosting)**
```
localhost
127.0.0.1
villaagency.com
www.villaagency.com
```

**Skenario 3: Development dengan localhost saja**
```
localhost
```
*(Hanya jika Anda yakin tidak akan menggunakan 127.0.0.1)*

**Skenario 3: Production saja (jika sudah tidak development)**
```
villaagency.com
www.villaagency.com
```

**Skenario 4: Development + Staging + Production**
```
localhost
127.0.0.1
staging.villaagency.com
villaagency.com
www.villaagency.com
```

---

#### **F. FAQ tentang localhost dan 127.0.0.1**

**Q: Apakah perlu menambahkan localhost DAN 127.0.0.1?**
A: **Ya, disarankan!** Meskipun mereka sama secara teknis, Google reCAPTCHA memperlakukan mereka sebagai domain terpisah. Untuk memastikan semua variasi URL bekerja, tambahkan keduanya.

**Q: Apakah cukup hanya localhost saja?**
A: Jika Anda **hanya** menggunakan `http://localhost` dan tidak pernah menggunakan `http://127.0.0.1`, maka cukup `localhost` saja. Tapi untuk amannya, tambahkan keduanya.

**Q: Apakah localhost otomatis mencakup 127.0.0.1?**
A: **Tidak.** Google reCAPTCHA tidak otomatis mengenali 127.0.0.1 jika hanya localhost yang ditambahkan. Anda perlu menambahkan keduanya secara eksplisit.

**Q: Bagaimana jika saya lupa menambahkan salah satunya?**
A: Jika Anda mengakses website dengan URL yang tidak terdaftar (misal: hanya tambah `localhost` tapi akses via `127.0.0.1`), reCAPTCHA akan menampilkan error. Solusinya: edit Site Key di Google reCAPTCHA Admin dan tambahkan domain yang kurang.

**Q: Apakah ada batasan jumlah domain?**
A: Tidak ada batasan ketat, tapi disarankan tidak lebih dari 10-15 domain per Site Key untuk kemudahan manajemen.

3. **Terima Terms of Service**
   - Centang checkbox untuk menyetujui Terms of Service

4. **Klik "Submit"**
   - Setelah submit, Anda akan mendapatkan 2 kunci:
     - **Site Key** (untuk frontend)
     - **Secret Key** (untuk backend - JANGAN BAGIKAN!)

---

### **STEP 2: Simpan Keys di Database (via Filament Admin Panel)**

1. **Login ke Admin Panel Filament**
   - Buka: `http://localhost/admin` (atau URL admin Anda)
   - Login dengan kredensial admin

2. **Buka Menu "Pengaturan Contact"**
   - Di sidebar, klik menu **"Pengaturan Contact"**
   - Jika belum ada data, klik **"Create"** untuk membuat record baru
   - Jika sudah ada, klik **"Edit"** pada record yang ada

3. **Isi Section "Google reCAPTCHA Settings"**
   - **reCAPTCHA Site Key**: Paste **Site Key** yang Anda dapatkan dari Google
   - **reCAPTCHA Secret Key**: Paste **Secret Key** yang Anda dapatkan dari Google
   - **Catatan**: Secret Key akan disembunyikan (password field) untuk keamanan

4. **Klik "Save"**
   - Data akan tersimpan di database

---

### **STEP 3: Verifikasi Implementasi di Frontend**

File yang sudah diimplementasikan: `backend/resources/views/contact.blade.php`

**Bagian yang sudah ada:**

1. **Script reCAPTCHA** (baris 279-282):
```php
@if(!empty($recaptchaSiteKey))
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endif
```

2. **Widget reCAPTCHA di Form** (baris 240-247):
```php
@if(!empty($recaptchaSiteKey))
<div class="col-lg-12">
  <fieldset style="margin-bottom: 25px;">
    <div class="g-recaptcha" data-sitekey="{{ $recaptchaSiteKey }}" style="margin-bottom: 10px;"></div>
    <span class="error-message" id="recaptcha-error" style="color: red; font-size: 12px; display: none;"></span>
  </fieldset>
</div>
@endif
```

3. **Validasi JavaScript** (baris 340-351):
```javascript
@if(!empty($recaptchaSiteKey))
const recaptchaResponse = grecaptcha.getResponse();
if (!recaptchaResponse) {
  const recaptchaError = document.getElementById('recaptcha-error');
  if (recaptchaError) {
    recaptchaError.textContent = 'Silakan verifikasi bahwa Anda bukan robot.';
    recaptchaError.style.display = 'block';
  }
  isValid = false;
}
@endif
```

**✅ Implementasi frontend sudah lengkap!**

---

### **STEP 4: Verifikasi Implementasi di Backend**

File yang sudah diimplementasikan: `backend/app/Http/Controllers/ContactController.php`

**Bagian yang sudah ada:**

1. **Mengambil Keys dari Database** (baris 47-49):
```php
$contactSetting = ContactSetting::first();
$recaptchaSiteKey = $contactSetting?->recaptcha_site_key;
$recaptchaSecretKey = $contactSetting?->recaptcha_secret_key;
```

2. **Validasi Form dengan reCAPTCHA** (baris 51-63):
```php
$validator = Validator::make($request->all(), [
    'name' => 'required|string|max:255',
    'email' => 'required|email|max:255',
    'subject' => 'nullable|string|max:255',
    'message' => 'required|string|max:5000',
    'g-recaptcha-response' => $recaptchaSiteKey && $recaptchaSecretKey ? 'required' : 'nullable',
], [
    'g-recaptcha-response.required' => 'Silakan verifikasi bahwa Anda bukan robot.',
]);
```

3. **Verifikasi reCAPTCHA dengan Google API** (baris 72-110):
```php
if ($recaptchaSiteKey && $recaptchaSecretKey) {
    $recaptchaResponse = $request->input('g-recaptcha-response');
    
    if (empty($recaptchaResponse)) {
        return back()
            ->withInput()
            ->with('error', 'Silakan verifikasi reCAPTCHA terlebih dahulu.');
    }

    try {
        $recaptchaVerify = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => $recaptchaSecretKey,
            'response' => $recaptchaResponse,
            'remoteip' => $request->ip(),
        ]);

        $recaptchaData = $recaptchaVerify->json();

        if (!isset($recaptchaData['success']) || !$recaptchaData['success']) {
            Log::warning('reCAPTCHA verification failed', [
                'errors' => $recaptchaData['error-codes'] ?? [],
                'ip' => $request->ip(),
            ]);
            
            return back()
                ->withInput()
                ->with('error', 'Verifikasi reCAPTCHA gagal. Silakan coba lagi.');
        }
    } catch (\Exception $e) {
        Log::error('reCAPTCHA verification error', [
            'error' => $e->getMessage(),
        ]);
        
        return back()
            ->withInput()
            ->with('error', 'Terjadi kesalahan saat verifikasi reCAPTCHA. Silakan coba lagi.');
    }
}
```

**✅ Implementasi backend sudah lengkap!**

---

### **STEP 5: Testing**

1. **Buka Halaman Contact**
   - Kunjungi: `http://localhost/contact` (atau URL contact Anda)
   - Pastikan form contact muncul

2. **Verifikasi Widget reCAPTCHA Muncul**
   - Scroll ke bawah form
   - Pastikan widget reCAPTCHA "I'm not a robot" muncul sebelum tombol "Send Message"
   - **Catatan**: Widget hanya muncul jika Site Key sudah diisi di admin panel

3. **Test Submit Form TANPA reCAPTCHA**
   - Isi semua field form
   - Jangan centang reCAPTCHA
   - Klik "Send Message"
   - **Hasil yang diharapkan**: Error message muncul "Silakan verifikasi bahwa Anda bukan robot."

4. **Test Submit Form DENGAN reCAPTCHA**
   - Isi semua field form
   - Centang reCAPTCHA checkbox
   - Tunggu sampai muncul centang hijau
   - Klik "Send Message"
   - **Hasil yang diharapkan**: Pesan berhasil terkirim

5. **Test di Production** *(SKIP jika belum hosting)*
   - Pastikan domain production sudah ditambahkan di Google reCAPTCHA Admin
   - Test form di production
   - Pastikan reCAPTCHA berfungsi dengan baik

**💡 Untuk Project Pribadi:**
- Step 5 bisa di-skip karena belum hosting
- Fokus pada testing di localhost saja

---

## 🔧 Troubleshooting

### **Problem 1: Widget reCAPTCHA Tidak Muncul**

**Penyebab:**
- Site Key belum diisi di admin panel
- Site Key salah/typo
- Domain tidak sesuai dengan yang didaftarkan di Google reCAPTCHA

**Solusi:**
1. Cek di admin panel Filament → Menu "Pengaturan Contact" → Pastikan Site Key sudah diisi
2. Cek domain di Google reCAPTCHA Admin → Pastikan domain sesuai (localhost untuk dev, domain.com untuk production)
3. Clear cache browser (Ctrl+F5 atau Cmd+Shift+R)

---

### **Problem 2: Error "reCAPTCHA verification failed"**

**Penyebab:**
- Secret Key salah/typo
- Secret Key tidak sesuai dengan Site Key
- Network issue saat verifikasi ke Google API

**Solusi:**
1. Cek Secret Key di admin panel → Pastikan tidak ada spasi di awal/akhir
2. Pastikan Secret Key sesuai dengan Site Key (dari pasangan yang sama di Google reCAPTCHA)
3. Cek log Laravel: `storage/logs/laravel.log` untuk detail error
4. Pastikan koneksi internet stabil

---

### **Problem 3: reCAPTCHA Selalu Gagal di Production** *(SKIP jika belum hosting)*

**Penyebab:**
- Domain production belum ditambahkan di Google reCAPTCHA Admin

**Solusi:**
1. Login ke Google reCAPTCHA Admin: https://www.google.com/recaptcha/admin
2. Edit site reCAPTCHA Anda
3. Tambahkan domain production (contoh: `yourdomain.com`, `www.yourdomain.com`)
4. Save perubahan
5. Tunggu beberapa menit untuk propagasi
6. Test lagi

**💡 Untuk Project Pribadi:**
- Problem ini tidak relevan jika belum hosting
- Fokus pada problem 1 dan 2 saja

---

### **Problem 4: reCAPTCHA Tidak Muncul di Localhost**

**Penyebab:**
- Domain `localhost` belum ditambahkan di Google reCAPTCHA Admin

**Solusi:**
1. Login ke Google reCAPTCHA Admin
2. Edit site reCAPTCHA Anda
3. Tambahkan domain: `localhost`
4. Save perubahan
5. Refresh halaman contact

---

## 📚 Informasi Tambahan

### **Jenis reCAPTCHA yang Didukung**

Aplikasi ini menggunakan **reCAPTCHA v2 "I'm not a robot" Checkbox** karena:
- ✅ Mudah digunakan user
- ✅ Tidak mengganggu UX
- ✅ Cukup efektif untuk mencegah spam
- ✅ Gratis untuk penggunaan normal

### **Alternatif: reCAPTCHA v3**

Jika ingin menggunakan reCAPTCHA v3 (invisible, berbasis score), perlu modifikasi kode karena:
- v3 tidak menggunakan checkbox
- v3 menggunakan score (0.0 - 1.0)
- v3 memerlukan implementasi yang berbeda

**Catatan**: Implementasi saat ini menggunakan v2, yang lebih mudah dan user-friendly.

---

## ✅ Checklist Setup

### **Checklist untuk Project Pribadi (Belum Hosting):**

- [ ] Daftar di Google reCAPTCHA Admin
- [ ] Dapatkan Site Key dan Secret Key
- [ ] Tambahkan domain: `localhost` dan `127.0.0.1` di Google reCAPTCHA
- [ ] Simpan keys di admin panel Filament (Menu: Pengaturan Contact)
- [ ] Test form contact di development (localhost)
- [ ] Verifikasi email terkirim dengan benar setelah submit form
- [ ] ✅ **Selesai!** (Untuk project pribadi, ini sudah cukup)

### **Checklist Tambahan (Jika Nanti Mau Hosting):**

- [ ] Tambahkan domain production di Google reCAPTCHA Admin
- [ ] Test form contact di production
- [ ] Verifikasi reCAPTCHA bekerja di production

---

## 🎉 Selesai!

Setelah semua step di atas selesai, reCAPTCHA sudah aktif dan melindungi form contact dari spam. 

**Tips:**
- Simpan Site Key dan Secret Key di tempat aman
- Jangan bagikan Secret Key ke publik
- Monitor log Laravel jika ada masalah
- Test secara berkala untuk memastikan reCAPTCHA berfungsi

---

**Dibuat untuk: Villa Agency Project**  
**Tanggal: 2024**  
**Versi: 1.0**

