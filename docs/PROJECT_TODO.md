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
- `[~]` Setup Layout Admin - layout awal dashboard admin sudah ada.
- `[~]` Setup Layout User - layout awal dashboard user sudah ada.
- `[~]` Setup Public Display - halaman awal display publik sudah ada.
- `[ ]` Setup Sidebar
- `[~]` Setup Navbar - navbar dasar sudah ada.
- `[x]` Setup Routing - route auth, dashboard, display.

## UI Component

- `[~]` Button - styling dasar sudah ada di layout/dashboard.
- `[~]` Input - tersedia di login.
- `[~]` Textarea - tersedia di Website, Server, Database Management.
- `[~]` Select - tersedia di Website, Server, Database Management.
- `[~]` Search Box - tersedia di Website, Server, Database Management.
- `[ ]` Modal
- `[~]` Confirm Delete - tersedia di delete Website, Server, Database.
- `[ ]` Loading
- `[~]` Empty State - tersedia di list Website, Server, Database.
- `[~]` Pagination - tersedia di list Website, Server, Database.
- `[~]` Badge Status - tersedia di dashboard/display.
- `[~]` Card - tersedia di dashboard/display.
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

- `[~]` Statistic Card - sudah tampil dari data database/fallback.
- `[~]` Total Website
- `[~]` Total Server
- `[~]` Total Database
- `[~]` Total Report
- `[x]` Website Expired - notifikasi hanya untuk expired/sisa maksimal 30 hari dan belum dibaca.
- `[x]` Server Expired - notifikasi hanya untuk expired/sisa maksimal 30 hari dan belum dibaca.
- `[~]` Recent Report
- `[ ]` Activity
- `[ ]` Popup Expired

## User Dashboard

- `[~]` Statistic
- `[~]` Website Status
- `[~]` Server Status
- `[ ]` Database Status
- `[x]` Notification - menampilkan unread expired warning dan update/reply report di dashboard.
- `[~]` My Report

## Website Management

- `[x]` List Website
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
- `[x]` Detail Server
- `[x]` Create Server
- `[x]` Edit Server
- `[x]` Delete Server
- `[x]` Search
- `[x]` Filter
- `[x]` Pagination

## Database Management

- `[x]` List Database
- `[x]` Detail Database
- `[x]` Create Database
- `[x]` Edit Database
- `[x]` Delete Database
- `[x]` Search
- `[x]` Filter

## Guide

- `[x]` List Guide
- `[x]` Detail Guide
- `[x]` Create Guide
- `[x]` Edit Guide
- `[x]` Delete Guide
- `[x]` Rich Text Editor
- `[x]` Upload Thumbnail

## Report

### User

- `[x]` Create Report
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

- `[~]` Summary Card
- `[~]` Website Status
- `[~]` Server Status
- `[~]` Last Update
- `[ ]` Auto Refresh

## Authentication

- `[x]` Login
- `[x]` Logout
- `[ ]` Forgot Password
- `[x]` Middleware
- `[x]` Role Redirect
