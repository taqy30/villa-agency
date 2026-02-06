# 📧 Panduan Lengkap: Setup Gmail + Laravel Sendmail Notification

Panduan step-by-step lengkap untuk setup Gmail (POP3/IMAP & SMTP) dan konfigurasi Laravel sendmail notification agar email dari form contact bisa terkirim ke Gmail.

---

## 🎯 Tujuan
Mengirim email dari form contact ke Gmail menggunakan Laravel Notification dengan sendmail yang terhubung ke Gmail SMTP.

---

## ⚠️ PENTING: POP3/IMAP vs SMTP

**POP3/IMAP:**
- Untuk **menerima email** (incoming)
- Tidak diperlukan untuk mengirim email dari Laravel
- Bisa diaktifkan jika ingin menerima email di aplikasi email client

**SMTP:**
- Untuk **mengirim email** (outgoing)
- **WAJIB** untuk mengirim email dari Laravel
- Ini yang akan kita setup di sendmail.ini

**Untuk Laravel sendmail notification:**
- ✅ Perlu: **SMTP** (untuk mengirim)
- ❌ Tidak perlu: POP3/IMAP (kecuali ingin menerima email)

---

## 📝 Step-by-Step Setup Lengkap

### **STEP 1: Aktifkan 2-Step Verification di Gmail (WAJIB!)**

**⚠️ PENTING:** Gmail memerlukan 2-Step Verification untuk membuat App Password!

1. **Buka Google Account Settings**
   - Kunjungi: https://myaccount.google.com/
   - Login dengan akun Gmail Anda

2. **Aktifkan 2-Step Verification**
   - Klik menu **"Security"** (Keamanan)
   - Scroll ke bagian **"How you sign in to Google"**
   - Klik **"2-Step Verification"**
   - Ikuti langkah-langkah untuk mengaktifkan 2-Step Verification
   - **Catatan**: Ini WAJIB untuk bisa membuat App Password

---

### **STEP 2: Buat Gmail App Password**

1. **Buka halaman App Passwords**
   - Kunjungi: https://myaccount.google.com/apppasswords
   - Atau: Google Account → Security → 2-Step Verification → App Passwords

2. **Buat App Password Baru**
   - Di bagian **"Select app"**: Pilih **"Mail"**
   - Di bagian **"Select device"**: Pilih **"Other (Custom name)"**
   - Ketik nama: **"Laravel Sendmail"** (atau nama lain)
   - Klik **"Generate"**

3. **Salin App Password**
   - Google akan menampilkan **16 karakter password** (tanpa spasi)
   - **Contoh**: `abcd efgh ijkl mnop`
   - **Salin password ini** (tanpa spasi): `abcdefghijklmnop`
   - **⚠️ PENTING**: Password ini hanya muncul sekali! Simpan dengan aman.

---

### **STEP 3: Aktifkan POP3/IMAP di Gmail (OPSIONAL - Hanya jika Ingin Menerima Email)**

**Catatan:** POP3/IMAP tidak diperlukan untuk mengirim email, tapi bisa diaktifkan jika ingin menerima email di aplikasi email client.

1. **Buka Gmail Settings**
   - Buka Gmail: https://mail.google.com/
   - Klik ikon **Settings** (⚙️) di kanan atas
   - Klik **"See all settings"**

2. **Buka Tab "Forwarding and POP/IMAP"**
   - Scroll ke tab **"Forwarding and POP/IMAP"**
   - Di bagian **"POP Download"**:
     - Pilih **"Enable POP for all mail"** atau **"Enable POP for mail that arrives from now on"**
   - Di bagian **"IMAP Access"**:
     - Pilih **"Enable IMAP"**
   - Klik **"Save Changes"**

3. **Catat POP3/IMAP Settings (Untuk Referensi)**
   - **POP3 Server**: `pop.gmail.com`
   - **POP3 Port**: `995` (SSL) atau `110` (TLS)
   - **IMAP Server**: `imap.gmail.com`
   - **IMAP Port**: `993` (SSL) atau `143` (TLS)
   - **Username**: Email Gmail Anda (contoh: `taqy@gmail.com`)
   - **Password**: App Password yang Anda buat di Step 2

