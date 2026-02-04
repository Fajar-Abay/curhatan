# Quick Start - CRUD Users & Registrasi Guru

## 🚀 Setup Cepat

### 1. Jalankan Migration

```bash
php artisan migrate
```

### 2. Seed Admin & Sample Users

```bash
php artisan db:seed --class=AdminSeeder
```

### 3. Akun Testing

| Role      | Email              | Password | Status      |
| --------- | ------------------ | -------- | ----------- |
| **Admin** | admin@smkn2.sch.id | password | ✅ Approved |
| **Guru**  | guru@smkn2.sch.id  | password | ⏳ Pending  |
| **Siswa** | siswa@smkn2.sch.id | password | ✅ Approved |

## 📋 Fitur Utama

### ✅ CRUD Users (Admin Only)

- **URL**: `/admin/users`
- **Akses**: Login sebagai admin
- **Fitur**:
    - Tambah, Edit, Hapus user
    - Approve/Reject registrasi guru
    - Search & Filter (role, type, status)
    - Pagination

### ✅ Registrasi Guru

- **URL**: `/register/guru`
- **Akses**: Guest (belum login)
- **Flow**:
    1. Guru daftar via form
    2. Akun dibuat dengan status `pending`
    3. Guru **tidak bisa login** sampai di-approve
    4. Admin approve via halaman user management
    5. Guru bisa login setelah di-approve

## 🔐 Sistem Approval

### Cara Approve Guru:

1. Login sebagai admin
2. Buka `/admin/users`
3. Cari user dengan status "⏳ Pending"
4. Klik tombol ✓ untuk approve
5. Guru sekarang bisa login

### Cara Reject/Batalkan Approval:

1. Login sebagai admin
2. Buka `/admin/users`
3. Cari user yang sudah approved
4. Klik tombol ✗ untuk batalkan approval

## 🎯 Testing Flow

### Test 1: Registrasi Guru Baru

```bash
1. Buka: http://localhost:8000/register/guru
2. Daftar dengan email baru (contoh: guru.baru@test.com)
3. Coba login → ❌ Gagal (belum di-approve)
4. Login sebagai admin (admin@smkn2.sch.id)
5. Buka /admin/users
6. Approve guru.baru@test.com
7. Logout, login sebagai guru.baru@test.com → ✅ Berhasil
```

### Test 2: CRUD Users

```bash
1. Login sebagai admin
2. Buka /admin/users
3. Klik "Tambah User" → Isi form → Simpan
4. Klik icon pensil → Edit data → Update
5. Klik icon trash → Hapus user
6. Test search: ketik nama/email
7. Test filter: pilih role/type/status
```

## 🛡️ Security

- ✅ Middleware `admin` melindungi halaman `/admin/users`
- ✅ Custom authentication cek approval status
- ✅ Admin tidak bisa hapus akun sendiri
- ✅ Password di-hash dengan bcrypt

## 📱 UI Features

- ✅ Responsive design (mobile-friendly)
- ✅ Dark mode support
- ✅ Modal untuk create/edit
- ✅ Real-time search & filter
- ✅ Flash messages untuk feedback
- ✅ Icon lucide untuk visual

## 🔧 Troubleshooting

### Guru tidak bisa login

**Solusi**: Pastikan admin sudah approve akun

### Halaman admin tidak bisa diakses

**Solusi**: Pastikan login sebagai user dengan `role = 'admin'`

### Migration error

**Solusi**:

```bash
php artisan migrate:fresh --seed
```

⚠️ **WARNING**: Ini akan menghapus semua data!

## 📚 Dokumentasi Lengkap

Lihat file: `CRUD_USERS_DOCUMENTATION.md`

## 🎨 Screenshots

### Halaman User Management

- Tabel users dengan search & filter
- Tombol approve/reject untuk guru pending
- Modal create/edit user

### Halaman Registrasi Guru

- Form registrasi lengkap
- Notifikasi perlu approval
- Validasi form real-time

## 🚦 Status Approval

| Icon | Status    | Keterangan              |
| ---- | --------- | ----------------------- |
| ✅   | Disetujui | User bisa login         |
| ⏳   | Pending   | Menunggu approval admin |

## 💡 Tips

1. **Backup Database**: Selalu backup sebelum testing delete
2. **Minimal 1 Admin**: Jangan hapus semua admin
3. **Email Verification**: Bisa dikombinasi dengan email verification Laravel
4. **Notifications**: Bisa ditambahkan email notification saat approve

## 🔗 Routes

| Route            | Method | Middleware  | Keterangan           |
| ---------------- | ------ | ----------- | -------------------- |
| `/admin/users`   | GET    | auth, admin | Halaman CRUD users   |
| `/register/guru` | GET    | guest       | Form registrasi guru |

## 📞 Support

Jika ada masalah, cek:

1. Log Laravel: `storage/logs/laravel.log`
2. Browser console untuk error JS
3. Network tab untuk error AJAX

---

**Dibuat dengan ❤️ untuk SMKN 2 Sumedang**
