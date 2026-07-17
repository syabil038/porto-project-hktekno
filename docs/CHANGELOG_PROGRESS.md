# Catatan Perubahan Progress

## 2026-07-17 - Grafik Monitoring Dinamis

### Perubahan

- Grafik 7-day service trend tidak lagi memakai angka statis.
- Public Display uptime summary tidak lagi dihitung hanya dari status saat ini, tetapi dari snapshot monitoring.
- Status Website, Server, dan Database dicatat ke snapshot harian.
- Saat admin create/update Website, Server, atau Database, snapshot hari ini ikut diperbarui.
- Saat dashboard/admin display dibuka, snapshot hari ini disinkronkan dari data aset terbaru.

### File Yang Diubah / Ditambahkan

- `database/migrations/2026_07_17_111500_create_service_status_snapshots_table.php` - tabel snapshot status harian.
- `app/Models/ServiceStatusSnapshot.php` - model snapshot monitoring.
- `app/Support/MonitoringSnapshotService.php` - service sinkron snapshot, trend 7 hari, uptime summary, dan last checked.
- `app/Http/Controllers/Admin/DashboardController.php` - mengirim `serviceTrend`, `uptimeSummary`, dan `lastCheckedAt`.
- `app/Http/Controllers/PublicDisplay/DisplayController.php` - mengirim uptime dan last checked dari snapshot.
- `app/Http/Controllers/Admin/WebsiteController.php` - mencatat snapshot setelah create/update website.
- `app/Http/Controllers/Admin/ServerController.php` - mencatat snapshot setelah create/update server.
- `app/Http/Controllers/Admin/DatabaseController.php` - mencatat snapshot setelah create/update database.
- `resources/views/admin/dashboard/index.blade.php` - grafik 7 hari membaca `serviceTrend`.
- `resources/views/display/index.blade.php` - uptime summary membaca `uptimeSummary`.
- `docs/PROJECT_TODO.md` - checklist grafik dinamis diperbarui.
- `docs/CHANGELOG_PROGRESS.md` - catatan progress ini.

### Verifikasi

- `php -l` untuk service, model, dan migration sukses.
- `php artisan migrate` sukses membuat tabel `service_status_snapshots`.
- `php artisan view:cache` sukses.
- `npm.cmd run build` sukses.
- Login admin lalu `/admin/dashboard` render 200 dan memuat `7-Day Status Trend`.
- `/display` render 200 dan memuat `Uptime summary`.
- Snapshot awal tersinkron: `snapshots=5 today=5`.

### Catatan

- Grafik historis mulai mengumpulkan data sejak migration ini berjalan. Hari-hari sebelum tabel dibuat belum punya histori, jadi grafik 7 hari akan makin akurat setelah data snapshot terkumpul beberapa hari.

## 2026-07-17 - Shortcut Report Kontekstual Client

### Perubahan

- Tombol `Buat Pengaduan` di halaman client Website, Server, Database, dan Guide sekarang membuka form report dengan query `type` sesuai halaman.
- Form `Buat Report` mengunci field Type jika datang dari shortcut modul, lalu menyimpan type lewat hidden input.
- Form `Buat Report` dari My Reports tetap menampilkan dropdown Type agar client bisa memilih manual.

### File Yang Diubah

- `app/Http/Controllers/Client/ReportController.php` - membaca query `type` dan hanya menerima type yang valid sebagai context.
- `resources/views/client/reports/create.blade.php` - type otomatis tampil sebagai field terkunci pada mode kontekstual.
- `resources/views/client/assets/index.blade.php` - tombol `Buat Pengaduan` mengirim type sesuai halaman.
- `docs/PROJECT_TODO.md` - checklist Create Report shortcut modul diperbarui.
- `docs/CHANGELOG_PROGRESS.md` - catatan progress ini.

### Verifikasi

- `php -l app/Http/Controllers/Client/ReportController.php` sukses.
- `php artisan view:cache` sukses.
- `/client/reports/create?type=website` tidak menampilkan dropdown Type dan punya hidden input `type=website`.
- `/client/reports/create` tetap menampilkan dropdown Type.
- Submit smoke report dari shortcut `type=server` berhasil redirect 302 dan tersimpan sebagai report server, lalu data smoke test dihapus.

## 2026-07-17 - Fix Sidebar Client Ke Halaman Modul

### Bug Yang Ditemukan

- Menu sidebar client untuk Website, Server, Database, dan Guide masih diarahkan ke `/display`.
- Penyebab: route client untuk modul read-only belum ada, sehingga saat revisi desain sebelumnya menu tersebut memakai fallback public display.

### File Yang Diubah / Ditambahkan