**⚠️ Catatan:**
- POP3/IMAP hanya untuk **menerima email**
- **Tidak diperlukan** untuk mengirim email dari Laravel
- Bisa di-skip jika hanya ingin mengirim email

---

### **STEP 4: Catat Gmail SMTP Settings (WAJIB untuk Mengirim Email)**

**Ini yang akan kita gunakan di sendmail.ini:**

- **SMTP Server**: `smtp.gmail.com`
- **SMTP Port**: `587` (TLS - Recommended) atau `465` (SSL)
- **Encryption**: `TLS` (untuk port 587) atau `SSL` (untuk port 465)
- **Username**: Email Gmail Anda (contoh: `taqy@gmail.com`)
- **Password**: App Password yang Anda buat di Step 2 (16 karakter)

**Contoh:**
```
SMTP Server: smtp.gmail.com
SMTP Port: 587
Encryption: TLS
Username: taqy@gmail.com
Password: abcdefghijklmnop (App Password)
```

---

### **STEP 5: Verifikasi Laravel Notification Sudah Terinstall**

**Laravel Notification sudah built-in di Laravel Framework, tidak perlu install package terpisah!**

1. **Cek apakah Laravel Notification tersedia:**
   ```bash
   cd backend
   php artisan list | grep notification
   ```

2. **Verifikasi file Notification sudah ada:**
   - File: `backend/app/Notifications/ContactFormNotification.php`
   - File ini sudah dibuat sebelumnya

3. **Jika belum ada, buat dengan artisan:**
   ```bash
   php artisan make:notification ContactFormNotification
   ```
   (Tapi seharusnya sudah ada)

---

### **STEP 6: Konfigurasi Sendmail.ini (Windows - XAMPP)**

**Ini adalah langkah PENTING!** Sendmail akan menggunakan konfigurasi ini untuk terhubung ke Gmail SMTP.

1. **Buka file sendmail.ini** di: `C:\xampp\sendmail\sendmail.ini`

2. **Update konfigurasi untuk Gmail SMTP:**

```ini
[sendmail]

; For Win32 only.
smtp_server=smtp.gmail.com
smtp_port=587
auth_username=your-email@gmail.com
auth_password=your-app-password-16-characters
force_sender=your-email@gmail.com
```

**Penjelasan:**
- `smtp_server=smtp.gmail.com` → Server SMTP Gmail
- `smtp_port=587` → Port untuk TLS (bisa juga 465 untuk SSL)
- `auth_username` → Email Gmail Anda (contoh: `taqy@gmail.com`)
- `auth_password` → **App Password** Gmail yang Anda buat di Step 2 (16 karakter, tanpa spasi!)
- `force_sender` → Email pengirim (sama dengan auth_username)

**Contoh lengkap:**
```ini
[sendmail]

; For Win32 only.
smtp_server=smtp.gmail.com
smtp_port=587
auth_username=taqy@gmail.com
auth_password=abcdefghijklmnop
force_sender=taqy@gmail.com
```

**⚠️ PENTING:**
- `auth_password` **HARUS** menggunakan **App Password** Gmail, bukan password Gmail biasa!
- App Password adalah 16 karakter (tanpa spasi)
- Jika menggunakan port 465, ubah menjadi:
  ```ini
  smtp_port=465
  ```
  (Tapi port 587 dengan TLS lebih direkomendasikan)

3. **Simpan file `sendmail.ini`**

4. **Restart Apache di XAMPP** (PENTING!)
   - Stop Apache di XAMPP Control Panel
   - Start Apache lagi
   - Ini diperlukan agar konfigurasi sendmail.ini terbaca dengan benar

---

### **STEP 7: Konfigurasi File .env Laravel**

1. **Buka file `.env`** di folder `backend/`

2. **Update konfigurasi email untuk sendmail:**

```env
# Mail Configuration - Sendmail dengan Gmail
MAIL_MAILER=sendmail
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
MAIL_SENDMAIL_PATH=C:\xampp\sendmail\sendmail.exe
```

**Contoh lengkap:**
```env
MAIL_MAILER=sendmail
MAIL_FROM_ADDRESS=taqy@gmail.com
MAIL_FROM_NAME="Villa Agency"
MAIL_SENDMAIL_PATH=C:\xampp\sendmail\sendmail.exe
```

