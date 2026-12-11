# Tec-Global website and CMS

The public website is built with PHP and Bootstrap 5. Product listings, categories, featured brands, and editable homepage/contact content are stored in MariaDB/MySQL. The CMS is available at `/admin/login.php`.

## Requirements

- PHP 8.1+ with PDO MySQL, DOM, Fileinfo, and mbstring extensions
- MySQL 8+ or MariaDB 10.4+
- Apache with PHP enabled for the included `.htaccess` routing/security rules, or another web server configured to serve `index.php` as its default page

## Local setup (PowerShell)

1. Start MariaDB/MySQL and check the local values in `.env`. The `.env` file is ignored by Git; `.env.example` is a safe template.
2. On the first run only, create the database, tables, and initial catalogue:

   ```powershell
   php tools/setup_database.php
   ```

   The configured database account needs permission to create the database. The importer adds the products, categories, brand logos, and starter site content from `legacy/`.

3. Create the first CMS administrator. Use a unique password of at least 12 characters:

   ```powershell
   $env:CMS_ADMIN_USER = "siteadmin"
   $env:CMS_ADMIN_PASSWORD = "replace-with-a-unique-password"
   php tools/create_admin.php
   Remove-Item Env:CMS_ADMIN_PASSWORD
   Remove-Item Env:CMS_ADMIN_USER
   ```

4. Start the development server from the project directory:

   ```powershell
   php artisan serve
   ```

   Open `http://127.0.0.1:8000/`; the CMS login is at `http://127.0.0.1:8000/admin/login.php`. To use another port, run `php artisan serve --port=8001`.

`artisan` is a small development launcher for this plain-PHP application. The project is not Laravel; the command starts PHP's built-in server and uses a router that blocks `.env` and private project directories.

## Managing content

After signing in, use the CMS to manage:

- Products, publication status, featured items, and product images
- Product categories and their display order
- Featured brand names and logos
- Homepage hero copy and company contact details

Images uploaded through the CMS are stored under `uploads/`. The upload handler accepts JPG, PNG, WebP, or GIF files up to 5 MB.

The quote form continues to use the site's existing EmailJS service. It does not store enquiries in MariaDB.

## Deployment notes

- Do not deploy the local `.env` values to production. Create a server `.env` with the cPanel database host, prefixed database name, database user, and password. The supplied `.htaccess` blocks direct HTTP access to `.env`.
- Use cPanel's Apache/PHP hosting to serve the production website; `php artisan serve` is for local development only.
- Serve the project over HTTPS and keep the CMS admin URL restricted to authorized users.
- Back up the database and `uploads/` directory.
- Bootstrap CSS/JS and the hero video are loaded from external/CDN sources; retain network access or vendor those assets locally before deploying to a restricted network.
- The original static pages are retained in `legacy/` as the one-time content import source and are blocked from direct access by the provided Apache rules.