- `app/Http/Controllers/Client/AssetController.php` - controller read-only untuk Website, Server, Database, dan Guide client.
- `resources/views/client/assets/index.blade.php` - view reusable untuk list aset client, search/filter, pagination, dan guide published.
- `routes/web.php` - route `client.websites.index`, `client.servers.index`, `client.databases.index`, dan `client.guides.index`.
- `resources/views/layouts/app.blade.php` - sidebar client diarahkan ke route modul masing-masing.
- `docs/PROJECT_TODO.md` - checklist halaman client read-only diperbarui.
- `docs/CHANGELOG_PROGRESS.md` - catatan progress ini.

### Aturan

- Halaman client bersifat read-only.
- Server client tidak menampilkan IP, username, password, atau root password.
- Database client tidak menampilkan username atau password.
- Guide client hanya menampilkan status `published`; draft tetap hanya untuk admin/super admin.

## 2026-07-17 - Revisi Desain HKTekno Infrastructure Control Center

### Checklist Yang Diupdate

- Layout sidebar/topbar direvisi mengikuti PDF client.
- Dashboard admin dibuat lebih kuat sebagai infrastructure control center.
- Dashboard client dibuat berbeda dari admin dan fokus ke layanan milik client.
- Public Display diubah menjadi public status screen, tanpa Guide, Report, IP, dan data internal.
- Login diubah menjadi layout dua kolom dengan brand message dan feature list.
- Design System ditambah motif node/grid dan Electric Cyan.

### File Yang Diubah

- `resources/views/layouts/app.blade.php` - sidebar digrup menjadi Overview, Infrastructure, Operations, Management, Public; logo HK memakai motif node; topbar dibuat compact dengan breadcrumb, search, notification icon, dan profile.
- `resources/css/app.css` - style tambahan untuk HK node logo, active sidebar line, topbar search, control panel, health ring, progress bar, trend bar, timeline, dan public status shell.
- `resources/views/components/lucide.blade.php` - icon Lucide tambahan untuk search, bell, user, plus, clock, check, alert, network, layers, dan arrow.
- `resources/views/admin/dashboard/index.blade.php` - dashboard admin menjadi greeting control center, KPI card, overall health, 7-day trend, expiration monitoring, latest ticket, service inventory, dan activity timeline.
- `resources/views/client/dashboard/index.blade.php` - dashboard client menjadi service center dengan compact alerts, my services cards, quick actions, report progress, dan recent reports.
- `resources/views/display/index.blade.php` - public display menjadi standalone status page dengan dark header, overall status, uptime summary, live services, incident history, dan footer login kecil.
- `app/Http/Controllers/PublicDisplay/DisplayController.php` - query Guide dihapus dari public display.
- `resources/views/auth/login.blade.php` - login dua kolom dengan feature list dan pesan seeder dihapus.
- `docs/PROJECT_TODO.md` - checklist revisi desain dan status pengerjaan diperbarui.
- `docs/CHANGELOG_PROGRESS.md` - catatan progress ini.

### Verifikasi

- `npm.cmd run build` sukses.
- `php artisan view:cache` sukses.
- `/display` render 200.
- `/login` render 200.
- Login `admin@hktekno.test` lalu `/admin/dashboard` render 200 dan memuat `Infrastructure Control Center`.
- Login `client@hktekno.test` lalu `/client/dashboard` render 200 dan memuat `Client Service Center`.
- `/display` tidak mengandung `Report`, IP `46.168.121.100`, atau `Guide`.

## 2026-07-13 - Database, Auth, Role & Permission

### Checklist Yang Diupdate

- Setup Database: selesai.
- Setup Authentication: selesai untuk login/logout dasar.
- Setup Role & Permission: selesai untuk tabel, model, seeder, middleware.
- Setup Routing: diperbarui dengan route auth dan route dashboard protected.
- Authentication Login, Logout, Middleware, Role Redirect: selesai.
- Permission Management: sebagian selesai, UI belum.

### File Yang Diubah / Ditambahkan