**Penjelasan:**
- `MAIL_MAILER=sendmail` → Menggunakan sendmail (bukan SMTP langsung)
- `MAIL_FROM_ADDRESS` → Email Gmail pengirim (sama dengan yang di sendmail.ini)
- `MAIL_FROM_NAME` → Nama pengirim
- `MAIL_SENDMAIL_PATH` → Path ke sendmail executable (XAMPP)

**⚠️ Catatan untuk Linux/Mac:**
```env
MAIL_MAILER=sendmail
MAIL_FROM_ADDRESS=taqy@gmail.com
MAIL_FROM_NAME="Villa Agency"
MAIL_SENDMAIL_PATH=/usr/sbin/sendmail
```

3. **Simpan file `.env`**

---

### **STEP 8: Set Email Recipient di Admin Panel Filament**

1. **Login ke Filament Admin Panel**
   - Buka: `http://localhost/admin` (atau URL admin Anda)
   - Login dengan kredensial admin

2. **Buka Menu "Pengaturan Contact"**
   - Di sidebar, klik menu **"Pengaturan Contact"**
   - Jika belum ada data, klik **"Create"**
   - Jika sudah ada, klik **"Edit"**

3. **Isi Email Recipient**
   - Di bagian **"Contact Information"**
   - Isi field **"Email Recipient (Untuk Form)"**
   - Masukkan email Gmail yang akan menerima pesan dari form
   - **Contoh**: `taqy@gmail.com` (bisa sama atau berbeda dengan MAIL_FROM_ADDRESS)

4. **Kosongkan Formspree Endpoint (Opsional)**
   - Jika Anda tidak ingin menggunakan Formspree, **kosongkan** field **"Formspree Endpoint"**

5. **Klik "Save"**

---

### **STEP 9: Clear Config Cache & Test**

1. **Clear Config Cache (PENTING!)**
   - Buka terminal/command prompt
   - Masuk ke folder `backend/`
   - Jalankan perintah:
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

2. **Buka Halaman Contact**
   - Kunjungi: `http://localhost/contact` (atau URL contact Anda)

3. **Isi Form Contact**
   - Nama: Test User
   - Email: test@example.com
   - Subject: Test Email
   - Message: Ini adalah test email dari form contact
   - Centang reCAPTCHA (jika sudah setup)
   - Klik **"Send Message"**

4. **Cek Email Gmail**
   - Buka inbox Gmail yang Anda set sebagai **Email Recipient**
   - Cek folder **"Inbox"** atau **"Spam"** (kadang masuk spam di awal)
   - Email seharusnya sudah masuk!

---

## 🔧 Troubleshooting

### **Problem 1: Error "Authentication failed" di sendmail.ini**

**Penyebab:**
- Menggunakan password Gmail biasa (bukan App Password)
- App Password salah
- 2-Step Verification belum diaktifkan

**Solusi:**
1. Pastikan 2-Step Verification sudah aktif di Gmail
2. Buat App Password baru di: https://myaccount.google.com/apppasswords
3. Salin App Password (16 karakter, tanpa spasi)
4. Update `auth_password` di file `sendmail.ini`
5. Restart Apache di XAMPP

---

### **Problem 2: Error "Connection timeout" atau "Could not connect to host"**

**Penyebab:**
- Koneksi internet bermasalah
- Firewall memblokir port 587
- SMTP server salah

**Solusi:**
1. Pastikan `smtp_server=smtp.gmail.com` (benar)
2. Pastikan `smtp_port=587` (untuk TLS) atau `465` (untuk SSL)
3. Cek koneksi internet
4. Coba gunakan port alternatif:
   ```ini
   smtp_port=465
   ```

---

### **Problem 3: Email Tidak Terkirim (Tidak Ada Error)**

**Penyebab:**
- Config cache belum di-clear
- Email masuk spam
- Sendmail tidak berjalan dengan benar
- Apache belum di-restart setelah edit sendmail.ini

