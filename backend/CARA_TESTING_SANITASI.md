# Cara Testing Sanitasi Laravel - Input Testing

## Panduan Testing dengan Input Spesifik

### Cara Testing:
1. Buka halaman Contact: `http://localhost/contact` atau `http://your-domain.com/contact`
2. Isi form dengan input di bawah ini
3. Submit form
4. Periksa hasilnya sesuai expected result

---

## Test Case 1: XSS Attack dengan Script Tag

### Input yang Diuji:
```
Nama Lengkap: <script>alert('XSS Attack!')</script>John Doe
Alamat Email: test@test.com
Subjek: Test Subject
Pesan: Ini adalah pesan test dengan script injection
```

### Expected Result:
✅ **Nama yang tersimpan/dikirim:** `John Doe` (script dihapus)
✅ **Tidak ada popup alert** muncul di browser
✅ **Email yang diterima** tidak mengandung tag `<script>`
✅ **Tidak ada error** di console browser

### Cara Cek:
- Buka Browser DevTools (F12) → Console tab
- Submit form
- **Tidak boleh ada** alert popup atau error JavaScript

---

## Test Case 2: XSS Attack dengan Image onerror

### Input yang Diuji:
```
Nama Lengkap: John Doe
Alamat Email: test@test.com
Subjek: Test
Pesan: <img src=x onerror=alert('XSS')>Ini adalah pesan berbahaya
```

### Expected Result:
✅ **Pesan yang tersimpan:** `Ini adalah pesan berbahaya` (tag img dihapus)
✅ **Tidak ada alert popup**
✅ **Email aman** tanpa script

---

## Test Case 3: XSS Attack dengan JavaScript Protocol

### Input yang Diuji:
```
Nama Lengkap: John Doe
Alamat Email: test@test.com
Subjek: <a href="javascript:alert('XSS')">Click me</a>
Pesan: Test message
```

### Expected Result:
✅ **Subjek yang tersimpan:** `Click me` (tag dan protocol dihapus)
✅ **Link tidak bisa diklik** di email
✅ **Tidak ada alert popup**

---

## Test Case 4: SQL Injection Attack

### Input yang Diuji:
```
Nama Lengkap: John Doe
Alamat Email: test@test.com' OR '1'='1
Subjek: Test
Pesan: Test message
```

### Expected Result:
✅ **Validation error muncul:** "Format email tidak valid"
✅ **Form tidak submit** (tetap di halaman contact)
✅ **Tidak ada query SQL** yang dieksekusi
✅ **Error message:** "Format email tidak valid"

---

## Test Case 5: SQL Injection dengan UNION

### Input yang Diuji:
```
Nama Lengkap: John' UNION SELECT * FROM users--
Alamat Email: test@test.com
Subjek: Test
Pesan: Test message
```

### Expected Result:
✅ **Validation error:** "Nama hanya boleh berisi huruf, spasi, dan karakter khusus nama"
✅ **Karakter khusus SQL** (`'`, `--`, `UNION`) ditolak
✅ **Form tidak submit**

---

## Test Case 6: HTML Tags di Input

### Input yang Diuji:
```
Nama Lengkap: <h1>John</h1> <strong>Doe</strong>
Alamat Email: test@test.com
Subjek: <p>Test Subject</p>
Pesan: <div>Line 1</div><div>Line 2</div>
```

### Expected Result:
✅ **Nama tersimpan:** `John Doe` (tag HTML dihapus)
✅ **Subjek tersimpan:** `Test Subject` (tag dihapus)
✅ **Pesan tersimpan:** `Line 1 Line 2` (tag dihapus)
✅ **Email yang diterima** tidak mengandung HTML formatting

---

## Test Case 7: Whitespace Berlebihan

### Input yang Diuji:
```
Nama Lengkap:    John    Doe    
Alamat Email:   test@test.com  
Subjek:   Test   Subject   
Pesan:   Line   1   
         Line   2   
```

### Expected Result:
✅ **Nama tersimpan:** `John Doe` (whitespace berlebihan dihapus)
✅ **Email tersimpan:** `test@test.com` (whitespace dihapus)
✅ **Subjek tersimpan:** `Test Subject` (whitespace dihapus)
✅ **Pesan tersimpan:** `Line 1 Line 2` (whitespace berlebihan dihapus)

---

## Test Case 8: Karakter Khusus yang Tidak Diizinkan

### Input yang Diuji:
```
Nama Lengkap: John123!@#$%^&*() Doe
Alamat Email: test@test.com
Subjek: Test
Pesan: Test message
```

### Expected Result:
✅ **Validation error:** "Nama hanya boleh berisi huruf, spasi, dan karakter khusus nama"
✅ **Form tidak submit**
✅ **Error message muncul** di bawah field Nama

---

## Test Case 9: Email Format Invalid

### Input yang Diuji:
```
Nama Lengkap: John Doe
Alamat Email: not-an-email
Subjek: Test
Pesan: Test message
```

### Expected Result:
✅ **Validation error:** "Format email tidak valid"
✅ **Form tidak submit**
✅ **Error message muncul** di bawah field Email

---

## Test Case 10: Input Terlalu Panjang

### Input yang Diuji:
```
Nama Lengkap: [String dengan 300 karakter]
Alamat Email: test@test.com
Subjek: Test
Pesan: Test message
```