- `database/migrations/0001_01_01_000000_create_users_table.php` - dibuat aman untuk database lama yang sudah punya tabel `users`.
- `database/migrations/2026_07_13_120000_add_access_fields_to_users_table.php` - tambah `is_active` dan `last_login_at`.
- `database/migrations/2026_07_13_120100_create_roles_and_permissions_tables.php` - tabel `roles`, `permissions`, pivot role-permission, pivot user-role.
- `database/migrations/2026_07_13_120200_create_project_inventory_tables.php` - setup/penyesuaian tabel `servers`, `database_connections`, `websites`, `guides`.
- `database/migrations/2026_07_13_120300_create_reports_and_notifications_tables.php` - setup/penyesuaian `reports`, `report_replies`, `portal_notifications`, `activity_logs`.
- `database/seeders/DatabaseSeeder.php` - seed admin, user, role, permission, dan data awal modul.
- `app/Models/User.php` - relasi role/report/notification dan helper role/permission.
- `app/Models/Role.php` - model role.
- `app/Models/Permission.php` - model permission.
- `app/Models/Server.php` - model server.
- `app/Models/ProjectDatabase.php` - model untuk tabel `database_connections`.
- `app/Models/Website.php` - model website.
- `app/Models/Guide.php` - model guide.
- `app/Models/Report.php` - model report.
- `app/Models/ReportReply.php` - model reply report.
- `app/Models/PortalNotification.php` - model notifikasi portal.
- `app/Models/ActivityLog.php` - model activity log.
- `app/Http/Requests/Auth/LoginRequest.php` - validasi login.
- `app/Http/Controllers/Auth/AuthenticatedSessionController.php` - login, logout, role redirect.
- `app/Http/Middleware/EnsureUserHasRole.php` - middleware role.
- `app/Http/Middleware/EnsureUserHasPermission.php` - middleware permission.
- `bootstrap/app.php` - alias middleware `role` dan `permission`.
- `routes/web.php` - route login/logout, dashboard protected, display publik.
- `resources/views/auth/login.blade.php` - halaman login.
- `resources/views/layouts/app.blade.php` - navbar menyesuaikan status login dan role.
- `app/Support/PortalDemoData.php` - dashboard membaca database jika tabel tersedia.
- `app/Support/PortalDemoData.php` - fallback ke data demo jika schema database tidak bisa dibaca pada environment test.
- `tests/Feature/ExampleTest.php` - test disesuaikan dengan auth redirect dan public display.
- `docs/PROJECT_TODO.md` - checklist project resmi.
- `docs/CHANGELOG_PROGRESS.md` - catatan perubahan progress.

### Akun Awal

- Super Admin: `superadmin@hktekno.test` / `password`
- Admin: `admin@hktekno.test` / `password`
- User: `client@hktekno.test` / `password`

## 2026-07-14 - Migrasi Role & Permission Ke Spatie

### Checklist Yang Diupdate

- Setup Role & Permission: tetap selesai, sekarang memakai Laravel Spatie.
- Permission Management: backend Spatie selesai, UI belum.

### Role Dan Akses

- `super admin`: Dashboard, Website, Server, Database, Guide, Report, Users, Roles & Permissions, Notifications.
- `admin`: Dashboard, Website, Server, Database, Guide, Report, Notifications.
- `client`: Dashboard, Website, Server, Database, Guide, My Reports, Notifications.

### File Yang Diubah / Ditambahkan

- `composer.json` dan `composer.lock` - menambahkan `spatie/laravel-permission`.
- `config/permission.php` - konfigurasi Spatie hasil publish.
- `database/migrations/2026_07_14_015130_create_permission_tables.php` - migration Spatie dibuat adaptif untuk tabel role/permission lama.
- `database/migrations/2026_07_14_015500_make_spatie_metadata_columns_nullable.php` - membuat metadata role/permission kompatibel dengan seeder Spatie.
- `database/migrations/2026_07_13_120100_create_roles_and_permissions_tables.php` - migration custom role/permission dinonaktifkan untuk database baru.
- `database/seeders/DatabaseSeeder.php` - seeder memakai model Spatie dan membuat 3 role final.
- `app/Models/User.php` - memakai trait `Spatie\Permission\Traits\HasRoles`.
- `app/Http/Controllers/Auth/AuthenticatedSessionController.php` - role redirect memakai `super admin` dan `admin`.
- `routes/web.php` - middleware role disesuaikan untuk `super admin`, `admin`, `client`.
- `resources/views/layouts/app.blade.php` - menu admin tampil untuk `super admin` dan `admin`.
- `app/Models/Role.php` - dihapus, diganti model Spatie.
- `app/Models/Permission.php` - dihapus, diganti model Spatie.

### Akun Awal

- Super Admin: `superadmin@hktekno.test` / `password`
- Admin: `admin@hktekno.test` / `password`
- Client: `client@hktekno.test` / `password`

## 2026-07-15 - Website Management

### Checklist Yang Diupdate

- Website Management: List, Detail, Create, Edit, Delete, Upload Thumbnail, Search, Filter, Pagination selesai.
- UI Component: Search Box, Confirm Delete, Empty State, Pagination sebagian selesai lewat Website Management.
- Table Component: Filtering, Search, Action Button sebagian selesai lewat Website Management.

### File Yang Diubah / Ditambahkan

