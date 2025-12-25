# Panduan Deployment - SMKN 2 Connect

Dokumen ini menjelaskan tata cara persiapan server dan deployment menggunakan Docker.

## 📋 Persyaratan Minimum
- VPS/Server dengan minimal 2GB RAM.
- OS: Ubuntu/Debian, CentOS/RHEL/Fedora, atau Arch Linux.
- Akses Root/Sudo.

---

## 🚀 Cara Cepat (Auto Setup)
Kami telah menyediakan script otomatis untuk menginstall Docker dan menjalankan aplikasi:

1.  **Upload source code** ke server.
2.  **Berikan izin eksekusi** pada script setup:
    ```bash
    chmod +x setup-server.sh
    ```
3.  **Jalankan script**:
    ```bash
    ./setup-server.sh
    ```

Script ini akan:
- Mengenali OS server Anda.
- Menginstall Docker & Docker Compose secara otomatis.
- Membangun container (PHP, Nginx, MySQL, Redis, Worker).
- Menjalankan migrasi database dan optimasi Laravel.

---

## 🛠️ Konfigurasi Manual

### 1. Struktur Docker
Aplikasi menggunakan orkestrasi 5 layanan utama:
- **web**: Nginx Alpine sebagai reverse proxy (Port 80).
- **app**: PHP 8.2-fpm yang menjalankan kode Laravel.
- **db**: MySQL 8.0 sebagai database utama.
- **redis**: Untuk caching, session, dan queue.
- **worker**: Menjalankan **Supervisor** untuk manajemen antrian (queue) dan Reverb.

### 2. Manajemen Supervisor
Supervisor di dalam container `worker` mengatur:
- `laravel-worker`: Menangani proses background (chat messages).
- `laravel-reverb`: Menjalankan server websocket untuk chat real-time (Port 8080).

Lihat status worker:
```bash
docker compose exec worker supervisorctl status
```

Restart worker:
```bash
docker compose exec worker supervisorctl restart all
```

### 3. Database
Konfigurasi database di `.env` saat di Docker harus mengikuti nama service:
```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=safatech
DB_USERNAME=safatech
DB_PASSWORD=secretpassword
```

### 4. Reverb (Websockets)
Nginx telah dikonfigurasi untuk meneruskan traffic `/app` ke container worker di port 8080. Pastikan `.env` Anda sesuai:
```env
REVERB_HOST="0.0.0.0"
REVERB_PORT=8080
REVERB_SCHEME=http
```

---

## 📂 Lokasi File Penting
- **Dockerfile**: Instruksi build image aplikasi.
- **docker-compose.yml**: Definisi seluruh layanan.
- **docker/nginx/default.conf**: Konfigurasi server Nginx.
- **docker/supervisor/supervisord.conf**: Konfigurasi job background.

---
Dikembangkan oleh **Safa Technology Company** 🚀
