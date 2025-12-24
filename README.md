# Helpdesk Ticketing System

## Deskripsi Proyek
Aplikasi **Helpdesk Ticketing System** berbasis web yang dibangun menggunakan **Laravel 12** dan **PHP 8.4.3**.  
Aplikasi ini digunakan untuk menangani keluhan atau permintaan support dari karyawan (Employee) dan dikelola oleh IT Support.

Proyek ini dibuat untuk memenuhi **Technical Test Laravel Developer** dengan tema *Sistem Ticketing Helpdesk*.

---

## Database Schema (ERD)

![ERD Helpdesk Ticketing](docs/erd-helpdesk-ticketing.png)

## Teknologi yang Digunakan
- PHP 8.4.3
- Laravel 12
- Laravel Breeze (Authentication)
- MySQL / MariaDB
- Tailwind CSS (UI sederhana)

---

## Role & Hak Akses
### 1. Employee (User)
- Login ke sistem
- Membuat ticket baru
- Melihat **hanya ticket miliknya sendiri**
- Status awal ticket otomatis **Open**

### 2. IT Support
- Login ke sistem
- Melihat **semua ticket**
- Melakukan filter ticket berdasarkan:
  - Status (Open, On Progress, Resolved, Closed)
  - Tanggal pembuatan
  - Kategori
- Mengubah status ticket sesuai alur:
  - Open → On Progress → Resolved → Closed
- Memberikan catatan setiap update status

---

## Fitur Utama
- Pembuatan ticket dengan nomor unik (Ticket No)
- Manajemen status ticket
- Pencatatan riwayat ticket (Ticket History)
- Log perubahan status, catatan, dan attachment
- Relasi database menggunakan Eloquent ORM
- Seeder untuk data awal (User & Kategori Ticket)

---

## Alur Ticket
1. Employee membuat ticket → status **Open**
2. IT Support memproses ticket:
   - Open → On Progress
   - On Progress → Resolved
   - Resolved → Closed
3. Setiap perubahan tercatat di **ticket_histories**

---

## Struktur Database

### users
- id
- name
- email
- password
- role (employee / it_support)
- timestamps

### ticket_categories
- id
- name_categories
- timestamps

### tickets
- id
- ticket_no
- user_id (FK → users)
- category_id (FK → ticket_categories)
- title
- description
- status
- timestamps

### ticket_histories
- id
- ticket_id (FK → tickets)
- status_from
- status_to
- note
- attachment (opsional)
- created_by (FK → users)
- timestamps

---

## Relasi Antar Tabel
- User **hasMany** Ticket
- Ticket **belongsTo** User
- Ticket **belongsTo** TicketCategory
- Ticket **hasMany** TicketHistory
- TicketHistory **belongsTo** Ticket
- TicketHistory **belongsTo** User (created_by)

---

## Seeder
### TicketCategorySeeder
Data kategori awal:
- IT Support
- Hardware Issue
- Software Issue
- Network Problem
- General Inquiry

### UserSeeder
- 2 IT Support
- 2 Employee

---

## Cara Menjalankan Project (Local)
1. Clone repository
2. Masuk ke folder project
3. Install dependency:
   ```bash
   composer install
   ```
4. Copy file env:
   ```bash
   cp .env.example .env
   ```
5. Generate key:
   ```bash
   php artisan key:generate
   ```
6. Atur database di file `.env`
7. Jalankan migration & seeder:
   ```bash
   php artisan migrate --seed
   ```
8. Jalankan server:
   ```bash
   php artisan serve
   ```

---

## Output yang Diharapkan (Terpenuhi)
- ✅ Source code Laravel Project (GitHub)
- ✅ Migration files database
- ✅ Dokumentasi schema database (README & ERD)

---

## Catatan
Proyek ini dijalankan menggunakan **Laragon** pada environment local.

---
**Dibuat oleh:** Ahmad Ramzi Najwan