- `app/Http/Controllers/Admin/WebsiteController.php` - CRUD website, search, filter, pagination, upload thumbnail.
- `app/Http/Requests/Admin/WebsiteStoreRequest.php` - validasi create website.
- `app/Http/Requests/Admin/WebsiteUpdateRequest.php` - validasi update website.
- `routes/web.php` - route Website Management dengan middleware role dan permission Spatie.
- `resources/views/admin/modules/websites/index.blade.php` - list website, search, filter, pagination, action button.
- `resources/views/admin/modules/websites/show.blade.php` - detail website.
- `resources/views/admin/modules/websites/create.blade.php` - halaman create website.
- `resources/views/admin/modules/websites/edit.blade.php` - halaman edit website.
- `resources/views/admin/modules/websites/_form.blade.php` - form reusable create/edit dan upload thumbnail.
- `resources/views/admin/modules/websites/_status-badge.blade.php` - badge status website.
- `resources/views/layouts/app.blade.php` - link Website untuk admin/super admin.
- `resources/views/admin/dashboard/index.blade.php` - modul Website diarahkan ke Website Management.

### Verifikasi

- `php artisan route:list --except-vendor` menampilkan 7 route Website Management.
- `php artisan test` sukses, 4 passed.
- `npm.cmd run build` sukses.
- HTTP render setelah login admin:
  - `GET /admin/websites` -> 200.
  - `GET /admin/websites/create` -> 200.
  - `GET /admin/websites/1` -> 200.
  - `GET /admin/websites/1/edit` -> 200.
- Uji create/delete website lewat HTTP sukses; data uji dibuat lalu soft delete.

## 2026-07-15 - Server & Database Management

### Checklist Yang Diupdate

- Server Management: List, Detail, Create, Edit, Delete, Search, Filter, Pagination selesai.
- Database Management: List, Detail, Create, Edit, Delete, Search, Filter selesai.
- UI Component: Textarea, Select, Search Box, Confirm Delete, Empty State, Pagination diperluas ke Server/Database.
- Table Component: Data Table, Filtering, Search, Action Button diperluas ke Server/Database.

### File Yang Diubah / Ditambahkan

- `app/Http/Controllers/Admin/ServerController.php` - CRUD server, search, filter, pagination.
- `app/Http/Controllers/Admin/DatabaseController.php` - CRUD database, search, filter, pagination.
- `app/Http/Requests/Admin/ServerStoreRequest.php` - validasi create server.
- `app/Http/Requests/Admin/ServerUpdateRequest.php` - validasi update server.
- `app/Http/Requests/Admin/DatabaseStoreRequest.php` - validasi create database.
- `app/Http/Requests/Admin/DatabaseUpdateRequest.php` - validasi update database.
- `app/Models/ProjectDatabase.php` - relasi `website()` untuk database yang dipilih langsung dari form.
- `routes/web.php` - route Server Management dan Database Management dengan middleware Spatie.
- `resources/views/admin/modules/servers/*` - halaman list, detail, create, edit, form, dan status badge server.
- `resources/views/admin/modules/databases/*` - halaman list, detail, create, edit, form, dan status badge database.
- `resources/views/layouts/app.blade.php` - link Server dan Database untuk admin/super admin.
- `resources/views/admin/dashboard/index.blade.php` - tombol `Tambah Data` dihapus; master modul Server dan Database menjadi link.
- `docs/PROJECT_TODO.md` - checklist Server/Database Management selesai.
- `docs/CHANGELOG_PROGRESS.md` - catatan progress ini.

### Verifikasi

- `php artisan route:list --except-vendor` menampilkan 28 route termasuk Server dan Database Management.
- `php -l` untuk `ServerController.php` dan `DatabaseController.php` sukses.
- `php artisan test` sukses, 4 passed.
- `npm.cmd run build` sukses.
- HTTP render setelah login admin:
  - `GET /admin/servers` -> 200.
  - `GET /admin/servers/create` -> 200.
  - `GET /admin/databases` -> 200.
  - `GET /admin/databases/create` -> 200.
- Uji create/delete server lewat HTTP sukses; data uji dibuat lalu soft delete.
- Uji create/delete database lewat HTTP sukses; data uji dibuat lalu soft delete.

## 2026-07-15 - Perbedaan Tampilan Admin Dan Super Admin

### Perubahan

- `resources/views/layouts/app.blade.php` - menampilkan badge role login di navbar.
- `resources/views/layouts/app.blade.php` - menu Users dan Roles & Permissions hanya muncul untuk `super admin`.
- `resources/views/admin/dashboard/index.blade.php` - master modul Users dan Roles & Permissions hanya muncul untuk `super admin`.

### Catatan

- Halaman Users dan Roles & Permissions belum dibuat, jadi menu tersebut masih berupa penanda akses super admin.
- Admin tetap hanya melihat modul operasional: Website, Server, Database, Guide, Report, Notifications.

## 2026-07-15 - Guide & Report Management

### Checklist Yang Diupdate

- Guide Management: CRUD Guide, Upload Thumbnail, Rich Text Editor, Publish/Draft selesai.
- Report User: Create Report, List My Report, Detail Report selesai.
- Report Admin: Pending Report, Approve Report, Reject Report, Change Status, Reply Report, Resolved Report selesai.

### File Yang Diubah / Ditambahkan

