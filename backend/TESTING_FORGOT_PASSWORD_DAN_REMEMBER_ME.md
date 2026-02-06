# Testing Forgot Password dan Remember Me

## Fitur yang Diimplementasikan

### 1. ✅ Remember Me (Ingat Saya)
- Checkbox "Ingat saya" di halaman login
- Session tetap aktif meskipun browser ditutup
- Token disimpan di cookie browser

### 2. ✅ Forgot Password (Lupa Password)
- Form request link reset password
- Email berisi link reset password dengan token
- Token valid selama 60 menit
- Form reset password dengan validasi

### 3. ✅ Token Security
- CSRF token untuk semua form
- Password reset token dengan hash
- Token expired setelah 60 menit
- Token dihapus setelah password berhasil direset

---

## Cara Testing

### Test 1: Remember Me (Ingat Saya)

#### Langkah Testing:
1. **Buka halaman login:** `http://localhost/login`
2. **Isi form login:**
   - Email: `admin@example.com` (atau email user yang valid)
   - Password: `password` (atau password yang valid)
   - ✅ **Centang checkbox "Ingat saya"**
3. **Klik tombol "Masuk"**
4. **Setelah login berhasil:**
   - Tutup browser sepenuhnya
   - Buka browser lagi
   - Buka halaman: `http://localhost/`
5. **Expected Result:**
   - ✅ User masih login (tidak perlu login lagi)
   - ✅ Session tetap aktif
   - ✅ Cookie `remember_web_*` ada di browser

#### Cara Cek Cookie:
1. Buka Browser DevTools (F12)
2. Tab **Application** → **Cookies** → `http://localhost`
3. Cari cookie dengan nama `remember_web_*` atau `laravel_session`
4. Cookie harus ada dan masih valid

---

### Test 2: Forgot Password - Request Link

#### Langkah Testing:
1. **Buka halaman login:** `http://localhost/login`
2. **Klik link "Lupa password?"** (di bawah checkbox "Ingat saya")
3. **Atau buka langsung:** `http://localhost/forgot-password`
4. **Isi form:**
   - Email: `admin@example.com` (email yang terdaftar)
5. **Klik tombol "Kirim Link Reset Password"**
6. **Expected Result:**
   - ✅ Pesan sukses muncul: "Link reset password telah dikirim ke email Anda"
   - ✅ Email masuk ke inbox (cek spam folder juga)
   - ✅ Email berisi link reset password

#### Cek Email:
1. Buka inbox email yang digunakan
2. Cari email dengan subject: **"Reset Password - Villa Agency"**
3. Email harus berisi:
   - Greeting dengan nama user
   - Link "Reset Password" (button)
   - Informasi token expired dalam 60 menit
   - Warning jika tidak meminta reset password

---

### Test 3: Forgot Password - Invalid Email

#### Langkah Testing:
1. **Buka halaman:** `http://localhost/forgot-password`
2. **Isi form dengan email yang tidak terdaftar:**
   - Email: `tidakada@example.com`
3. **Klik tombol "Kirim Link Reset Password"**
4. **Expected Result:**
   - ✅ Error message muncul: "Email tidak terdaftar di sistem"
   - ✅ Form tidak submit
   - ✅ Email tidak terkirim

---

### Test 4: Reset Password - Valid Token

#### Langkah Testing:
1. **Request link reset password** (Test 2)
2. **Buka email** dan klik link "Reset Password"
3. **Atau copy URL** dari email dan buka di browser
4. **Form reset password muncul:**
   - Email sudah terisi (hidden)
   - Token sudah terisi (hidden)
   - Field "Password Baru"
   - Field "Konfirmasi Password"
5. **Isi form:**
   - Password Baru: `newpassword123`
   - Konfirmasi Password: `newpassword123`
6. **Klik tombol "Reset Password"**
7. **Expected Result:**
   - ✅ Redirect ke halaman login
   - ✅ Pesan sukses: "Password berhasil direset! Silakan login dengan password baru Anda"
   - ✅ Token dihapus dari database
   - ✅ Password user berhasil diubah

#### Verifikasi:
1. **Coba login dengan password lama:**
   - Email: `admin@example.com`
   - Password: `password` (password lama)
   - ✅ **Harus gagal** (password salah)

2. **Coba login dengan password baru:**
   - Email: `admin@example.com`
   - Password: `newpassword123` (password baru)
   - ✅ **Harus berhasil** (login sukses)

---

### Test 5: Reset Password - Invalid Token

#### Langkah Testing:
1. **Request link reset password** (Test 2)
2. **Copy URL** dari email
3. **Ubah token di URL** menjadi token yang salah
   - Contoh: `http://localhost/reset-password/INVALID_TOKEN?email=admin@example.com`
