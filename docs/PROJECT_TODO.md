# Project To Do - Portal Project HKTekno

Status:
- `[x]` selesai pondasi awal
- `[~]` sebagian selesai / butuh lanjut detail
- `[ ]` belum dikerjakan

## Setup Project

- `[x]` Setup Laravel
- `[~]` Setup Frontend (Vite/React) - Vite dan Tailwind sudah aktif, React belum dipasang.
- `[x]` Setup Database - migration modul inti, role, permission, seed awal.
- `[x]` Setup Authentication - login, logout, middleware guest/auth.
- `[x]` Setup Role & Permission - memakai Laravel Spatie, role `super admin`, `admin`, `client`, seeder permission, middleware role/permission.
- `[x]` Setup Layout Admin - modern infrastructure dashboard dengan sidebar enterprise.
- `[x]` Setup Layout User - modern infrastructure dashboard dengan sidebar enterprise.
- `[x]` Setup Public Display - public status screen khusus monitoring, tanpa data internal sensitif.
- `[x]` Setup Sidebar
- `[x]` Setup Navbar - topbar compact dengan breadcrumb, search, notification icon, dan profile entry.
- `[x]` Setup Routing - route auth, dashboard, display.

## UI Component

- `[x]` Button - radius 12px, primary/accent palette, hover micro-interaction 2px.
- `[x]` Input - radius 12px, border #E2E8F0, focus accent #2563EB.
- `[x]` Textarea - radius 12px, border #E2E8F0, focus accent #2563EB.
- `[x]` Select - radius 12px, border #E2E8F0, focus accent #2563EB.
- `[~]` Search Box - tersedia di Website, Server, Database Management.
- `[ ]` Modal
- `[~]` Confirm Delete - tersedia di delete Website, Server, Database.
- `[ ]` Loading
- `[~]` Empty State - tersedia di list Website, Server, Database.
- `[~]` Pagination - tersedia di list Website, Server, Database.
- `[x]` Badge Status - palette online/warning/down/maintenance/expired sesuai konsep.
- `[x]` Card - background putih, border #E2E8F0, radius 12px, shadow ringan.
- `[ ]` Toast Notification
- `[~]` Alert - alert error login sudah ada.

## Table Component

- `[~]` Data Table - tabel awal dashboard, Website, Server, Database Management.
- `[ ]` Sorting
- `[~]` Filtering - tersedia di Website, Server, Database Management.
- `[~]` Search - tersedia di Website, Server, Database Management.
- `[~]` Action Button - tersedia di Website, Server, Database Management.
- `[ ]` Export (jika ada)

## Admin Dashboard

- `[x]` Statistic Card - KPI card dengan icon, status summary, trend, dan top color line.
- `[~]` Total Website
- `[~]` Total Server
- `[~]` Total Database
- `[~]` Total Report
- `[x]` Website Expired - notifikasi hanya untuk expired/sisa maksimal 30 hari dan belum dibaca.
- `[x]` Server Expired - notifikasi hanya untuk expired/sisa maksimal 30 hari dan belum dibaca.
- `[x]` Recent Report - tampil sebagai ticket list aktif.
- `[x]` Activity - tampil sebagai system activity timeline dari notifikasi.
- `[x]` Grafik dinamis - 7-day trend memakai `service_status_snapshots`.
- `[ ]` Popup Expired

## User Dashboard

- `[x]` Statistic
- `[x]` Website Status
- `[x]` Server Status
- `[x]` Database Status - tersedia di halaman client read-only Database.
- `[x]` Notification - menampilkan unread expired warning dan update/reply report di dashboard.
- `[x]` My Report - progress indicator dan recent report.

## Website Management

- `[x]` List Website
- `[x]` Client Read-only Website List
- `[x]` Detail Website
- `[x]` Create Website
- `[x]` Edit Website
- `[x]` Delete Website
- `[x]` Upload Thumbnail
- `[x]` Search
- `[x]` Filter
- `[x]` Pagination

## Server Management

