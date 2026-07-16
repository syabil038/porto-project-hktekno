# Catatan Perubahan Progress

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
