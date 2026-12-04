# Deploy the PHP application

The existing Vercel/Netlify-style static site is only the informational page in `public/`; static hosting does not execute this app's PHP or provide its MySQL database. Use a PHP-capable host for the full booking, login, tracking, customer, admin, and rider features. This repository now includes a Dockerfile for Railway's GitHub deployment.

## Railway setup

1. Push this repository to GitHub and sign in to [Railway](https://railway.app/).
2. Create a project and choose **Deploy from GitHub repo**, then select `anam23112091010-glitch/courier-parcel-management`. Railway should detect the root `Dockerfile` and build the PHP/Apache application.
3. Add a **MySQL** service to the same Railway project.
4. In the application service's **Variables**, add references to the MySQL service's `MYSQLHOST`, `MYSQLPORT`, `MYSQLDATABASE`, `MYSQLUSER`, and `MYSQLPASSWORD` variables. The app reads these automatically. Do not put database credentials in GitHub or commit them to the repository.
5. Import `database.sql` into the Railway MySQL database using Railway's database connection details and a MySQL client. **Import it only into a new/empty database:** the script drops and recreates its tables.
6. Once the app service finishes building, open **Settings → Networking → Generate Domain** and visit the generated HTTPS URL.

## Before making it public

- `database.sql` inserts demo accounts with publicly documented passwords (`admin123`, `user123`, and `rider123`). Change those passwords immediately after importing the database, or remove/replace the demo accounts before public launch. Do not leave a known demo admin password active.
- The SQL file also contains sample customers, parcels, and messages. Remove that sample data if it should not be public.
- Configure regular database backups and use a separate production database; never test schema imports against data you need to keep.

## Local verification

Use PHP 8.3+ with Apache, `mysqli`, `pdo_mysql`, and MySQL. Import `database.sql` into an empty database, then set `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` (or use the `MYSQL*` variables) before serving the project root.
