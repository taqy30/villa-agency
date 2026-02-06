# 📋 Penjelasan Field di Filament Contact Setting

Penjelasan lengkap tentang fungsi setiap field di menu "Pengaturan Contact" di Filament Admin Panel.

---

## 🎯 Prioritas Pengiriman Email

**Sistem menggunakan prioritas berikut:**

1. **PRIORITY 1: Laravel Notification (SMTP Gmail)**
   - Digunakan jika **"Email Recipient"** sudah diisi
   - Menggunakan konfigurasi SMTP Gmail di file `.env`
   - **WAJIB** untuk mengirim email

2. **PRIORITY 2: Formspree (Fallback)**
   - Digunakan jika Laravel Notification gagal atau tidak dikonfigurasi
   - Hanya jika **"Formspree Endpoint"** sudah diisi
   - **OPSIONAL** - bisa dikosongkan

---

## 📝 Penjelasan Field per Section

### **Section 1: Konten Halaman**

Field-field ini untuk **tampilan frontend** (halaman contact):

#### **1. Badge**
- **Fungsi**: Teks kecil di atas judul
- **Contoh**: `| Contact Us`
- **Ditampilkan di**: Halaman contact (atas judul)
- **Status**: Opsional

#### **2. Judul Utama (contact_title)**
- **Fungsi**: Judul utama halaman contact
- **Contoh**: `Get In Touch With Our Agents`
- **Ditampilkan di**: Halaman contact (judul besar)
- **Status**: **WAJIB** (required)

#### **3. Deskripsi (contact_description)**
- **Fungsi**: Deskripsi yang muncul di bawah judul
- **Contoh**: `When you really need to download free CSS templates...`
- **Ditampilkan di**: Halaman contact (di bawah judul)
- **Status**: Opsional

---

### **Section 2: Background & Maps**

Field-field ini untuk **tampilan frontend** (halaman contact):

#### **1. Background Image (contact_background_image)**
- **Fungsi**: Gambar background untuk header halaman contact
- **Format**: PNG, JPEG, JPG, GIF, WebP
- **Ukuran maksimal**: 5MB
- **Ditampilkan di**: Halaman contact (header background)
- **Status**: Opsional

#### **2. Google Maps Embed URL (contact_maps_embed_url)**
- **Fungsi**: URL embed Google Maps untuk menampilkan peta
- **Cara dapatkan**: 
  1. Buka Google Maps
  2. Cari lokasi
  3. Klik "Share" → "Embed a map"
  4. Salin URL dari `src` iframe
- **Ditampilkan di**: Halaman contact (bagian bawah, peta)
- **Status**: Opsional

---

### **Section 3: Contact Information**

Field-field ini untuk **tampilan frontend** dan **fungsi backend**:

#### **1. Phone Number (contact_phone)**
- **Fungsi**: Nomor telepon yang ditampilkan di halaman contact
- **Contoh**: `010-020-0340`
- **Ditampilkan di**: Halaman contact (informasi kontak)
- **Status**: Opsional (hanya untuk tampilan)

#### **2. Business Email (contact_email)**
- **Fungsi**: Email yang ditampilkan di halaman contact
- **Contoh**: `info@villa.co`
- **Ditampilkan di**: Halaman contact (informasi kontak)
- **Status**: Opsional (hanya untuk tampilan)
- **Catatan**: Bukan untuk menerima email dari form!

#### **3. Email Recipient (contact_email_recipient)** ⭐ **WAJIB**
- **Fungsi**: Email yang **menerima pesan** dari form contact
- **Contoh**: `admin@villa.co` atau `taqy@gmail.com`
- **Digunakan di**: Backend (ContactController) untuk mengirim email
- **Status**: **WAJIB** (required)
- **Cara kerja**:
  - Jika field ini diisi → Email dikirim menggunakan Laravel Notification
  - Laravel Notification menggunakan SMTP Gmail (konfigurasi di `.env`)
  - Email akan masuk ke inbox Gmail yang Anda isi di field ini

**⚠️ PENTING:**
- Field ini **WAJIB** diisi untuk mengirim email
- Email yang diisi akan menerima semua pesan dari form contact
- Pastikan email ini valid dan bisa menerima email

#### **4. Formspree Endpoint (formspree_endpoint)** ⚠️ **OPSIONAL**
- **Fungsi**: Endpoint Formspree sebagai **fallback** jika Laravel Notification gagal
- **Contoh**: `https://formspree.io/f/xxxxx`
- **Digunakan di**: Backend (ContactController) sebagai fallback
- **Status**: **OPSIONAL** (bisa dikosongkan)
- **Cara kerja**:
  - Hanya digunakan jika Laravel Notification gagal atau tidak dikonfigurasi
  - Jika sudah setup SMTP Gmail di `.env`, field ini bisa dikosongkan
  - Jika Laravel Notification berhasil, field ini tidak digunakan

