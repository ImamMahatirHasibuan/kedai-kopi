# 🍵 KEDAI KOPI — Panduan Instalasi Lengkap

---

## ✅ AKUN DEFAULT SETELAH INSTALL

| Role  | Email                  | Password   | Akses            |
|-------|------------------------|------------|------------------|
| Admin | admin@kedaikopi.com    | admin123   | /admin/dashboard |
| User  | user@kedaikopi.com     | user123    | /                |

---

## 📋 PRASYARAT

- PHP >= 8.2
- Composer >= 2.x
- MySQL >= 8.0
- Node.js >= 18
- NPM >= 9

---

## 🚀 LANGKAH INSTALASI

### STEP 1 — Clone / Extract Project

```bash
# Jika dari ZIP, extract ke folder
unzip kedai-kopi.zip -d kedai-kopi
cd kedai-kopi
```

---

### STEP 2 — Install PHP Dependencies

```bash
composer install
```

---

### STEP 3 — Copy & Edit .env

```bash
cp .env.example .env
```

Edit file `.env`:
```env
APP_NAME="Kedai Kopi"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kedai_kopi
DB_USERNAME=root
DB_PASSWORD=password_anda
```

---

### STEP 4 — Buat Database MySQL

```sql
-- Login ke MySQL
mysql -u root -p

-- Buat database
CREATE DATABASE kedai_kopi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

---

### STEP 5 — Generate App Key

```bash
php artisan key:generate
```

---

### STEP 6 — Jalankan Migration & Seeder

```bash
# Buat semua tabel
php artisan migrate

# Isi data awal (admin, user demo, 14 menu)
php artisan db:seed

# Atau sekaligus:
php artisan migrate --seed
```

---

### STEP 7 — Buat Storage Link

```bash
php artisan storage:link
```

---

### STEP 8 — Install Node & Build Assets

```bash
npm install
npm run build
# Atau untuk development dengan hot-reload:
npm run dev
```

---

### STEP 9 — Jalankan Server

```bash
php artisan serve
```

Buka browser: **http://localhost:8000**

---

## 🗂️ STRUKTUR DATABASE

### Tabel `users`
| Kolom              | Tipe         | Keterangan          |
|--------------------|--------------|---------------------|
| id                 | bigint PK    |                     |
| name               | varchar(100) | Nama lengkap        |
| email              | varchar(255) | Email unik          |
| phone              | varchar(20)  | No. telepon         |
| password           | varchar(255) | Bcrypt hash         |
| role               | enum         | user / admin        |
| is_active          | boolean      | Status akun         |
| email_verified_at  | timestamp    |                     |
| remember_token     | varchar(100) |                     |
| created_at         | timestamp    |                     |
| updated_at         | timestamp    |                     |

### Tabel `menu_items`
| Kolom          | Tipe         | Keterangan               |
|----------------|--------------|--------------------------|
| id             | bigint PK    |                          |
| name           | varchar(100) | Nama menu                |
| description    | text         | Deskripsi                |
| price          | int          | Harga (Rp)               |
| original_price | int          | Harga coret (Rp)         |
| category       | enum         | coffee/noncoffee/snack/dessert |
| image          | varchar      | Nama file upload         |
| image_url      | varchar      | URL gambar eksternal     |
| rating         | decimal(3,1) | Rating 0.0–5.0           |
| is_available   | boolean      | Tersedia atau tidak      |
| is_featured    | boolean      | Tampil di home           |
| sort_order     | int          | Urutan tampil            |

### Tabel `orders`
| Kolom          | Tipe    | Keterangan                              |
|----------------|---------|-----------------------------------------|
| id             | bigint  |                                         |
| order_number   | varchar | KK-20240101-001                         |
| user_id        | bigint  | FK users (nullable = guest)             |
| customer_name  | varchar | Nama pelanggan                          |
| table_number   | int     | Nomor meja 1–10                         |
| notes          | text    | Catatan pesanan                         |
| status         | enum    | pending/processing/ready/completed/cancelled |
| payment_method | enum    | ewallet/bank_transfer/credit_card/cash  |
| payment_status | enum    | unpaid/paid/refunded                    |
| subtotal       | int     | Sebelum pajak                           |
| tax            | int     | 10% dari subtotal                       |
| total          | int     | Total akhir                             |
| paid_at        | timestamp | Waktu pembayaran                      |

### Tabel `order_items`
| Kolom        | Tipe    | Keterangan              |
|--------------|---------|-------------------------|
| id           | bigint  |                         |
| order_id     | bigint  | FK orders               |
| menu_item_id | bigint  | FK menu_items           |
| item_name    | varchar | Snapshot nama saat order|
| item_price   | int     | Snapshot harga saat order|
| quantity     | int     |                         |
| subtotal     | int     | item_price × quantity   |

### Tabel `cart_items`
| Kolom        | Tipe   | Keterangan         |
|--------------|--------|--------------------|
| id           | bigint |                    |
| user_id      | bigint | FK users           |
| menu_item_id | bigint | FK menu_items      |
| quantity     | int    | Jumlah             |

### Tabel `contacts`
| Kolom   | Tipe    | Keterangan     |
|---------|---------|----------------|
| id      | bigint  |                |
| name    | varchar |                |
| email   | varchar |                |
| phone   | varchar |                |
| message | text    |                |
| is_read | boolean | Sudah dibaca?  |

---

## 🌐 DAFTAR URL

### User
| URL               | Halaman          |
|-------------------|------------------|
| /                 | Home / Beranda   |
| /menu             | Daftar Menu      |
| /about            | Tentang Kami     |
| /contact          | Kontak           |
| /signin           | Login            |
| /register         | Daftar Akun      |
| /order            | Pilih Meja       |
| /cart             | Keranjang        |
| /payment          | Pembayaran       |
| /payment/success  | Sukses Bayar     |

### Admin (login dulu sebagai admin)
| URL                   | Halaman                |
|-----------------------|------------------------|
| /admin                | Dashboard Admin        |
| /admin/menu           | Kelola Menu            |
| /admin/menu/create    | Tambah Menu            |
| /admin/orders         | Kelola Pesanan         |
| /admin/orders/{id}    | Detail Pesanan         |
| /admin/users          | Kelola Users           |

---

## 🔐 SISTEM ROLE

- **User** → Hanya bisa akses halaman publik + cart + order + payment
- **Admin** → Bisa akses `/admin/*` + semua fitur kelola data
- Middleware `admin` otomatis block akses jika bukan admin
- Setelah login, admin langsung redirect ke `/admin/dashboard`
- Setelah login, user redirect ke `/` (home)

---

## ❓ TROUBLESHOOTING

```bash
# Jika error permission storage
chmod -R 775 storage bootstrap/cache

# Jika error setelah update composer
composer dump-autoload

# Reset database & seed ulang
php artisan migrate:fresh --seed

# Clear semua cache
php artisan optimize:clear
```

---

© 2024 Kedai Kopi — Laravel 11 + MySQL + Vanilla CSS/JS
