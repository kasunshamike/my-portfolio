# Portfolio site (PHP + MySQL)

A simple portfolio website with a small admin panel to manage projects, blog posts, testimonials, and site settings.

## Requirements

- PHP 8.0+ with PDO MySQL
- MySQL or MariaDB (XAMPP includes both)
- Web server with PHP (e.g. Apache via XAMPP)

## Local setup (XAMPP)

1. Clone or copy this folder into your web root, for example `C:\xampp\htdocs\my portfillow`.

2. **Create the database**

   - Start Apache and MySQL from the XAMPP control panel.
   - Open phpMyAdmin (`http://localhost/phpmyadmin`).
   - Import `database.sql` (it creates `portfolio_db` and tables).

3. **Database credentials**

   Edit `config/db.php` if your MySQL user, password, or database name differs from the defaults (`root`, empty password, `portfolio_db`).

4. **Admin account (one-time)**

   - Open `install.php` in your editor and set **`INSTALL_ADMIN_USERNAME`** and **`INSTALL_ADMIN_PASSWORD`** at the top of the file to the username and password you want.
   - In the browser, open `http://localhost/my%20portfillow/install.php` (adjust the path to match your folder name).
   - After you see the success message, **delete `install.php`** so it cannot be run again from the web.

5. **Log in**

   Go to `admin/login.php` and sign in with the username and password you configured in `install.php`.

## Project layout

- `index.php`, `about.php`, `projects.php`, `blog.php`, etc. — public pages  
- `admin/` — dashboard, CRUD for content  
- `config/` — database and app bootstrap  
- `includes/` — shared PHP helpers  
- `assets/` — CSS, JS, images, resume uploads  
- `uploads/` — user-uploaded images from the admin panel  

## Security notes

- Remove `install.php` after setup.
- Use a strong, unique admin password.
- Do not commit real database passwords or production credentials to public repositories.