**⚠️ Catatan:**
- Field ini **OPSIONAL** - tidak wajib diisi
- Hanya sebagai backup jika SMTP Gmail bermasalah
- Jika sudah setup SMTP Gmail dengan benar, bisa dikosongkan

---

### **Section 4: Google reCAPTCHA Settings**

Field-field ini untuk **proteksi spam**:

#### **1. reCAPTCHA Site Key (recaptcha_site_key)**
- **Fungsi**: Site Key untuk menampilkan widget reCAPTCHA di form
- **Cara dapatkan**: https://www.google.com/recaptcha/admin/create
- **Ditampilkan di**: Halaman contact (form contact)
- **Status**: Opsional (jika dikosongkan, reCAPTCHA tidak muncul)

#### **2. reCAPTCHA Secret Key (recaptcha_secret_key)**
- **Fungsi**: Secret Key untuk validasi reCAPTCHA di backend
- **Cara dapatkan**: Dari halaman yang sama dengan Site Key
- **Digunakan di**: Backend (ContactController) untuk validasi
- **Status**: Opsional (jika dikosongkan, reCAPTCHA tidak divalidasi)

**Catatan:**
- Jika kedua field dikosongkan → reCAPTCHA tidak aktif
- Jika hanya Site Key diisi → reCAPTCHA muncul tapi tidak divalidasi
- Jika kedua field diisi → reCAPTCHA aktif dan divalidasi

---

## 📊 Ringkasan Status Field

| Field | Fungsi | Status | Wajib? |
|-------|--------|--------|--------|
| **Badge** | Tampilan frontend | Opsional | ❌ |
| **Judul Utama** | Tampilan frontend | WAJIB | ✅ |
| **Deskripsi** | Tampilan frontend | Opsional | ❌ |
| **Background Image** | Tampilan frontend | Opsional | ❌ |
| **Google Maps URL** | Tampilan frontend | Opsional | ❌ |
| **Phone Number** | Tampilan frontend | Opsional | ❌ |
| **Business Email** | Tampilan frontend | Opsional | ❌ |
| **Email Recipient** | **Menerima email** | **WAJIB** | ✅ |
| **Formspree Endpoint** | Fallback email | Opsional | ❌ |
| **reCAPTCHA Site Key** | Proteksi spam | Opsional | ❌ |
| **reCAPTCHA Secret Key** | Proteksi spam | Opsional | ❌ |

---

## ✅ Checklist Setup Minimal

**Untuk mengirim email dari form contact, minimal isi:**

- [ ] **Email Recipient** (WAJIB) - Email yang akan menerima pesan
- [ ] Setup SMTP Gmail di file `.env` (WAJIB)
- [ ] Judul Utama (WAJIB - untuk tampilan)

**Field lainnya opsional:**
- Formspree Endpoint (bisa dikosongkan jika sudah setup SMTP)
- reCAPTCHA (opsional, tapi disarankan untuk proteksi spam)
- Field tampilan lainnya (opsional)

---

## 💡 Tips

### **1. Email Recipient vs Business Email**
- **Email Recipient**: Untuk **menerima email** dari form (WAJIB)
- **Business Email**: Hanya untuk **tampilan** di halaman contact (opsional)
- Bisa sama atau berbeda

### **2. Formspree Endpoint**
- **Bisa dikosongkan** jika sudah setup SMTP Gmail
- Hanya sebagai **backup** jika SMTP bermasalah
- Tidak wajib diisi

### **3. Setup Minimal untuk Email**
1. Isi **Email Recipient** di Filament
2. Setup SMTP Gmail di file `.env`
3. Clear cache: `php artisan config:clear`
4. Test kirim email

---

## 🎉 Kesimpulan

**Field yang WAJIB:**
- ✅ **Email Recipient** - Untuk menerima email
- ✅ **Judul Utama** - Untuk tampilan

**Field yang OPSIONAL:**
- ❌ Formspree Endpoint - Hanya fallback
- ❌ Field tampilan lainnya - Hanya untuk UI
- ❌ reCAPTCHA - Hanya untuk proteksi spam

**Jadi, field-field di Filament Contact Setting:**
- **Tidak hanya pajangan** - Semua field memiliki fungsi
- **Email Recipient** = WAJIB untuk mengirim email
- **Formspree Endpoint** = OPSIONAL (fallback)
- **Field lainnya** = Untuk tampilan frontend atau fitur tambahan

---

**Dibuat untuk: Villa Agency Project**  
**Tanggal: 2024**  
**Versi: 1.0**





























