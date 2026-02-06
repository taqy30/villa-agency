# 📧 Panduan Setup Email dengan Laravel Notification + Sendmail (Gmail)

Panduan lengkap untuk mengirim email dari form contact menggunakan Laravel Notification dengan sendmail yang terhubung ke Gmail SMTP.

---

## 🎯 Tujuan
Mengirim email dari form contact menggunakan Laravel Notification dengan sendmail yang menggunakan Gmail SMTP di belakang layar. Ini lebih sederhana karena tidak perlu konfigurasi SMTP di Laravel, cukup di sendmail.ini.

---

## ⚠️ PENTING: Cara Kerja Sendmail dengan Gmail

**Untuk Windows (XAMPP):**
- Laravel menggunakan `MAIL_MAILER=sendmail`
- Sendmail akan membaca konfigurasi dari `sendmail.ini`
- Sendmail.ini dikonfigurasi untuk menggunakan Gmail SMTP
- Jadi: Laravel → Sendmail → Gmail SMTP → Email terkirim

**Untuk Linux/Mac:**
- Sendmail menggunakan mail server lokal
- Untuk menggunakan Gmail, perlu konfigurasi sendmail yang lebih kompleks
- **Rekomendasi untuk Linux/Mac:** Gunakan SMTP langsung di Laravel (lebih mudah)

---

## 📝 Step-by-Step Setup

### **STEP 1: Install Sendmail (Jika Belum Terinstall)**

#### **Untuk Windows (XAMPP/WAMP):**

1. **XAMPP sudah include sendmail**
   - XAMPP biasanya sudah include sendmail di: `C:\xampp\sendmail\sendmail.exe`
   - Jika tidak ada, download XAMPP yang lengkap

