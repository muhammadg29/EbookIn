# EbookIn

Platform e-book subscription berbasis web dengan sistem donasi buku dan internal point economy.

## Tech Stack
- Laravel 12, PHP 8.2, MySQL 8
- Tailwind CSS, Alpine.js, Vite
- Midtrans Payment Gateway
- epub.js (EPUB Reader)

## Fitur Utama
- EPUB Reader dengan progress tracking dan pengaturan tampilan
- Ebook Katalog
- Integrasi Payment
- Subscription multi-tier via Midtrans atau poin
- Sistem donasi buku dengan reward poin
- Internal point wallet dengan audit ledger
- Admin dashboard
- Notifikasi real-time berbasis database

## Setup
1. Clone repo: `git clone https://github.com/muhammadg29/EbookIn.git`
2. Install dependencies: `composer install && npm install`
3. Copy env: `cp .env.example .env`
4. Generate key: `php artisan key:generate`
5. Setup database di `.env` lalu: `php artisan migrate`
6. Seed data: `php artisan db:seed --class=AdminSeeder`
7. Run: `php artisan serve` & `npm run dev`

## Screenshots App

### Landing Page
<img src="docs/images/Landing Page.png" width="900">

### Login Page
<img src="docs/images/Login.png" width="900">

### Register Page
<img src="docs/images/Register.png" width="900">

### Dashboard Page
<img src="docs/images/Dashboard.png" width="900">

### Donations Page
<img src="docs/images/Donations.png" width="900">

### Subscriptions Page
<img src="docs/images/Subscriptions.png" width="900">

### Detail Page
<img src="docs/images/Detail Book.png" width="900">

### Reader Page
<img src="docs/images/Reader.png" width="900">

### Dashboard Admin Page
<img src="docs/images/Dashboard Admin.png" width="900">