- `app/Http/Controllers/Admin/GuideController.php` - CRUD guide, upload thumbnail, publish/draft.
- `app/Http/Controllers/Admin/ReportController.php` - approve, reject, change status, reply, resolve report.
- `app/Http/Controllers/Client/ReportController.php` - user create report, list my report, detail, reply.
- `app/Http/Requests/Admin/GuideStoreRequest.php` - validasi create guide.
- `app/Http/Requests/Admin/GuideUpdateRequest.php` - validasi update guide.
- `app/Http/Requests/Admin/ReportReplyRequest.php` - validasi admin reply.
- `app/Http/Requests/Admin/ReportStatusRequest.php` - validasi ubah status report.
- `app/Http/Requests/Client/ReportStoreRequest.php` - validasi user create report.
- `app/Http/Requests/Client/ReportReplyRequest.php` - validasi user reply.
- `app/Models/Report.php` - fillable dan cast untuk approve/response/status.
- `routes/web.php` - route Guide Management, Admin Report Management, dan Client My Reports.
- `resources/views/admin/modules/guides/*` - list, detail, create, edit, form rich text, badge status.
- `resources/views/admin/reports/*` - list report, detail, approve/reject/status/reply/resolve.
- `resources/views/client/reports/*` - list my report, create report, detail/reply.
- `resources/views/layouts/app.blade.php` - menu Guide, Report, dan My Reports.
- `resources/views/admin/dashboard/index.blade.php` - master modul Guide dan Report menjadi link.
- `resources/views/client/dashboard/index.blade.php` - tombol Buat Pengaduan menuju form report.
- `docs/PROJECT_TODO.md` - checklist Guide dan Report selesai.
- `docs/CHANGELOG_PROGRESS.md` - catatan progress ini.

### Verifikasi

- `php -l` untuk `GuideController.php`, `Admin/ReportController.php`, dan `Client/ReportController.php` sukses.
- `php artisan route:list --except-vendor` sukses, total 47 route.
- `php artisan test` sukses, 4 passed.
- `npm.cmd run build` sukses.
- HTTP render setelah login admin:
  - `GET /admin/guides` -> 200.
  - `GET /admin/guides/create` -> 200.
  - `GET /admin/reports` -> 200.
- HTTP render setelah login client:
  - `GET /client/reports` -> 200.
  - `GET /client/reports/create` -> 200.
- Uji create guide draft lewat HTTP sukses; detail guide -> 200.
- Uji user create report lewat HTTP sukses; detail report client/admin -> 200.
- Uji admin approve, reply, resolve report lewat HTTP sukses; status menjadi `resolved`.
- Uji admin reject report lewat HTTP sukses; status menjadi `rejected`.

## 2026-07-16 - Akses Admin/Super Admin Dan Super Admin Management

### Checklist Yang Diupdate

- User Management: List, Detail, Create, Edit, Delete, Active/Inactive, Reset Password selesai.
- Role Management: List, Create, Edit, Delete, Permission Management selesai.

### File Yang Diubah / Ditambahkan

- `routes/web.php` - route client dashboard dan my reports dibatasi hanya role `client`.
- `routes/web.php` - route Users dan Roles & Permissions ditambahkan khusus `super admin`.
- `resources/views/layouts/app.blade.php` - link Client/My Reports hanya tampil untuk client; Users/Roles menjadi link untuk super admin.
- `resources/views/admin/dashboard/index.blade.php` - modul Users dan Roles & Permissions menjadi link.
- `app/Http/Controllers/Admin/UserController.php` - CRUD user, active/inactive, reset password.
- `app/Http/Controllers/Admin/RoleController.php` - CRUD role dan permission management.
- `app/Http/Requests/Admin/UserStoreRequest.php` - validasi create user.
- `app/Http/Requests/Admin/UserUpdateRequest.php` - validasi update user.
- `app/Http/Requests/Admin/UserResetPasswordRequest.php` - validasi reset password.
- `app/Http/Requests/Admin/RoleStoreRequest.php` - validasi create role.
- `app/Http/Requests/Admin/RoleUpdateRequest.php` - validasi update role.
- `resources/views/admin/users/*` - list, detail, create, edit, form user.
- `resources/views/admin/roles/*` - list, detail, create, edit, form role/permission.
- `docs/PROJECT_TODO.md` - checklist User Management dan Role Management selesai.
- `docs/CHANGELOG_PROGRESS.md` - catatan progress ini.

### Verifikasi

- `php -l` untuk `UserController.php` dan `RoleController.php` sukses.
- `php artisan route:list --except-vendor` sukses, total 62 route.
- `php artisan test` sukses, 4 passed.
- `npm.cmd run build` sukses.
- Akses role:
  - Admin ke `/client/dashboard` -> 403.
  - Super admin ke `/client/dashboard` -> 403.
  - Client ke `/client/dashboard` -> 200.
  - Super admin ke `/admin/users` -> 200.
  - Super admin ke `/admin/roles` -> 200.
  - Admin ke `/admin/users` -> 403.
  - Admin ke `/admin/roles` -> 403.

