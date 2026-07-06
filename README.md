# E-Learning English - Pondok Modern Al-Hikmah Utan

Aplikasi **E-Learning English** adalah sebuah modul pembelajaran bahasa Inggris interaktif yang dirancang khusus untuk santri Pondok Modern Al-Hikmah Utan. Aplikasi ini dilengkapi dengan sistem manajemen konten (CMS) bagi admin/guru untuk mengelola materi pembelajaran secara mandiri.

Subdomain Resmi: **[https://e-learning.alhikmahutan.ponpes.id](https://e-learning.alhikmahutan.ponpes.id)**

---

## ✨ Fitur Utama

### 👨‍🎓 Portal Belajar Santri
- **Vocabulary List**: Daftar kosakata interaktif yang dilengkapi dengan tombol pelafalan suara (audio pronunciation) menggunakan Web Speech Synthesis.
- **Reading Context**: Bacaan kontekstual bertema dengan fitur **hover tooltip** otomatis untuk kosakata target (menebalkan kata kunci dengan format `**word**`).
- **Quiz Assessment**: Latihan kuis pilihan ganda yang menyajikan kunci jawaban, skor akhir, dan pembahasan langsung.
- **Progress Tracking**: Progres belajar disimpan secara lokal di `LocalStorage` peramban santri dan ditampilkan sebagai persentase kemajuan di menu sidebar.
- **Theme Switcher**: Pilihan mode Gelap (*Dark*) dan Terang (*Light*) yang elegan dengan skema warna khas hijau zamrud (*emerald*) dan emas (*gold*).

### 🔑 Panel CMS Admin
- **Autentikasi Aman**: Login admin terproteksi menggunakan session middleware Laravel.
- **Unit Management**: Pengaturan unit kurikulum, urutan tampil (*sort order*), dan status draf/publikasi.
- **Vocabulary CRUD**: Tambah, ubah, dan hapus kosakata per unit beserta arti dan contoh kalimatnya.
- **Passage Content Editor**: Pengeditan teks bacaan yang langsung terhubung dengan fitur deteksi kosakata.
- **Quiz Manager**: Pembuatan soal kuis pilihan ganda lengkap dengan opsi jawaban (A, B, C, D), jawaban benar, dan penjelasan pembahasan.

---

## 🛠️ Teknologi yang Digunakan
- **Backend Framework**: PHP 8.3 & Laravel 11
- **Database**: SQLite (Lokal/Demo) & MySQL (Server Produksi)
- **Styling**: Vanilla CSS (desain kustom bertema hijau-emas premium, efek *glassmorphism*, dan transisi halus)
- **Audio & Interaktivitas**: Web Speech API & Vanilla JS

---

## 🚀 Panduan Instalasi Lokal

### Prasyarat
Pastikan komputer Anda sudah terpasang:
- PHP >= 8.2 (Laragon, XAMPP, dsb.)
- Composer (Package Manager PHP)
- Node.js (opsional untuk aset kompilasi)

### Langkah-langkah:
1. **Kloning repositori** atau buka folder proyek ini:
   ```bash
   git clone https://github.com/celcious-cyber/e-learning-english.git
   cd e-learning-english
   ```
2. **Pasang dependensi**:
   ```bash
   composer install
   ```
3. **Salin berkas konfigurasi lingkungan**:
   ```bash
   copy .env.example .env
   ```
4. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```
5. **Buat berkas database SQLite kosong** (untuk Windows PowerShell):
   ```powershell
   New-Item -ItemType File -Force -Path "database/database.sqlite"
   ```
6. **Jalankan migrasi database beserta data awal (seeder)**:
   ```bash
   php artisan migrate:fresh --seed
   ```
7. **Jalankan server lokal**:
   ```bash
   php artisan serve --port=8080
   ```
8. Akses aplikasi melalui peramban di:
   - Portal Santri: `http://127.0.0.1:8080`
   - Portal CMS Admin: `http://127.0.0.1:8080/admin/login`

---

## 🔑 Kredensial Admin Default (Lokal & Demo)
- **Email:** `admin@alhikmah.sch.id`
- **Password:** `admin123`

---

## 🌐 Cara Memasang (Embed) di Website Utama
Gunakan kode `<iframe>` berikut untuk menyematkan E-Learning English langsung di dalam halaman website utama Pondok Modern Al-Hikmah Utan:

```html
<iframe 
  src="https://e-learning.alhikmahutan.ponpes.id" 
  width="100%" 
  height="750px" 
  style="border: none; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.08);"
  allow="autoplay; microphone"
  title="E-Learning English PM Al-Hikmah">
</iframe>
```