- `[x]` List Server
- `[x]` Client Read-only Server List
- `[x]` Detail Server
- `[x]` Create Server
- `[x]` Edit Server
- `[x]` Delete Server
- `[x]` Search
- `[x]` Filter
- `[x]` Pagination

## Database Management

- `[x]` List Database
- `[x]` Client Read-only Database List
- `[x]` Detail Database
- `[x]` Create Database
- `[x]` Edit Database
- `[x]` Delete Database
- `[x]` Search
- `[x]` Filter

## Guide

- `[x]` List Guide
- `[x]` Client Read-only Published Guide List
- `[x]` Detail Guide
- `[x]` Create Guide
- `[x]` Edit Guide
- `[x]` Delete Guide
- `[x]` Rich Text Editor
- `[x]` Upload Thumbnail

## Report

### User

- `[x]` Create Report
- `[x]` Create Report dari shortcut modul dengan type otomatis terkunci.
- `[x]` List My Report
- `[x]` Detail Report

### Admin

- `[x]` Pending Report
- `[x]` Approve Report
- `[x]` Reject Report
- `[x]` Change Status
- `[x]` Reply Report
- `[x]` Resolved Report

## User Management

- `[x]` List User
- `[x]` Detail User
- `[x]` Create User
- `[x]` Edit User
- `[x]` Delete User
- `[x]` Active / Inactive
- `[x]` Reset Password

## Role Management

- `[x]` List Role
- `[x]` Create Role
- `[x]` Edit Role
- `[x]` Delete Role
- `[x]` Permission Management

## Notification

- `[x]` Notification List
- `[x]` Mark as Read
- `[x]` Expired Notification
- `[x]` Warning Notification

## Expired Monitoring

### Website

- `[x]` Detect 30 Days Before Expired
- `[~]` Warning Popup - tampil sebagai panel notifikasi dashboard, belum modal popup permanen.
- `[x]` Detail Warning

### Server

- `[x]` Detect 30 Days Before Expired
- `[~]` Warning Popup - tampil sebagai panel notifikasi dashboard, belum modal popup permanen.
- `[x]` Detail Warning

## Public Display

- `[x]` Summary Card - berubah menjadi overall public health panel.
- `[x]` Website Status
- `[x]` Server Status - IP server tidak tampil di public display.
- `[x]` Last Update
- `[x]` Uptime dinamis - summary uptime memakai snapshot monitoring.
- `[ ]` Auto Refresh

## Authentication

- `[x]` Login
- `[x]` Logout
- `[ ]` Forgot Password
- `[x]` Middleware
- `[x]` Role Redirect

## Revisi Keamanan & Aturan Bisnis

- `[x]` Enkripsi password server.
- `[x]` Enkripsi password database.
- `[x]` Kunci transisi status report.
- `[x]` Kunci reply untuk report closed.
- `[x]` Sanitasi content Guide.
- `[x]` Satu relasi Website-Database melalui `websites.database_connection_id`.

## Design System

- `[x]` Konsep Modern Infrastructure Dashboard.
- `[x]` Revisi konsep HKTekno Infrastructure Control Center dari PDF client.
- `[x]` Sidebar menu grouping: Overview, Infrastructure, Operations, Management, Public.
- `[x]` Active menu dengan background blue transparent dan garis kiri cyan.
- `[x]` Topbar compact dengan search, notification icon, profile, tanpa badge tanggal/role besar.
- `[x]` Login dua kolom dengan brand message dan feature list.
- `[x]` Color palette primary, secondary, background, card, border, text, accent, dan status.
- `[x]` Electric Cyan sebagai warna identitas tambahan.
- `[x]` Font Plus Jakarta Sans untuk heading/elemen penting.
- `[x]` Font Inter untuk body/data.
- `[x]` Radius 12px untuk card, button, input, table, badge.
- `[x]` Shadow ringan `0 1px 3px rgba(...)`.
- `[x]` Sidebar dan navbar enterprise.
- `[x]` Lucide icon untuk navigasi utama.
- `[x]` Micro interaction hover 2px dan badge scale.
