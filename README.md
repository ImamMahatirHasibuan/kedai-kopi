# kedai-kopi

A full-stack coffee shop web ordering and management system built with **Laravel 11**, **MySQL**, and **Vanilla CSS/JS**. Designed for browsing menus, placing dine-in table orders, processing payments, and managing menus, orders, and users through a role-based admin dashboard.

## Technologies

- Laravel 11 (PHP 8.2+)
- MySQL
- Blade Templates
- Vanilla CSS3 & JavaScript

## Key Features

- **Menu Catalog & Public Pages:** Home showcase with featured items, categorized menu browsing (`coffee`, `noncoffee`, `snack`, `dessert`), about page, and contact form.
- **Guest & Member Cart + Table Ordering:** Shopping cart supporting both guests and authenticated users, dine-in table selection (`1–10`), order notes, and automatic 10% tax calculation.
- **Multi-Method Checkout & Payment Flow:** Structured payment processing supporting E-Wallet, Bank Transfer, Credit Card, and Cash with order confirmation receipts.
- **Role-Based Admin Dashboard:** Protected `/admin` panel with dashboard overview, full menu CRUD & availability toggle, order status tracking (`pending`, `processing`, `ready`, `completed`, `cancelled`), and user account management.

## Getting Started

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open http://localhost:8000 in your browser. See [INSTALL.md](INSTALL.md) for full installation details and default login credentials.