4. **Buka URL yang sudah diubah**
5. **Expected Result:**
   - ✅ Redirect ke halaman forgot password
   - ✅ Error message: "Link reset password tidak valid atau sudah kedaluwarsa"
   - ✅ Form reset password tidak muncul

---

### Test 6: Reset Password - Expired Token

#### Langkah Testing:
1. **Request link reset password** (Test 2)
2. **Tunggu lebih dari 60 menit** (atau ubah waktu di database untuk testing)
3. **Buka link reset password dari email**
4. **Expected Result:**
   - ✅ Redirect ke halaman forgot password
   - ✅ Error message: "Link reset password sudah kedaluwarsa. Silakan request link baru"
   - ✅ Token dihapus dari database

#### Cara Simulasi Expired Token (Untuk Testing):
1. Buka database: `password_reset_tokens`
2. Cari record dengan email yang digunakan
3. Ubah `created_at` menjadi waktu lebih dari 60 menit yang lalu
4. Coba buka link reset password
5. Token harus expired

---

### Test 7: Reset Password - Password Tidak Cocok

#### Langkah Testing:
1. **Buka link reset password** dari email (Test 2)
2. **Isi form:**
   - Password Baru: `newpassword123`
   - Konfirmasi Password: `differentpassword` (tidak cocok)
3. **Klik tombol "Reset Password"**
4. **Expected Result:**
   - ✅ Error message: "Konfirmasi password tidak cocok"
   - ✅ Form tidak submit
   - ✅ Password tidak berubah

---

### Test 8: Reset Password - Password Terlalu Pendek

#### Langkah Testing:
1. **Buka link reset password** dari email (Test 2)
2. **Isi form:**
   - Password Baru: `123` (kurang dari 8 karakter)
   - Konfirmasi Password: `123`
3. **Klik tombol "Reset Password"**
4. **Expected Result:**
   - ✅ Error message: "Password minimal 8 karakter"
   - ✅ Form tidak submit
   - ✅ Password tidak berubah

---

### Test 9: CSRF Token Protection

#### Langkah Testing:
1. **Buka halaman login:** `http://localhost/login`
2. **Buka Browser DevTools (F12)** → Tab **Network**
3. **Isi form login** dan submit
4. **Cek request di Network tab:**
   - Request method: `POST`
   - Request headers: `X-CSRF-TOKEN` ada
   - Request body: `_token` ada
5. **Expected Result:**
   - ✅ CSRF token ada di setiap form
   - ✅ Token berbeda setiap request
   - ✅ Token valid untuk session

#### Test CSRF Attack:
1. **Buka halaman login** di browser A
2. **Copy CSRF token** dari form
3. **Buka halaman login** di browser B (atau incognito)
4. **Coba submit form dengan token dari browser A**
5. **Expected Result:**
   - ✅ Error: "419 Page Expired" atau "CSRF token mismatch"
   - ✅ Form tidak submit
   - ✅ User tidak login

---

### Test 10: Password Reset Token Security

#### Langkah Testing:
1. **Request link reset password** (Test 2)
2. **Buka database:** `password_reset_tokens`
3. **Cek record:**
   - `email`: Email user
   - `token`: Hash token (bukan plain text)
   - `created_at`: Waktu request
4. **Expected Result:**
   - ✅ Token di-hash dengan `Hash::make()`
   - ✅ Token tidak bisa dibaca langsung
   - ✅ Token di-verify dengan `Hash::check()`

#### Test Token Reuse:
1. **Request link reset password** (Test 2)
2. **Buka link reset password** dan reset password berhasil
3. **Coba buka link yang sama lagi**
4. **Expected Result:**
   - ✅ Error: "Link reset password tidak valid atau sudah kedaluwarsa"
   - ✅ Token sudah dihapus dari database setelah reset berhasil

---

## Checklist Testing

Gunakan checklist ini untuk memastikan semua fitur sudah diuji:

### Remember Me
- [ ] Checkbox "Ingat saya" muncul di halaman login
- [ ] User tetap login setelah browser ditutup dan dibuka lagi
- [ ] Cookie `remember_web_*` ada di browser
- [ ] Session tetap aktif meskipun browser ditutup

### Forgot Password
- [ ] Link "Lupa password?" muncul di halaman login
- [ ] Form forgot password bisa diakses
- [ ] Email reset password terkirim
- [ ] Email berisi link reset password yang valid
- [ ] Error message muncul untuk email tidak terdaftar

