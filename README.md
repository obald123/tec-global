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
- Bootstrap CSS/JS are loaded from external/CDN sources; retain network access or vendor those assets locally before deploying to a restricted network. Hero slideshow images are bundled under `assets/images/hero/`.
- The homepage hero slideshow advances every seven seconds and remains static when a visitor has enabled reduced motion.
- The homepage map is centered on Kigali city centre for orientation, not an exact office-location pin; it opens Google Maps for navigation.
- The original static pages are retained in `legacy/` as the one-time content import source and are blocked from direct access by the provided Apache rules.

## Hero image credits

The hero images are recompressed as WebP for the site. Changes are indicated here:

- `automation-control-panel.webp`: “Control panel displays settings and data for industrial equipment” by Shixart1985, [CC BY 2.0](https://creativecommons.org/licenses/by/2.0/), [source](https://commons.wikimedia.org/wiki/File:Control_panel_displays_settings_and_data_for_industrial_equipment.jpg).
- `high-voltage-switchyard.webp`: “Switchyard of electric substation 750kV” by Novoklimov, [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/), [source](https://commons.wikimedia.org/wiki/File:Switchyard_of_electric_substation_750kV.png).
- `power-transmission-sunset.webp`: “Sunset with Power Lines” by Eric Sonstroem, [CC BY 2.0](https://creativecommons.org/licenses/by/2.0/), [source](https://commons.wikimedia.org/wiki/File:Sunset_with_Power_Lines_(26993470630).jpg).