## 2026-07-16 - Guide Published Di Display Dan Hapus Thumbnail

### Perubahan

- `app/Http/Controllers/PublicDisplay/DisplayController.php` - mengambil guide dengan status `published` untuk public display.
- `resources/views/display/index.blade.php` - menampilkan section Guide / Docs yang hanya berisi guide published.
- `app/Http/Requests/Admin/GuideUpdateRequest.php` - menambahkan validasi `remove_thumbnail`.
- `app/Http/Controllers/Admin/GuideController.php` - edit guide bisa hapus thumbnail lama atau mengganti dengan thumbnail baru.
- `resources/views/admin/modules/guides/_form.blade.php` - checkbox hapus thumbnail muncul saat edit guide yang sudah punya thumbnail.

### Aturan

- Guide `draft` hanya terlihat di Guide Management admin/super admin.
- Guide `published` terlihat di Guide Management dan Public Display.

### Verifikasi

- `php -l` untuk `DisplayController.php`, `GuideController.php`, dan `GuideUpdateRequest.php` sukses.
- `npm.cmd run build` sukses.
- Query Laravel menunjukkan guide aktif: 1 draft dan 1 published.
- `/display` menampilkan section Guide / Docs dengan 1 guide published.
- Guide published yang sudah soft-delete tidak tampil di `/display`.
- `php artisan test` belum bisa selesai karena PHP test environment belum mengaktifkan driver `pdo_sqlite` untuk database SQLite in-memory.

## 2026-07-16 - Notifikasi Expired 30 Hari Dan Reply Report

### Checklist Yang Diupdate

- Notification List selesai.
- Mark as Read selesai.
- Expired Notification selesai.
- Warning Notification selesai.
- Website dan Server Detect 30 Days Before Expired selesai.
- Warning Popup ditandai parsial karena saat ini tampil sebagai panel notifikasi dashboard, belum modal popup permanen.

### File Yang Diubah / Ditambahkan

- `app/Support/PortalNotificationService.php` - service pusat untuk sinkronisasi notifikasi expired, membuat notifikasi reply/update report, dan mark report notification sebagai read.
- `app/Http/Controllers/NotificationController.php` - endpoint mark as read lalu redirect ke detail terkait.
- `routes/web.php` - route `notifications.read`.
- `app/Http/Controllers/Client/DashboardController.php` - sinkronisasi expired warning dan kirim unread notification ke dashboard client.
- `app/Http/Controllers/Admin/DashboardController.php` - sinkronisasi expired warning dan kirim unread notification ke dashboard admin/super admin.
- `app/Http/Controllers/Client/ReportController.php` - reply client membuat notifikasi untuk admin/super admin; membuka report menandai notifikasi report sebagai read.
- `app/Http/Controllers/Admin/ReportController.php` - reply/update/approve/reject/resolve membuat notifikasi untuk client; membuka report menandai notifikasi report sebagai read.
- `resources/views/client/dashboard/index.blade.php` - panel notifikasi memakai unread notification, bukan data server demo.
- `resources/views/admin/dashboard/index.blade.php` - panel notifikasi unread untuk admin/super admin.
- `docs/PROJECT_TODO.md` - checklist notifikasi dan expired monitoring diperbarui.
- `docs/CHANGELOG_PROGRESS.md` - catatan progress ini.

### Aturan

- Notifikasi expired hanya dibuat untuk website/server dengan `expires_at` maksimal 30 hari dari hari ini, termasuk yang sudah lewat.
- Website/server yang expired-nya masih lebih dari 30 hari tidak masuk notifikasi.
- Notifikasi yang sudah dibaca punya `read_at` dan tidak tampil lagi di dashboard.
- Reply report dari admin/super admin membuat notifikasi untuk client.
- Reply report dari client membuat notifikasi untuk admin dan super admin.
- Membuka detail report otomatis menandai notifikasi report terkait sebagai sudah dibaca.

### Verifikasi

- `php -l` untuk service, notification controller, dashboard controller, dan report controller sukses.
- Sinkronisasi expired membuat notifikasi untuk `portofolio` 2026-06-24, `SG-Web-01` 2026-08-04, dan `bkfbsdfsdf.co.id` 2026-07-15.
- Data `sdfsdfsdd` 2026-09-11 tidak masuk notifikasi karena lebih dari 30 hari.
- Mark as read berhasil menghapus notifikasi dari daftar unread.
- Notifikasi reply report berhasil dibuat untuk client, lalu hilang setelah report dibuka.
- `php artisan route:list --except-vendor` sukses, total 63 route.

