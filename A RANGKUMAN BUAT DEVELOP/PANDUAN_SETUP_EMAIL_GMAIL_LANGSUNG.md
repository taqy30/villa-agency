# 📧 Panduan Setup Email Gmail Langsung (Tanpa Pihak Ketiga)

Panduan lengkap untuk mengirim email dari form contact langsung ke Gmail menggunakan SMTP Gmail, tanpa menggunakan Formspree atau pihak ketiga lainnya.

---

## 🎯 Tujuan
Mengirim email dari form contact langsung ke Gmail menggunakan Laravel Mail dengan SMTP Gmail, tanpa bergantung pada layanan pihak ketiga.

---

## ⚠️ PENTING: Setup Gmail App Password

Gmail tidak lagi mengizinkan login dengan password biasa untuk aplikasi. Anda **HARUS** menggunakan **App Password** (Password Aplikasi).

---

## 📝 Step-by-Step Setup

### **STEP 1: Aktifkan 2-Step Verification di Gmail**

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
   - Ketik nama: **"Villa Agency Laravel"** (atau nama lain)
   - Klik **"Generate"**

3. **Salin App Password**
   - Google akan menampilkan **16 karakter password** (tanpa spasi)
   - **Contoh**: `abcd efgh ijkl mnop`
   - **Salin password ini** (tanpa spasi): `abcdefghijklmnop`
   - **⚠️ PENTING**: Password ini hanya muncul sekali! Simpan dengan aman.

---

### **STEP 3: Konfigurasi File .env**

1. **Buka file `.env`** di folder `backend/`

2. **Update konfigurasi email berikut:**

```env
# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=abcdefghijklmnop
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

**Penjelasan:**
- `MAIL_MAILER=smtp` → Menggunakan SMTP
- `MAIL_HOST=smtp.gmail.com` → Server SMTP Gmail
- `MAIL_PORT=587` → Port untuk TLS (bisa juga 465 untuk SSL)
- `MAIL_USERNAME` → Email Gmail Anda (contoh: `taqy@gmail.com`)
- `MAIL_PASSWORD` → **App Password** yang Anda buat di Step 2 (16 karakter, tanpa spasi)
- `MAIL_ENCRYPTION=tls` → Enkripsi TLS (atau `ssl` jika pakai port 465)
- `MAIL_FROM_ADDRESS` → Email Gmail Anda (sama dengan MAIL_USERNAME)
- `MAIL_FROM_NAME` → Nama pengirim (bisa diubah sesuai keinginan)

**Contoh lengkap:**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=taqy@gmail.com
MAIL_PASSWORD=abcdefghijklmnop
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=taqy@gmail.com
MAIL_FROM_NAME="Villa Agency"
```

3. **Simpan file `.env`**

---

### **STEP 4: Set Email Recipient di Admin Panel**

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
   - **Contoh**: `taqy@gmail.com` (bisa sama atau berbeda dengan MAIL_USERNAME)

4. **Kosongkan Formspree Endpoint (Opsional)**
   - Jika Anda tidak ingin menggunakan Formspree, **kosongkan** field **"Formspree Endpoint"**
   - Atau biarkan kosong saja

5. **Klik "Save"**

---

### **STEP 5: Test Email**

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

### **Problem 1: Error "Authentication failed" atau "Invalid credentials"**

**Penyebab:**
- App Password salah
- Menggunakan password Gmail biasa (bukan App Password)
- 2-Step Verification belum diaktifkan

**Solusi:**
1. Pastikan 2-Step Verification sudah aktif
2. Buat App Password baru di: https://myaccount.google.com/apppasswords
3. Pastikan App Password yang di-copy **tanpa spasi** (16 karakter)
4. Update `MAIL_PASSWORD` di file `.env`
5. Clear config cache: `php artisan config:clear`

---

### **Problem 2: Error "Connection timeout" atau "Could not connect to host"**

**Penyebab:**
- Koneksi internet bermasalah
- Firewall memblokir port 587
- MAIL_HOST salah