### Reset Password
- [ ] Form reset password muncul dari link email
- [ ] Password berhasil direset
- [ ] Login dengan password baru berhasil
- [ ] Login dengan password lama gagal
- [ ] Error message muncul untuk token invalid
- [ ] Error message muncul untuk token expired
- [ ] Error message muncul untuk password tidak cocok
- [ ] Error message muncul untuk password terlalu pendek
- [ ] Token dihapus setelah reset berhasil

### Token Security
- [ ] CSRF token ada di semua form
- [ ] CSRF token berbeda setiap request
- [ ] CSRF attack ditolak (419 error)
- [ ] Password reset token di-hash di database
- [ ] Token tidak bisa digunakan dua kali
- [ ] Token expired setelah 60 menit

---

## Troubleshooting

### Problem: Email tidak terkirim
**Solusi:**
1. Cek konfigurasi SMTP di file `.env`
2. Cek log Laravel: `storage/logs/laravel.log`
3. Cek spam folder di email
4. Pastikan `MAIL_MAILER=smtp` di `.env`
5. Pastikan `MAIL_USERNAME` dan `MAIL_PASSWORD` benar

### Problem: Token tidak valid
**Solusi:**
1. Pastikan token tidak expired (max 60 menit)
2. Pastikan email di URL sama dengan email di database
3. Cek database `password_reset_tokens` apakah token ada
4. Pastikan token belum digunakan (sudah dihapus setelah reset)

### Problem: Remember me tidak bekerja
**Solusi:**
1. Cek cookie di browser (DevTools → Application → Cookies)
2. Pastikan checkbox "Ingat saya" dicentang saat login
3. Cek session di database `sessions` table
4. Pastikan `remember_token` ada di table `users`

### Problem: CSRF token error
**Solusi:**
1. Pastikan `@csrf` ada di semua form
2. Clear cache: `php artisan cache:clear`
3. Clear session: `php artisan session:clear`
4. Pastikan `APP_KEY` sudah di-generate: `php artisan key:generate`

---

## Catatan Penting

1. **Token Expired:** Token reset password hanya valid selama **60 menit**
2. **Token One-Time:** Token hanya bisa digunakan **sekali** (dihapus setelah reset)
3. **Remember Me:** Cookie valid selama **2 minggu** (default Laravel)
4. **CSRF Protection:** Semua form harus memiliki `@csrf` token
5. **Email Required:** Pastikan SMTP sudah dikonfigurasi untuk mengirim email

---

## File yang Terlibat

### Controller
- `backend/app/Http/Controllers/AuthController.php`
  - `showForgotPasswordForm()` - Tampilkan form forgot password
  - `sendResetLinkEmail()` - Kirim email reset password
  - `showResetPasswordForm()` - Tampilkan form reset password
  - `resetPassword()` - Proses reset password
  - `login()` - Handle login dengan remember me

### Notification
- `backend/app/Notifications/ResetPasswordNotification.php`
  - Email template untuk reset password

### Views
- `backend/resources/views/auth/login.blade.php` - Halaman login dengan remember me
- `backend/resources/views/auth/forgot-password.blade.php` - Form forgot password
- `backend/resources/views/auth/reset-password.blade.php` - Form reset password

### Routes
- `backend/routes/web.php`
  - `GET /forgot-password` - Form forgot password
  - `POST /forgot-password` - Kirim email reset password
  - `GET /reset-password/{token}` - Form reset password
  - `POST /reset-password` - Proses reset password

### Database
- `password_reset_tokens` - Menyimpan token reset password
- `users` - Menyimpan `remember_token` untuk remember me
- `sessions` - Menyimpan session user

---

## Testing dengan Command Line

### Cek Token di Database:
```bash
cd backend
php artisan tinker
```

```php
// Cek password reset tokens
DB::table('password_reset_tokens')->get();

// Cek remember tokens
User::select('email', 'remember_token')->get();

// Hapus token untuk testing
DB::table('password_reset_tokens')->where('email', 'admin@example.com')->delete();
```

### Test Email Sending:
```bash
cd backend
php artisan tinker
```

```php
// Test kirim email reset password
$user = User::where('email', 'admin@example.com')->first();
$token = Str::random(64);
$user->notify(new \App\Notifications\ResetPasswordNotification($token));
```

---

## Kesimpulan

Semua fitur sudah diimplementasikan dan siap untuk testing:
- ✅ Remember Me (Ingat Saya)
- ✅ Forgot Password (Lupa Password)
- ✅ Reset Password dengan Token
- ✅ CSRF Token Protection
- ✅ Password Reset Token Security

Pastikan untuk menguji semua test case di atas sebelum deploy ke production!

