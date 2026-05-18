# Project Report — DressStore

## **Overview**
- **Project**: DressStore — a small PHP/MySQL e-commerce demo for managing products and a shopping cart.
- **Purpose**: Demonstrate CRUD operations, sessions/cart behavior, and a simple admin user.

## **System Architecture**
- **Type**: Server-rendered PHP application (no separate API layer).
- **Server**: Apache + PHP (XAMPP recommended for local development).
- **Database**: MySQL (`greenfresh_db`). Schema in [database/project.sql](database/project.sql#L1-L200).
- **Entry point**: [index.php](index.php)

### Key files
- [config/db.php](config/db.php#L1-L200): PDO connection, auto-creates database, tables, and seeds default admin and products.
- [index.php](index.php): Product listing / home page.
- [add.php](add.php): Add product form and handler.
- [edit.php](edit.php): Edit product form and handler.
- [cart.php](cart.php): Shopping cart UI.
- [cart_action.php](cart_action.php): Cart add/remove actions.
- [login.php](login.php), [register.php](register.php), [logout.php](logout.php): Authentication flows.
- [database/project.sql](database/project.sql#L1-L200): SQL to create `greenfresh_db`, tables, and a default admin user.
- `assets/css/style.css` and `assets/js/script.js`: static assets.

## **Database Schema (summary)**
- **users**: `id`, `name`, `email` (unique), `password` (hashed), `role` (`user`|`admin`), `created_at`.
- **products**: `id`, `title`, `description`, `price`, `image_path`, `created_at`.

(See full DDL in [database/project.sql](database/project.sql#L1-L200).)

## **Implementation Details**
- **DB initialization**: `config/db.php` connects to MySQL, executes `CREATE DATABASE IF NOT EXISTS`, creates `users` and `products` tables, and inserts a default admin and sample products if tables are empty.
- **Auth**: Basic form-based auth; passwords stored using `password_hash()`.
- **Product management**: Admin can add/edit/delete products via `add.php`, `edit.php`, `delete.php`.
- **Cart**: Uses PHP session to store cart items; `cart_action.php` modifies cart contents and `cart.php` displays it.
- **Assets**: CSS/JS are static files under `assets/` and included in pages.

## **Setup & Local Run Instructions**
1. Install XAMPP (Windows): download and install from https://www.apachefriends.org.
2. Place the project in XAMPP's `htdocs` (already at `C:\xampp\htdocs\dressstore`).
3. Start services: open `C:\xampp\xampp-control.exe` and Start **Apache** and **MySQL**.
4. Database: either import the SQL file or let `config/db.php` auto-create.

phpMyAdmin import (GUI):
- Open `http://localhost/phpmyadmin`
- Create or select a database (optional) and Import → choose `database/project.sql` → Go.

MySQL CLI import:
```powershell
cd C:\xampp\mysql\bin
mysql -u root < "C:\xampp\htdocs\dressstore\database\project.sql"
```

Or rely on automatic creation: `config/db.php` will create `greenfresh_db` and seed data on first request.

5. Open the app in a browser:
- `http://localhost/dressstore/` (or `http://localhost:8000` if using PHP built-in server)

Quick local PHP built-in server (alternative to XAMPP):
```bash
cd C:\xampp\htdocs\dressstore
php -S localhost:8000 -t .
```

6. Default admin login:
- **Email**: `admin@greenfresh.com`
- **Password**: `admin123`

## **Deploying / Publishing**
- **GitHub Pages (static only)**: GitHub Pages cannot run PHP. To publish a visual snapshot, generate a static export (HTTrack, `wget`, or manually save HTML) and publish the `static/` output to a `gh-pages` branch or the `docs/` folder on `main`.
  - Example using `php -S` + `wget` (Unix/Git Bash/WSL):
    ```bash
    php -S localhost:8000 -t .
    wget --mirror --convert-links --adjust-extension --page-requisites --no-parent http://localhost:8000/ -P static
    ```
  - Push `static` to `gh-pages` or move into `docs/` and enable Pages.
- **Full PHP hosting (recommended for full functionality)**: Use a PHP-capable host (Render, Hostinger, 000webhost, DigitalOcean). Typical flow:
  - Create a remote database and import `database/project.sql`.
  - Upload project files (FTP/SFTP, or connect repository to hosting service).
  - Configure environment (DB credentials) in `config/db.php` or via environment variables.
  - Point domain to host and enable HTTPS.

## **Troubleshooting**
- DB connection errors: check `config/db.php` credentials and that MySQL is running.
- Port conflicts: if Apache fails to start, check `C:\xampp\apache\logs\error.log` and free ports (80/443).
- PHP errors: enable `display_errors` in `php.ini` for development or check Apache logs.

## **Testing**
- Manual: register a new user, login, add to cart, place orders (if implemented), and test admin product CRUD.

## **Future Improvements**
- Add prepared statements everywhere and CSRF protections on forms.
- Move DB credentials to an environment file (`.env`).
- Add input validation and better error handling.
- Add unit/integration tests and a CI pipeline.

---

Generated file: `PROJECT_REPORT.md`

If you want, I can also export this to PDF or commit it to Git and push to your GitHub repo.