2. **Untuk WAMP atau setup manual:**
   - Download sendmail untuk Windows
   - Extract ke folder (contoh: `C:\sendmail\`)

#### **Untuk Linux/Mac:**

1. **Install sendmail:**
   ```bash
   # Ubuntu/Debian
   sudo apt-get update
   sudo apt-get install sendmail

   # CentOS/RHEL
   sudo yum install sendmail

   # Mac (dengan Homebrew)
   brew install sendmail
   ```

2. **Start sendmail service:**
   ```bash
   # Ubuntu/Debian
   sudo systemctl start sendmail
   sudo systemctl enable sendmail

   # CentOS/RHEL
   sudo systemctl start sendmail
   sudo systemctl enable sendmail
   ```

---

### **STEP 2: Buat Gmail App Password (WAJIB!)**

**⚠️ PENTING:** 
- Sendmail dengan Gmail memerlukan App Password, bukan password biasa!
- **2-Step Verification = WAJIB** untuk membuat App Password
- Gmail tidak lagi mengizinkan "Less secure app access"
- **Tidak ada cara lain** untuk menggunakan Gmail tanpa 2-Step Verification

**Jika tidak ingin menggunakan 2-Step Verification:**
- Lihat panduan alternatif: `PANDUAN_SETUP_EMAIL_TANPA_2STEP.md`
- Alternatif: Mailtrap, Mailgun, SendGrid, Brevo (tidak perlu 2-Step Verification)

**Jika tetap ingin menggunakan Gmail:**

1. **Aktifkan 2-Step Verification di Gmail** (WAJIB!)
   - Kunjungi: https://myaccount.google.com/
   - Aktifkan 2-Step Verification (wajib)

2. **Buat App Password**
   - Kunjungi: https://myaccount.google.com/apppasswords
   - Pilih app: **"Mail"**
   - Pilih device: **"Other (Custom name)"**
   - Ketik: **"Laravel Sendmail"**
   - Klik **"Generate"**
   - **Salin 16 karakter password** (tanpa spasi)
   - **Contoh**: `abcd efgh ijkl mnop` → salin sebagai: `abcdefghijklmnop`

---

### **STEP 3: Konfigurasi File .env**

1. **Buka file `.env`** di folder `backend/`

2. **Update konfigurasi email untuk sendmail dengan Gmail:**

**Untuk Windows (XAMPP) - RECOMMENDED:**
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
- `MAIL_FROM_ADDRESS` → Email Gmail pengirim
- `MAIL_FROM_NAME` → Nama pengirim
- `MAIL_SENDMAIL_PATH` → Path ke sendmail executable (XAMPP)

**⚠️ Catatan untuk Linux/Mac:**
- Sendmail di Linux/Mac lebih kompleks untuk Gmail
- **Rekomendasi:** Gunakan SMTP langsung di Laravel (lihat alternatif di bawah)

3. **Simpan file `.env`**

---

### **STEP 4: Konfigurasi Sendmail.ini untuk Gmail (Windows - XAMPP)**

**Ini adalah langkah PENTING!** Sendmail akan menggunakan konfigurasi ini untuk terhubung ke Gmail SMTP.

1. **Buka file sendmail.ini** di: `C:\xampp\sendmail\sendmail.ini`

2. **Update konfigurasi untuk Gmail:**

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

4. **Restart Apache di XAMPP** (agar konfigurasi sendmail.ini terbaca)

---

### **STEP 5: Set Email Recipient di Admin Panel**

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
   - **Contoh**: `taqy@gmail.com`

4. **Kosongkan Formspree Endpoint (Opsional)**
   - Jika Anda tidak ingin menggunakan Formspree, **kosongkan** field **"Formspree Endpoint"**

5. **Klik "Save"**

---

### **STEP 6: Clear Config Cache & Test**

1. **Restart Apache di XAMPP** (PENTING!)
   - Stop Apache di XAMPP Control Panel
   - Start Apache lagi
   - Ini diperlukan agar sendmail.ini terbaca dengan benar

2. **Clear Config Cache (PENTING!)**
   - Buka terminal/command prompt
   - Masuk ke folder `backend/`
   - Jalankan perintah:
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

3. **Buka Halaman Contact**
   - Kunjungi: `http://localhost/contact` (atau URL contact Anda)

4. **Isi Form Contact**
   - Nama: Test User
   - Email: test@example.com
   - Subject: Test Email
   - Message: Ini adalah test email dari form contact
   - Centang reCAPTCHA (jika sudah setup)
   - Klik **"Send Message"**

5. **Cek Email Gmail**
   - Buka inbox Gmail yang Anda set sebagai **Email Recipient**
   - Cek folder **"Inbox"** atau **"Spam"** (kadang masuk spam di awal)
   - Email seharusnya sudah masuk!

---

## 🔧 Troubleshooting

### **Problem 1: Error "sendmail: command not found" atau "Could not execute sendmail"**

**Penyebab:**
- Sendmail belum terinstall
- Path sendmail salah di `.env`
- Sendmail tidak ada di path yang ditentukan

**Solusi:**

**Windows:**
1. Pastikan XAMPP sudah terinstall lengkap
2. Cek apakah file `C:\xampp\sendmail\sendmail.exe` ada
3. Jika tidak ada, install ulang XAMPP atau download sendmail untuk Windows
4. Update `MAIL_SENDMAIL_PATH` di `.env` sesuai path yang benar

**Linux/Mac:**
1. Install sendmail:
   ```bash
   # Ubuntu/Debian
   sudo apt-get install sendmail
   
   # CentOS/RHEL
   sudo yum install sendmail
   ```
2. Cek path sendmail:
   ```bash
   which sendmail
   # Biasanya: /usr/sbin/sendmail
   ```
3. Update `MAIL_SENDMAIL_PATH` di `.env` sesuai path yang benar

---

### **Problem 2: Error "Authentication failed" di sendmail.ini**

**Penyebab:**
- Menggunakan password Gmail biasa (bukan App Password)
- App Password salah
- 2-Step Verification belum diaktifkan

**Solusi:**
1. Pastikan 2-Step Verification sudah aktif di Gmail
2. Buat App Password baru di: https://myaccount.google.com/apppasswords
3. Salin App Password (16 karakter, tanpa spasi)
4. Update `auth_password` di file `sendmail.ini`
5. Restart web server (XAMPP/WAMP)

---

### **Problem 3: Email Tidak Terkirim (Tidak Ada Error)**

**Penyebab:**
- Config cache belum di-clear
- Email masuk spam
- Sendmail tidak berjalan dengan benar

**Solusi:**
1. Clear config cache:
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```
2. Cek folder Spam di Gmail
3. Cek log Laravel: `storage/logs/laravel.log`
4. Test sendmail secara manual:
   ```bash
   # Windows (XAMPP)
   C:\xampp\sendmail\sendmail.exe -t
   
   # Linux/Mac
   echo "Test" | sendmail your-email@gmail.com
   ```

---

### **Problem 4: Error "Permission denied" (Linux/Mac)**

**Penyebab:**
- Sendmail tidak memiliki permission untuk dijalankan
- User tidak memiliki akses ke sendmail

**Solusi:**
1. Berikan permission execute:
   ```bash
   sudo chmod +x /usr/sbin/sendmail
   ```
2. Atau jalankan dengan sudo (tidak disarankan untuk production)

---

### **Problem 5: Email Masuk ke Spam**

**Penyebab:**
- Email pertama dari aplikasi baru sering masuk spam
- Gmail belum mengenali pengirim

**Solusi:**
1. Cek folder **"Spam"** di Gmail
2. Klik email yang masuk spam
3. Klik **"Not spam"** atau **"Bukan spam"**
4. Email berikutnya seharusnya masuk inbox

---

## 📋 Checklist Setup

- [ ] Aktifkan 2-Step Verification di Gmail
- [ ] Buat Gmail App Password (16 karakter)
- [ ] Update file `.env` dengan `MAIL_MAILER=sendmail`
- [ ] Update file `sendmail.ini` dengan konfigurasi Gmail SMTP
- [ ] Set App Password di `sendmail.ini` (auth_password)
- [ ] Restart Apache di XAMPP
- [ ] Set Email Recipient di admin panel Filament
- [ ] Clear config cache (`php artisan config:clear`)
- [ ] Test kirim email dari form contact
- [ ] Cek email di inbox Gmail (atau spam)
- [ ] Verifikasi email terkirim dengan benar

---

## 💡 Tips & Best Practices

### **1. Keuntungan Menggunakan Sendmail dengan Gmail**
- ✅ Lebih sederhana di Laravel (tidak perlu konfigurasi SMTP di `.env`)
- ✅ Menggunakan sendmail system (native)
- ✅ Konfigurasi SMTP hanya di `sendmail.ini` (Windows)
- ✅ Cocok untuk development dengan XAMPP
- ✅ Email tetap terkirim via Gmail SMTP

### **2. Cara Kerja Sendmail dengan Gmail**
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

### **3. Kekurangan Sendmail dengan Gmail**
- ❌ Perlu install sendmail (XAMPP sudah include)
- ❌ Hanya cocok untuk Windows (XAMPP)
- ❌ Perlu konfigurasi di `sendmail.ini` (tapi lebih sederhana)
- ❌ Untuk Linux/Mac, lebih kompleks (rekomendasi: gunakan SMTP langsung)

### **4. Alternatif: Gunakan SMTP Langsung di Laravel**
Jika sendmail bermasalah atau untuk Linux/Mac, gunakan SMTP langsung:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Villa Agency"
```

**Keuntungan SMTP langsung:**
- ✅ Lebih mudah untuk Linux/Mac
- ✅ Konfigurasi semua di `.env` (tidak perlu edit sendmail.ini)
- ✅ Lebih fleksibel

### **4. Untuk Production**
- Pastikan sendmail sudah terinstall dan berjalan
- Test email sebelum deploy
- Monitor log untuk error
- Pertimbangkan menggunakan layanan email profesional untuk volume tinggi

---

## 🎉 Selesai!

Setelah semua step di atas selesai, form contact Anda akan mengirim email menggunakan Laravel Notification dengan sendmail.

**Keuntungan:**
- ✅ Menggunakan Laravel Notification (lebih modern)
- ✅ Tidak perlu konfigurasi SMTP di Laravel (hanya di sendmail.ini)
- ✅ Lebih sederhana untuk development dengan XAMPP
- ✅ Email terkirim via Gmail SMTP (aman dan terpercaya)
- ✅ Gratis (tidak perlu layanan pihak ketiga)

**Cara Kerja:**
- Laravel menggunakan `MAIL_MAILER=sendmail`
- Sendmail membaca konfigurasi dari `sendmail.ini`
- Sendmail.ini terhubung ke Gmail SMTP (`smtp.gmail.com:587`)
- Email terkirim menggunakan Gmail SMTP dengan App Password

**Catatan:**
- Sendmail di Windows (XAMPP) menggunakan Gmail SMTP via sendmail.ini
- Untuk production, pastikan sendmail sudah terinstall dan sendmail.ini dikonfigurasi dengan benar
- Untuk Linux/Mac, rekomendasi menggunakan SMTP langsung di Laravel (lebih mudah)

---

**Dibuat untuk: Villa Agency Project**  
**Tanggal: 2024**  
**Versi: 1.0**