## 2026-07-16 - Simplifikasi Dashboard Admin

### Perubahan

- `resources/views/admin/dashboard/index.blade.php` - kartu `Master modul` dihapus karena navigasi modul sudah ada di sidebar.
- `resources/views/admin/dashboard/index.blade.php` - kartu `Report management` lama dihapus.
- `resources/views/admin/dashboard/index.blade.php` - report aktif dipindahkan ke panel `Notifikasi & report action` bersama notifikasi.
- `app/Http/Controllers/Admin/DashboardController.php` - dashboard mengambil report aktif (`pending`, `in_progress`) dari database untuk panel action.
- `docs/CHANGELOG_PROGRESS.md` - catatan progress ini.

### Verifikasi

- `php -l app/Http/Controllers/Admin/DashboardController.php` sukses.
- `npm.cmd run build` sukses.
- `/admin/dashboard` render 200 setelah login admin.
- Teks lama `Master modul` dan `Report management` tidak muncul lagi di dashboard.
- Panel baru `report action` dan counter `report aktif` muncul.

## 2026-07-17 - Full Smoke Test Dan Fix Edit Website

### Bug Yang Ditemukan

- `app/Http/Controllers/Admin/WebsiteController.php` - halaman edit Website error 500.
- Penyebab: `formData()` memakai method `orWhereKey()` yang tidak tersedia pada Eloquent Builder di versi Laravel project ini.
- Fix: diganti menjadi `orWhere('id', $website->database_connection_id)`.

### Area Yang Dites

- Public Display.
- Auth dan role access untuk admin, super admin, client.
- Server Management create/update/show/delete.
- Database Management create/update/show/delete.
- Website Management create/update/show/delete.
- Guide Management create draft, sanitizer content, publish, tampil di display, delete.
- Report flow client create, admin approve, admin reply, resolve, lock reply closed.
- Lock transisi status report invalid.
- Notification mark as read.
- Super admin User Management create/update/reset password/delete.
- Super admin Role Management create/update/delete.

### Verifikasi

- Smoke test HTTP final: `FAILED_COUNT=0`.
- Build frontend `npm.cmd run build` sukses.
- `php -l app/Http/Controllers/Admin/WebsiteController.php` sukses.
- Data smoke test aktif setelah cleanup: server/database/website/guide/report/user/role = 0.
- `php artisan test` masih gagal karena environment test belum mengaktifkan driver `pdo_sqlite` untuk SQLite in-memory, bukan karena bug aplikasi.

## 2026-07-16 - Revisi Keamanan, Public Display, Report, Guide, Relasi Database

### Checklist Yang Diupdate

- Enkripsi password server selesai.
- Enkripsi password database selesai.
- Public Display tidak menampilkan Report dan IP server.
- Transisi status Report dikunci.
- Reply untuk report closed dikunci.
- Content Guide disanitasi.
- Relasi Website-Database ditetapkan satu sumber melalui `websites.database_connection_id`.

### File Yang Diubah / Ditambahkan

- `app/Models/Server.php` - cast `password` dan `root_password` menjadi encrypted.
- `app/Models/ProjectDatabase.php` - cast `password` menjadi encrypted dan relasi menjadi `hasOne website`.
- `database/migrations/2026_07_16_021500_encrypt_credentials_and_normalize_database_relation.php` - enkripsi credential lama, migrasi relasi lama, cleanup duplikat, unique index `database_connection_id`.
- `database/migrations/2026_07_16_022000_sanitize_existing_guide_content.php` - sanitasi content guide yang sudah ada.
- `app/Http/Controllers/Admin/ServerController.php` - update password hanya jika field diisi.
- `app/Http/Controllers/Admin/DatabaseController.php` - update password hanya jika field diisi dan relasi memakai `website`.
- `app/Http/Controllers/Admin/WebsiteController.php` - dropdown database hanya menampilkan database yang belum dipakai atau database milik website yang sedang diedit.
- `app/Http/Requests/Admin/WebsiteStoreRequest.php` dan `WebsiteUpdateRequest.php` - validasi satu database hanya untuk satu website aktif.
- `resources/views/admin/modules/servers/_form.blade.php` dan `show.blade.php` - password tidak diprefill dan detail hanya menampilkan status tersimpan terenkripsi.
- `resources/views/admin/modules/databases/_form.blade.php`, `index.blade.php`, dan `show.blade.php` - field relasi website dihapus dari form database, password tidak diprefill, relasi tampil satu website.
- `app/Http/Controllers/PublicDisplay/DisplayController.php` - statistik Report difilter dari public display.
- `resources/views/display/index.blade.php` - IP server tidak ditampilkan di public display.
- `resources/views/layouts/app.blade.php` - subtitle global dibuat netral agar public display tidak menyebut Report.
- `app/Http/Controllers/Admin/ReportController.php` - aturan transisi status dan lock reply untuk report closed.
- `app/Http/Controllers/Client/ReportController.php` - lock reply untuk report closed.
- `resources/views/admin/reports/show.blade.php` dan `resources/views/client/reports/show.blade.php` - tombol/form disembunyikan sesuai status report.
- `app/Support/GuideContentSanitizer.php` - sanitizer HTML guide.
- `app/Http/Controllers/Admin/GuideController.php` - sanitasi content saat create/update guide.
- `docs/PROJECT_TODO.md` - checklist revisi keamanan dan aturan bisnis ditambahkan.
- `docs/CHANGELOG_PROGRESS.md` - catatan progress ini.

