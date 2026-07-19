# EbookIn

Platform e-book subscription berbasis web dengan sistem donasi buku dan internal point economy.

## Tech Stack
- Laravel 12, PHP 8.2, MySQL 8
- Tailwind CSS, Alpine.js, Vite
- Midtrans Payment Gateway
- epub.js (EPUB Reader)

## Fitur Utama
- EPUB Reader dengan progress tracking dan pengaturan tampilan
- Subscription multi-tier via Midtrans atau poin
- Sistem donasi buku dengan reward poin
- Internal point wallet dengan audit ledger
- Admin dashboard lengkap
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