# Struktur Awal Portal Project HKTekno

Struktur ini dibuat dari sketsa requirement awal.

## Halaman

- `resources/views/client` - Dashboard client/user.
  - `dashboard` - ringkasan data client.
  - `statistics` - statistik jumlah server, database, website, dan modul lain.
  - `notifications` - notifikasi website/server yang akan expired.
  - `reports` - pengajuan/pengaduan client.
- `resources/views/admin` - Dashboard admin.
  - `dashboard` - statistik admin.
  - `modules` - master modul management.
  - `roles` - role/user management.
  - `reports` - pengelolaan pengaduan/report.
- `resources/views/display` - halaman display public data.
- `resources/views/auth` - halaman login dan autentikasi.
- `resources/views/layouts` - layout dasar Blade.

## Backend Laravel

- `app/Http/Controllers/Admin` - controller untuk dashboard admin dan manajemen data.
- `app/Http/Controllers/Client` - controller untuk dashboard client/user.
- `app/Http/Controllers/PublicDisplay` - controller untuk display public.
- `app/Http/Controllers/Auth` - controller login/autentikasi.
- `app/Http/Requests/Admin` - validasi form admin.
- `app/Http/Requests/Client` - validasi form client.
- `app/Models/Inventory` - model data website, server, database, dan guide/docs.
- `app/Models/Reports` - model pengaduan/report.
- `app/Services/Dashboard` - service statistik dashboard.
- `app/Services/Notification` - service notifikasi expired/down/discontinue.
- `app/Services/Monitoring` - service status website/server/database.
- `app/Services/Reports` - service report/pengaduan.
- `app/Policies` - aturan akses berdasarkan role.

## Asset Dan Upload

- `resources/js/pages/admin` - JavaScript halaman admin.
- `resources/js/pages/client` - JavaScript halaman client.
- `resources/js/pages/display` - JavaScript halaman display.
- `resources/css/pages` - CSS per halaman.
- `public/uploads/websites` - thumbnail website.
- `public/uploads/servers` - thumbnail server.
- `public/uploads/guides` - thumbnail guide/docs.

## Modul Data Utama

- Website: expiry, status, name, address, server, thumbnail, database.
- Server: expiry, thumbnail, status, name, IP, username, password, root password.
- Database: name, username, password, status.
- Guide/Docs: thumbnail, title, content/text editor.
- Report: title, type, description, urgency, status/tindak lanjut.