**Solusi:**
1. Pastikan `MAIL_HOST=smtp.gmail.com` (benar)
2. Pastikan `MAIL_PORT=587` (untuk TLS) atau `465` (untuk SSL)
3. Pastikan `MAIL_ENCRYPTION=tls` (untuk port 587) atau `ssl` (untuk port 465)
4. Cek koneksi internet
5. Coba gunakan port alternatif:
   ```env
   MAIL_PORT=465
   MAIL_ENCRYPTION=ssl
   ```

---

### **Problem 3: Email Masuk ke Spam**

**Penyebab:**
- Email pertama dari aplikasi baru sering masuk spam
- Gmail belum mengenali pengirim

**Solusi:**
1. Cek folder **"Spam"** di Gmail
2. Klik email yang masuk spam
3. Klik **"Not spam"** atau **"Bukan spam"**
4. Email berikutnya seharusnya masuk inbox
5. **Tips**: Balas email tersebut untuk meningkatkan reputasi

---

### **Problem 4: Error "Less secure app access"**

**Penyebab:**
- Gmail sudah tidak mendukung "Less secure app access"
- Harus menggunakan App Password

**Solusi:**
- **JANGAN** coba aktifkan "Less secure app access" (sudah tidak tersedia)
- **GUNAKAN** App Password seperti di Step 2
- Pastikan 2-Step Verification sudah aktif

---

### **Problem 5: Email Tidak Terkirim (Tidak Ada Error)**

**Penyebab:**
- Config cache belum di-clear
- Email masuk spam
- Email recipient belum di-set di admin panel

**Solusi:**
1. Clear config cache:
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```
2. Cek folder Spam di Gmail
3. Pastikan **Email Recipient** sudah di-set di admin panel
4. Cek log Laravel: `storage/logs/laravel.log`

---

### **Problem 6: Error "Domain is not verified"**

**Penyebab:**
- Gmail mendeteksi domain tidak terverifikasi
- Biasanya terjadi di production dengan domain custom

**Solusi:**
- Untuk development (localhost), error ini seharusnya tidak muncul
- Jika muncul, pastikan menggunakan App Password yang benar
- Untuk production, pertimbangkan menggunakan email domain yang terverifikasi

---

## 📋 Checklist Setup

- [ ] Aktifkan 2-Step Verification di Gmail
- [ ] Buat App Password di Google Account
- [ ] Update file `.env` dengan konfigurasi SMTP Gmail
- [ ] Set Email Recipient di admin panel Filament
- [ ] Clear config cache (`php artisan config:clear`)
- [ ] Test kirim email dari form contact
- [ ] Cek email di inbox Gmail (atau spam)
- [ ] Verifikasi email terkirim dengan benar

---

## 💡 Tips & Best Practices

### **1. Gunakan Email Terpisah untuk Development**
- Buat Gmail khusus untuk development/testing
- Jangan gunakan email pribadi utama
- Lebih aman dan mudah di-manage

### **2. Simpan App Password dengan Aman**
- Jangan commit App Password ke Git
- Simpan di file `.env` (yang sudah di-ignore oleh Git)
- Jangan bagikan App Password ke publik

### **3. Monitor Log Laravel**
- Cek `storage/logs/laravel.log` jika ada masalah
- Log akan mencatat detail error jika email gagal terkirim

### **4. Test Secara Berkala**
- Test email setiap kali ada perubahan konfigurasi
- Pastikan email masih terkirim dengan benar

### **5. Alternatif Port (Jika Port 587 Bermasalah)**
Jika port 587 tidak bekerja, coba port 465 dengan SSL:
```env
MAIL_PORT=465
MAIL_ENCRYPTION=ssl
```

---

## 🎉 Selesai!

Setelah semua step di atas selesai, form contact Anda akan mengirim email langsung ke Gmail tanpa menggunakan pihak ketiga seperti Formspree.

**Keuntungan:**
- ✅ Gratis (tidak perlu bayar layanan pihak ketiga)
- ✅ Langsung ke Gmail
- ✅ Kontrol penuh
- ✅ Tidak ada limit (selama Gmail mengizinkan)

**Catatan:**
- Gmail memiliki limit pengiriman email (sekitar 500 email/hari untuk akun gratis)
- Untuk production dengan volume tinggi, pertimbangkan menggunakan layanan email profesional

---

**Dibuat untuk: Villa Agency Project**  
**Tanggal: 2024**  
**Versi: 1.0**






























