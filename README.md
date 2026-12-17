# Car Rental System
PHP, Bootstrap 5, jQuery DataTables. PostgreSQL (Neon) on Vercel, MySQL on XAMPP. Libraries are in `lib/`.
Four default cars use `images/car1.webp` to `car4.webp`. All cars are managed in the admin dashboard. On an existing database, run `database/default_cars.sql` once.

## XAMPP
1. Create the database `car_rental` and import `database/database.sql`.
2. Copy `.htaccess.example` to `.htaccess` and set your own `APP_SECRET`.
3. Create the admin (below), then open http://localhost/cit331/car-rental-system/

## Create the admin account
In a terminal in the project folder run `C:\xampp\php\php.exe php/make_admin.php`,
then run the printed INSERT in phpMyAdmin (local) or Neon's SQL Editor (live).

## Vercel
1. Run `database/neon.sql` in Neon's SQL Editor and create the admin.
2. Push to GitHub, import in Vercel, and set `DATABASE_URL` and `APP_SECRET`.
3. Deploy.
