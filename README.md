# ShopZone - PHP Online Store

A small e-commerce site in plain PHP with a MySQL database: browse products by category, search, add to cart, check out, and see your orders. Built for a PHP course project (the requirement sheet is included as a PDF).

## Features

- Product listing with category filter, search and featured/new products
- Product detail page, cart (session-based), checkout with a shipping form, order history
- Register and login with password hashing, sessions, `requireLogin()` / `requireAdmin()` guards
- Prepared statements (PDO) for every query and `htmlspecialchars()` on output

## Structure

```
index.php            home page
products.php         shop / product listing with search and categories
product-details.php  one product
cart.php             cart
checkout.php         shipping form and order creation
orders.php           my orders        (in user/)
login.php, register.php, logout.php
config/db.php        database connection and site settings
includes/            functions.php, header.php, footer.php, product_card.php
assets/css, assets/js
database.sql         full schema (categories, products, users, orders, ...)
uploads/products/    product images
```

## Tech stack

PHP 8 with PDO, MySQL / MariaDB, Bootstrap 5 and Bootstrap Icons (CDN), vanilla JavaScript.

## How to run

1. Install XAMPP (or any Apache + PHP + MySQL stack) and start Apache and MySQL.
2. Import `database.sql` in phpMyAdmin - it creates the `ecommerce_db` database and its tables.
3. Copy this folder to `htdocs/ecommerce` (the site URL is set to `http://localhost/ecommerce` in `config/db.php`; change `SITE_URL` there if you use a different folder name).
4. Check the database settings in `config/db.php`. They are the XAMPP defaults: host `localhost`, database `ecommerce_db`, user `root`, empty password.
5. Open `http://localhost/ecommerce/`.

Product images are read from `uploads/products/`; add your own images there.

## Notes

- The folder layout follows the paths the PHP files themselves require (`config/`, `includes/`, `assets/`, `user/`), so no code changes are needed.
- `user/profile.php` is linked from the account menu but was not part of the submitted project.

## Screenshots

No screenshots are included in this repository yet.
