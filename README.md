# ecommerce-php

Simple PHP e-commerce scaffold converted from existing project files.

Structure:

- `index.php` — seller homepage / product list
- `login.php`, `signup.php` — auth pages
- `dashboard.php` — alias to `index.php`
- `product_add.php`, `product_edit.php`, `product_delete.php` — CRUD endpoints
- `assets/` — CSS, JS, images
- `config/db.php` — local MySQL connection
- `database/schema.sql` — create tables and sample data

Quick setup:

1. Copy original image files into `assets/images/` (or update paths).
2. Import SQL: `mysql -u root < database/schema.sql` (or via phpMyAdmin).
3. Adjust DB credentials in `config/db.php` if needed.
4. Serve the `ecommerce-php/` folder from your webserver (XAMPP htdocs).
