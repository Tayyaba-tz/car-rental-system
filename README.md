# Car Rental System
Admin CRUD app for car rentals, with deposit tracking and damage checklists.

**Technologies:** HTML5, Bootstrap 5, jQuery, DataTables, PHP 8, MySQL (local), PostgreSQL on Neon (hosted). No custom CSS.

**Requirements:** XAMPP (PHP 8.0+); for hosting, Vercel and Neon accounts.

**Car images:** add `car1.webp` to `car4.webp` in `images/`. Car names and rates on the landing page are in `index.html`; the dashboard list comes from the `cars` table.

## Run with XAMPP (MySQL)
1. Copy the folder into `htdocs` and start Apache and MySQL.
2. In phpMyAdmin create `car_rental`, select it and import `database/database.sql`.
3. Visit http://localhost/car-rental-system/

## Deploy on Vercel with Neon
1. In Neon create a project, open the SQL Editor and run `database/neon.sql`.
2. Copy the connection string (Connect button).
3. Push the folder, including images, to GitHub and import it in Vercel (preset: Other).
4. Add the environment variable `DATABASE_URL` with that string, then deploy.

`php/router.php` routes requests through the community runtime `vercel-php`. Sessions are stored in the database.

## Test login
Username `admin` (or `admin@example.com`), password `Admin@123`.
Change it before sharing a public link.
