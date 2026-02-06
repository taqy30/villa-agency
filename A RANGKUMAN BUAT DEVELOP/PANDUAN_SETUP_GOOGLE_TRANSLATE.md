# 📝 Panduan Setup Google Cloud Translate API

## 🎯 Tujuan
Setup Google Cloud Translate API untuk fitur auto-translate di aplikasi Laravel.

---

## 📋 Step-by-Step Setup

### **STEP 1: Aktifkan Cloud Translation API**

1. **Buka Google Cloud Console**
   - Kunjungi: https://console.cloud.google.com/
   - Login dengan akun Google Anda
   - Pastikan project "Villa Agency Translate" sudah dipilih

2. **Aktifkan Cloud Translation API**
   - Di sidebar kiri, klik **"APIs & Services"** → **"Library"**
   - Di search box, ketik: **"Cloud Translation API"**
   - Klik hasil **"Cloud Translation API"**
   - Klik tombol **"ENABLE"** (Aktifkan)
   - Tunggu beberapa detik sampai API aktif

---

### **STEP 2: Buat API Key**

1. **Buka halaman Credentials**
   - Di sidebar kiri, klik **"APIs & Services"** → **"Credentials"**
   - Atau langsung: https://console.cloud.google.com/apis/credentials

2. **Create API Key**
   - Klik tombol **"+ CREATE CREDENTIALS"** (di bagian atas)
   - Pilih **"API key"** dari dropdown
   - API Key akan langsung dibuat dan ditampilkan

3. **Salin API Key**
   - **⚠️ PENTING**: API Key hanya muncul sekali!
   - Salin API Key yang ditampilkan (contoh: `AIzaSyAbc123Xyz456Def789Ghi012Jkl345Mno`)
   - Simpan dengan aman

4. **Restrict API Key (Opsional tapi Disarankan)**
   - Klik **"RESTRICT KEY"** untuk keamanan
   - Di bagian **"API restrictions"**:
     - Pilih **"Restrict key"**
     - Pilih **"Cloud Translation API"** saja
   - Klik **"SAVE"**

---

### **STEP 3: Konfigurasi di File .env**

1. **Buka file `.env`** di folder `backend/`

2. **Tambahkan konfigurasi berikut:**

```env
# Google Cloud Translate API Configuration
GOOGLE_TRANSLATE_API_KEY=AIzaSyYour-API-Key-Here
GOOGLE_PROJECT_ID=villa-agency-con-1763738031770
```

**Contoh lengkap:**
```env
# Google Cloud Translate API
GOOGLE_TRANSLATE_API_KEY=AIzaSyAbc123Xyz456Def789Ghi012Jkl345Mno
GOOGLE_PROJECT_ID=villa-agency-con-1763738031770
```

**⚠️ PENTING:**
- Ganti `AIzaSyYour-API-Key-Here` dengan API Key yang Anda salin dari Google Cloud Console
- Jangan ada spasi di awal atau akhir API Key
- `GOOGLE_PROJECT_ID` sudah benar: `villa-agency-con-1763738031770`

3. **Hapus atau comment baris GOOGLE_APPLICATION_CREDENTIALS** (jika ada):
```env
# GOOGLE_APPLICATION_CREDENTIALS=/path/to/key.json
```

4. **Simpan file `.env`**

---

### **STEP 4: Clear Cache Laravel**

Jalankan command berikut di terminal:

```bash
cd backend
php artisan config:clear
php artisan cache:clear
```

---

### **STEP 5: Test Translation**

1. **Buka Filament Admin Panel**
   - Login ke admin panel
   - Buka menu **"Pengaturan Situs"**
   - Edit salah satu record

2. **Test Auto-Translate**
   - Ketik teks dalam bahasa Indonesia di field manapun
   - Tunggu 1-2 detik setelah selesai mengetik
   - Terjemahan Inggris akan muncul di preview box di bawah

---

## 🔍 Troubleshooting

### **Error: "Translation service not available"**
- Pastikan Cloud Translation API sudah diaktifkan
- Pastikan API Key benar dan tidak ada spasi
- Clear cache: `php artisan config:clear`

### **Error: "API key not valid"**
- Pastikan API Key sudah di-copy dengan benar
- Pastikan API Key tidak di-restrict ke API lain
- Cek di Google Cloud Console apakah API Key masih aktif

### **Translation lambat**
- Gunakan API Key (lebih cepat dari Service Account)
- Pastikan cache aktif (sudah otomatis)
- Debounce sudah dioptimasi (1-2 detik)

---

## 📝 Catatan

- **API Key** lebih cepat dan mudah untuk development
- **Service Account** lebih aman untuk production (tapi lebih lambat)
- Translation menggunakan cache untuk performa lebih baik
- Auto-translate hanya bekerja saat user selesai mengetik (onBlur)

---

## ✅ Checklist

- [ ] Cloud Translation API sudah diaktifkan
- [ ] API Key sudah dibuat
- [ ] API Key sudah di-copy
- [ ] `.env` sudah dikonfigurasi dengan benar
- [ ] Cache sudah di-clear
- [ ] Test translation berhasil

---

**Selamat! Fitur auto-translate sudah siap digunakan! 🎉**

