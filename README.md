# SMS - Sistem Manajemen Surat Sekolah

Aplikasi web berbasis Laravel untuk manajemen surat sekolah SDN Periuk 1.

## Fitur

- **Login/Logout** dengan role-based access (Admin/TU, Kepala Sekolah, Guru, Orang Tua)
- **Kelola Surat** — buat surat 2 langkah dengan editor Summernote & template kategori
- **Kelola Kategori Surat** — template manual atau import dokumen
- **Ajukan Permintaan Surat** — untuk Guru dan Orang Tua
- **Persetujuan Surat** — Kepala Sekolah menyetujui/menolak & menempelkan tanda tangan digital

## Instalasi

```bash
cd sms
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install && npm run build
php artisan serve
```

Buka http://localhost:8000

## Akun Demo

| Role | Email | Password |
|------|-------|----------|
| Admin/TU | admin@sms.test | password |
| Kepala Sekolah | kepsek@sms.test | password |
| Guru | guru@sms.test | password |
| Orang Tua | ortu@sms.test | password |

## Alur Kerja

1. Admin membuat kategori surat dengan template HTML
2. Admin membuat surat langsung ATAU memproses permintaan dari Guru/Orang Tua
3. Surat masuk status "Menunggu Persetujuan"
4. Kepala Sekolah meninjau, menyetujui (dengan tanda tangan) atau menolak
