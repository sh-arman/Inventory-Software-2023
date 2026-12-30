# Inventory Software 2023

A web-based inventory and business management system for shops and small businesses, built with Laravel 8. It keeps products, purchases, sales, dues, expenses and bank transactions in one place, and one account can manage more than one business.

The landing page is in Bangla, and amounts are shown in Bangladeshi taka (৳).

## Features

**Inventory**
- Products with categories, brands and barcodes
- Purchases, stock view and stock adjustments
- Sale returns and purchase returns

**Sales**
- Point of sale (POS) screen with product and customer search
- Customer and supplier invoices
- Sale reports by product and date range, plus a combined sale and purchase report

**Accounts**
- Customer and supplier dues, with due collection
- Expenses, bank accounts and bank transactions
- Personal accounts with account heads
- Shop rent records

**People**
- Customers and suppliers
- Employees and attendance

**Administration**
- Multiple businesses per user
- Separate admin panel with roles and permissions
- SMS messages to customers, set up per business
- Personal document storage

## Tech stack

| Part | Used |
|---|---|
| Backend | PHP 7.3+ or 8.0+, Laravel 8 |
| Database | MySQL |
| Frontend | Blade, Bootstrap, jQuery, Laravel Mix |
| Roles and permissions | spatie/laravel-permission |
| Images and barcodes | intervention/image, milon/barcode |

## Installation

You need PHP, Composer, MySQL, and the PHP GD extension for images. Node.js is only needed to rebuild the frontend assets.

1. Clone the project and install its packages:

   ```bash
   git clone https://github.com/sh-arman/sh-arman-Inventory-Software-2023.git
   cd sh-arman-Inventory-Software-2023
   composer install
   ```

2. Create an empty MySQL database, then add a `.env` file in the project root:

   ```env
   APP_NAME=Inventory
   APP_ENV=local
   APP_KEY=
   APP_DEBUG=true
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=inventory
   DB_USERNAME=root
   DB_PASSWORD=

   # Optional: SMS provider account name, used to show the SMS balance
   SMS_CLIENT=
   ```

3. Create the upload folders, generate the app key, create the tables, add the starter data and start the server:

   ```bash
   mkdir -p public/uploads/employee_photos public/uploads/document_photos
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```

4. Open http://localhost:8000. The admin login is at `/admin/login`.

To rebuild the CSS and JavaScript, run `npm install` and then `npm run dev`.

## Before going live

- The seeders in `database/seeders` create demo user and admin accounts with simple passwords. Change those passwords first.
- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Never commit your `.env` file.

## Project structure

| Path | Contents |
|---|---|
| `app/Http/Controllers` | Business features |
| `app/Http/Controllers/Backend` | Admin panel |
| `app/Models` | Database models |
| `database/migrations`, `database/seeders` | Tables and starter data |
| `resources/views/Business` | Pages for each feature |
| `routes/web.php` | Web routes |

## Author

[sh-arman](https://github.com/sh-arman)