### Aturan

- Credential server/database disimpan terenkripsi dan tidak diprefill di form edit.
- Password lama tetap dipertahankan jika field password edit dikosongkan.
- Public Display hanya menampilkan summary Website, Server, Database, dan Guide; Report dan IP server tidak tampil.
- Transisi Report:
  - `pending` -> `in_progress` atau `rejected`.
  - `in_progress` -> `resolved` atau `rejected`.
  - `rejected` dan `resolved` adalah closed/terminal.
- Report closed tidak bisa direply client maupun admin.
- Guide hanya menyimpan tag HTML aman yang dibutuhkan editor sederhana; script/style/attribute event dibuang.
- Relasi Website-Database satu-ke-satu lewat `websites.database_connection_id`.

### Verifikasi

- `php -l` untuk model, controller, service sanitizer, dan migration sukses.
- `php artisan migrate` sukses.
- Raw database menunjukkan password server/database tersimpan sebagai payload terenkripsi.
- Encrypted cast Laravel bisa membaca credential (`server-ok|database-ok`).
- Unique index `websites_database_connection_id_unique` sudah dibuat.
- `/display` tidak mengandung kata `Report` dan tidak menampilkan IP server `46.168.121.100`.
- Sanitizer mengubah `<p onclick=alert(1)>Halo</p><script>alert(1)</script><strong>Ok</strong>` menjadi `<p>Halo</p><strong>Ok</strong>`.
- `php artisan route:list --except-vendor` sukses, total 63 route.
- `npm.cmd run build` sukses.
- `php artisan test` masih gagal karena PHP test environment belum mengaktifkan driver `pdo_sqlite` untuk SQLite in-memory.

## 2026-07-16 - Modern Infrastructure Dashboard Design

### Checklist Yang Diupdate

- Setup Layout Admin selesai.
- Setup Layout User selesai.
- Setup Public Display selesai.
- Setup Sidebar selesai.
- Setup Navbar selesai.
- Button, Input, Textarea, Select, Badge Status, dan Card naik ke design system modern.
- Design System baru ditambahkan ke checklist.

### File Yang Diubah / Ditambahkan

- `resources/css/app.css` - token warna, font Inter/Plus Jakarta Sans, radius 12px, shadow, focus state, status color, sidebar/nav styles, dan micro-interaction.
- `resources/views/components/lucide.blade.php` - komponen icon Lucide inline untuk navigasi.
- `resources/views/layouts/app.blade.php` - layout authenticated dengan sidebar enterprise, topbar modern, mobile nav, role context, dan guest header.
- `resources/views/admin/modules/websites/_status-badge.blade.php` - status badge memakai palette baru.
- `resources/views/admin/modules/servers/_status-badge.blade.php` - status badge memakai palette baru.
- `resources/views/admin/modules/databases/_status-badge.blade.php` - status badge memakai palette baru.
- `resources/views/admin/modules/guides/_status-badge.blade.php` - status badge memakai palette baru.
- `resources/views/admin/reports/_status-badge.blade.php` - status badge memakai palette baru.
- `docs/PROJECT_TODO.md` - checklist layout/UI/design system diperbarui.
- `docs/CHANGELOG_PROGRESS.md` - catatan progress ini.

### Aturan Desain

- Konsep: clean, spacious, calm, trust, monitoring, enterprise.
- Primary `#0F172A`, secondary `#334155`, background `#F8FAFC`, card `#FFFFFF`, border `#E2E8F0`, accent `#2563EB`.
- Status: online `#22C55E`, warning `#F59E0B`, down `#EF4444`, maintenance `#8B5CF6`, expired `#F97316`.
- Heading memakai Plus Jakarta Sans, body/data memakai Inter.
- Radius standar 12px untuk card, button, input, table, modal-style surface, dan badge.
- Shadow ringan `0 1px 3px rgba(...)`.
- Hover button bergerak 2px; badge scale 1.02.

### Verifikasi

- `npm.cmd run build` sukses.
- `/display` render 200.
- Login admin lalu `/admin/dashboard` render 200.
- Dashboard authenticated memuat `app-sidebar` dan SVG icon.
- `php artisan route:list --except-vendor` sukses, total 63 route.