**Solusi:**
1. **Restart Apache di XAMPP** (PENTING!)
2. Clear config cache:
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```
3. Cek folder Spam di Gmail
4. Cek log Laravel: `storage/logs/laravel.log`

---

### **Problem 4: Error "sendmail: command not found"**

**Penyebab:**
- Sendmail belum terinstall
- Path sendmail salah di `.env`

**Solusi:**
1. Pastikan XAMPP sudah terinstall lengkap
2. Cek apakah file `C:\xampp\sendmail\sendmail.exe` ada
3. Update `MAIL_SENDMAIL_PATH` di `.env` sesuai path yang benar

---

## 📊 Ringkasan Konfigurasi

### **Gmail Settings:**
```
SMTP Server: smtp.gmail.com
SMTP Port: 587 (TLS) atau 465 (SSL)
Username: your-email@gmail.com
Password: App Password (16 karakter)
```

### **sendmail.ini (C:\xampp\sendmail\sendmail.ini):**
```ini
smtp_server=smtp.gmail.com
smtp_port=587
auth_username=your-email@gmail.com
auth_password=your-app-password
force_sender=your-email@gmail.com
```

### **.env Laravel:**
```env
MAIL_MAILER=sendmail
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Villa Agency"
MAIL_SENDMAIL_PATH=C:\xampp\sendmail\sendmail.exe
```

---

## ✅ Checklist Setup Lengkap

- [ ] Aktifkan 2-Step Verification di Gmail
- [ ] Buat Gmail App Password (16 karakter)
- [ ] Aktifkan POP3/IMAP di Gmail (opsional - hanya jika ingin menerima email)
- [ ] Catat Gmail SMTP Settings
- [ ] Verifikasi Laravel Notification sudah tersedia
- [ ] Update file `sendmail.ini` dengan konfigurasi Gmail SMTP
- [ ] Set App Password di `sendmail.ini` (auth_password)
- [ ] Restart Apache di XAMPP
- [ ] Update file `.env` dengan konfigurasi sendmail
- [ ] Set Email Recipient di admin panel Filament
- [ ] Clear config cache (`php artisan config:clear`)
- [ ] Test kirim email dari form contact
- [ ] Cek email di inbox Gmail (atau spam)
- [ ] Verifikasi email terkirim dengan benar

---

## 💡 Tips & Catatan Penting

### **1. POP3/IMAP vs SMTP**
- **POP3/IMAP**: Untuk menerima email (tidak diperlukan untuk mengirim)
- **SMTP**: Untuk mengirim email (WAJIB untuk Laravel sendmail)
- **Untuk Laravel sendmail notification**: Hanya perlu SMTP

### **2. App Password vs Password Biasa**
- **Password Gmail biasa**: Tidak bisa digunakan untuk aplikasi
- **App Password**: WAJIB untuk aplikasi (16 karakter)
- **Cara buat**: https://myaccount.google.com/apppasswords

### **3. Laravel Notification**
- ✅ Sudah built-in di Laravel Framework
- ✅ Tidak perlu install package terpisah
- ✅ File `ContactFormNotification.php` sudah dibuat

### **4. Sendmail dengan Gmail**
- Sendmail membaca konfigurasi dari `sendmail.ini`
- `sendmail.ini` terhubung ke Gmail SMTP
- Laravel hanya perlu tahu `MAIL_MAILER=sendmail`

---

## 🎉 Selesai!

Setelah semua step di atas selesai, form contact Anda akan mengirim email ke Gmail menggunakan Laravel Notification dengan sendmail.

**Cara Kerja:**
```
Laravel (MAIL_MAILER=sendmail)
    ↓
Sendmail (sendmail.exe)
    ↓
sendmail.ini (konfigurasi Gmail SMTP)
    ↓
Gmail SMTP (smtp.gmail.com:587)
    ↓
Email terkirim ke Gmail recipient
```

**Keuntungan:**
- ✅ Menggunakan Laravel Notification (modern)
- ✅ Tidak perlu konfigurasi SMTP di Laravel (hanya di sendmail.ini)
- ✅ Email terkirim via Gmail SMTP (aman dan terpercaya)
- ✅ Gratis (tidak perlu layanan pihak ketiga)

---

**Dibuat untuk: Villa Agency Project**  
**Tanggal: 2024**  
**Versi: 1.0**





