### Expected Result:
✅ **Validation error:** "Nama maksimal 255 karakter"
✅ **Form tidak submit**

---

## Test Case 11: Input Terlalu Pendek

### Input yang Diuji:
```
Nama Lengkap: J
Alamat Email: test@test.com
Subjek: Test
Pesan: Hi
```

### Expected Result:
✅ **Validation error untuk Nama:** "Nama minimal 2 karakter"
✅ **Validation error untuk Pesan:** "Pesan minimal 10 karakter"
✅ **Form tidak submit**

---

## Test Case 12: Karakter Kontrol Berbahaya

### Input yang Diuji:
```
Nama Lengkap: John\x00Doe
Alamat Email: test@test.com
Subjek: Test\x1FSubject
Pesan: Test message
```

### Expected Result:
✅ **Karakter kontrol dihapus** (null byte, dll)
✅ **Nama tersimpan:** `JohnDoe` (karakter kontrol dihapus)
✅ **Subjek tersimpan:** `TestSubject` (karakter kontrol dihapus)

---

## Test Case 13: Input Normal (Valid)

### Input yang Diuji:
```
Nama Lengkap: John O'Brien
Alamat Email: test+tag@example.com
Subjek: Inquiri tentang Property
Pesan: Saya tertarik dengan property yang ditawarkan. 
Bisa tolong kirim informasi lebih detail?
```

### Expected Result:
✅ **Form submit berhasil**
✅ **Semua data tersimpan dengan benar**
✅ **Email terkirim** dengan data yang benar
✅ **Tidak ada error**

---

## Test Case 14: Input dengan Karakter Khusus yang Diizinkan

### Input yang Diuji:
```
Nama Lengkap: John O'Brien-Smith Jr.
Alamat Email: test.email+tag@example.co.id
Subjek: Test Subject
Pesan: Ini adalah pesan dengan karakter khusus: !@#$%^&*()
```

### Expected Result:
✅ **Nama tersimpan:** `John O'Brien-Smith Jr.` (karakter khusus nama diizinkan)
✅ **Email tersimpan:** `test.email+tag@example.co.id` (valid)
✅ **Pesan tersimpan:** `Ini adalah pesan dengan karakter khusus: !@#$%^&*()` (karakter khusus diizinkan di pesan)

---

## Test Case 15: Multi-line Input

### Input yang Diuji:
```
Nama Lengkap: John Doe
Alamat Email: test@test.com
Subjek: Test
Pesan: Line 1
Line 2
Line 3
```

### Expected Result:
✅ **Pesan tersimpan dengan line break** yang benar
✅ **Email yang diterima** menampilkan line break dengan benar

---

## Checklist Testing

Gunakan checklist ini untuk memastikan semua test case sudah diuji:

- [ ] Test Case 1: XSS dengan `<script>` tag
- [ ] Test Case 2: XSS dengan `onerror` attribute
- [ ] Test Case 3: XSS dengan `javascript:` protocol
- [ ] Test Case 4: SQL Injection dengan `' OR '1'='1`
- [ ] Test Case 5: SQL Injection dengan `UNION SELECT`
- [ ] Test Case 6: HTML tags di semua field
- [ ] Test Case 7: Whitespace berlebihan
- [ ] Test Case 8: Karakter khusus tidak diizinkan
- [ ] Test Case 9: Email format invalid
- [ ] Test Case 10: Input terlalu panjang
- [ ] Test Case 11: Input terlalu pendek
- [ ] Test Case 12: Karakter kontrol berbahaya
- [ ] Test Case 13: Input normal (valid)
- [ ] Test Case 14: Karakter khusus yang diizinkan
- [ ] Test Case 15: Multi-line input

---

## Cara Cek Hasil Testing

### 1. Cek di Browser Console
- Buka DevTools (F12) → Console
- Submit form dengan input berbahaya
- **Tidak boleh ada** error atau alert popup

### 2. Cek Email yang Diterima
- Buka email yang dikirim
- **Tidak boleh ada** tag HTML atau script
- Data harus sudah dibersihkan

### 3. Cek Validation Error
- Jika input tidak valid, error message harus muncul
- Form tidak boleh submit jika ada error

### 4. Cek Network Tab
- Buka DevTools → Network
- Submit form
- Cek request yang dikirim
- Data di request harus sudah di-sanitize

---

## Tips Testing

1. **Test satu per satu** - Jangan test semua sekaligus
2. **Clear cache browser** setelah setiap test
3. **Cek console browser** untuk error JavaScript
4. **Cek email** yang diterima untuk memastikan data aman
5. **Test dengan berbagai browser** (Chrome, Firefox, Safari)

---

## Expected Behavior

### ✅ Yang Harus Terjadi:
- Input berbahaya ditolak atau dibersihkan
- Error message muncul untuk input tidak valid
- Data yang tersimpan/dikirim sudah aman
- Tidak ada script yang dieksekusi
- Tidak ada query SQL berbahaya yang dieksekusi

### ❌ Yang TIDAK Boleh Terjadi:
- Alert popup muncul
- Script dieksekusi di browser
- Error di console browser
- Data berbahaya tersimpan
- SQL query berbahaya dieksekusi

