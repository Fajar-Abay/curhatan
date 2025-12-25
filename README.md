# SMKN 2 Connect - Platform Komunikasi Terpadu

![SMKN 2 Connect](https://img.shields.io/badge/Version-1.0.0-blue.svg)
![Laravel](https://img.shields.io/badge/Laravel-12.0-red.svg)
![Livewire](https://img.shields.io/badge/Livewire-3-pink.svg)
![TailwindCSS](https://img.shields.io/badge/Tailwind-CSS-38bdf8.svg)

**SMKN 2 Connect** adalah aplikasi web modern berbasis Laravel yang dikembangkan khusus untuk ekosistem **SMKN 2 Sumedang**. Aplikasi ini mengintegrasikan komunikasi real-time, bimbingan konseling, dan kecerdasan buatan (AI) dalam satu platform yang responsif dan aman.

---

## �️ Tech Stack & Arsitektur

Platform ini dibangun menggunakan teknologi mutakhir untuk memastikan performa dan kemudahan maintenance:

*   **Backend**: Laravel 12 (PHP 8.2+)
*   **Frontend**: Livewire 3 (Fullstack JavaScript-less experience), Tailwind CSS
*   **Real-time**: Laravel Reverb (WebSocket server bawaan Laravel)
*   **AI Engine**: Google Gemini Pro API
*   **Database**: MySQL / SQLite
*   **Icons & UI**: Lucide Icons & Flux UI Components

---

## 📂 Panduan Maintenance (Untuk Tim IT / Siswa)

Dokumentasi ini dirancang agar Tim IT SMKN 2 Sumedang dapat mengelola sistem secara mandiri.

### 1. Struktur Logika Utama (`app/`)
*   `app/Livewire/Chat.php`: Mengatur *state* chat, pengiriman pesan, dan status *read/unread*.
*   `app/Livewire/CurhatAI.php`: Jembatan ke API Gemini. Logika kepribadian bot ada di method `getAIPersonality()`.
*   `app/Events/MessageSent.php`: Objek yang dikirim ke WebSocket setiap kali ada pesan masuk.
*   `app/Services/MessageEncryptionService.php`: Digunakan untuk mengamankan konten pesan sebelum disimpan ke database (opsional).

### 2. Penyesuaian Branding (`config/theme.php`)
Untuk mengubah identitas aplikasi tanpa menyentuh kode CSS, edit file ini:
- **Nama Sekolah**: Ubah `school.name`.
- **Warna Utama**: Ubah nilai Hex di `colors.primary`.
- **Motto**: Ubah `school.motto`.

### 3. Basis Data (`database/migrations/`)
*   `messages_table`: Menyimpan `pengirim_id`, `penerima_id`, `pesan`, dan `status`.
*   `users_table`: Data dasar siswa/guru. Tambahkan kolom di sini jika ingin menambah atribut profil.

---

## � Cara Menambah Fitur (How-To)

### Menambah Kepribadian Bot AI Baru
1. Buka `app/Livewire/CurhatAI.php`.
2. Tambahkan entri baru di array `$aiBots` (untuk UI).
3. Tambahkan instruksi sistem baru di method `getAIPersonality()` (untuk otak AI-nya).

### Mengubah Filter Kata Kasar (Sensor)
Logika sensor dapat ditambahkan di `app/Livewire/Chat.php` sebelum method `Message::create()`. Hubungi Tim IT untuk integrasi library *word filter*.

---

## 📝 Konfigurasi Environment (`.env`)

Pastikan variabel berikut terisi dengan benar agar fitur berjalan:
```env
# Koneksi Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=curhat_db

# Fitur Chat Real-time
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=...
REVERB_APP_KEY=...

# Fitur AI (Dapatkan di makersuite.google.com)
GEMINI_API_KEY=AIzaSyB...

# Keamanan (Lisensi Pengembang)
DEVELOPER_KEY= # Hanya diisi oleh pemilik lisensi asli Safa Tech
```

---

## 🚀 Deployment & Hosting

Untuk deployment ke server produksi, kami **sangat menyarankan** menggunakan Docker agar tidak terjadi konflik versi PHP atau library.

1.  Baca panduan lengkap di **`DEPLOYMENT.md`**.
2.  Gunakan script **`setup-server.sh`** untuk instalasi otomatis di Debian, RedHat, atau Arch Linux.

---

## ⚠️ Troubleshooting (Masalah Umum)

1.  **Pesan Chat Tidak Muncul Real-time**:
    - Cek apakah server Reverb berjalan: `php artisan reverb:start`.
    - Pastikan `BROADCAST_CONNECTION` di `.env` adalah `reverb`.
2.  **AI Tidak Merespons**:
    - Cek kuota `GEMINI_API_KEY` Anda di Google Cloud Console.
    - Pastikan server memiliki koneksi internet keluar (outbound).
3.  **Error Permission**:
    - Jalankan: `sudo chown -R www-data:www-data storage bootstrap/cache`.

---

## �️ Hak Cipta & Pengembang

Aplikasi ini dikembangkan oleh **Safa Technology Company** (https://safatech.my.id) sebagai solusi komunikasi digital sekolah. 

*Pemberitahuan khusus: Source code ini memiliki sistem proteksi watermark terintegrasi. Penghapusan identitas pengembang secara ilegal dapat memicu penguncian fitur secara otomatis melalui sistem lisensi hash.*

---
**SMKN 2 Connect** - *Unggul dalam Prestasi, Mulia dalam Budi Pekerti.*
