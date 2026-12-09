# Online Registration Web Application

A responsive PHP + MySQL registration application using HTML, CSS, JavaScript and jQuery. Successful submissions are stored in MySQL and displayed as a formatted, print-ready application.

## Features
- Personal, contact, educational and additional information sections
- Client-side and server-side validation
- jQuery AJAX form submission
- PHP PDO prepared statements and CSRF token
- Optional JPG/PNG/WEBP photo upload (2 MB maximum)
- Unique application ID and database persistence
- Formatted result page with A4 print stylesheet

## Requirements
- PHP 8.1+ with `pdo_mysql`, `fileinfo` and `mbstring` extensions
- MySQL 5.7+ or MariaDB equivalent
- Apache or another PHP-capable web server
- Internet access for the jQuery CDN and optional Google Fonts (or download/vendor these assets for offline use)

## Run locally with XAMPP
1. Install and start **Apache** and **MySQL** in XAMPP.
2. Copy the `online-registration` folder into `C:\xampp\htdocs\`.
3. Open `http://localhost/phpmyadmin`.
4. Import `database/online_registration.sql` using the **Import** tab.
5. Copy `config/database.example.php` only as a reference; edit `config/database.php` with your local credentials. Default XAMPP settings are commonly `localhost`, database `online_registration`, user `root`, blank password.
6. Ensure `uploads/profiles/` is writable by the web server.
7. Visit `http://localhost/online-registration/`.

## Deploy to PHP hosting
1. Create a hosting account that supports PHP 8.1+, MySQL, PDO MySQL and file uploads.
2. Create a MySQL database and database user in the hosting control panel.
3. Import `database/online_registration.sql` into that database using phpMyAdmin.
4. Upload the contents of this project folder into the hosting document root (often `public_html`).
5. Configure database access using hosting environment variables `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, or edit `config/database.php` with the host-provided values.
6. Keep `config/database.php` out of Git and ensure it is not publicly downloadable. Prefer environment variables and host-level secrets.
7. Ensure `uploads/profiles/` is writable and PHP execution is disabled in that directory. The included `.htaccess` does this on Apache; confirm equivalent protection with other web servers.
8. Open the public URL and test a valid submission, an invalid submission, the result page and print preview.

## GitHub upload
Create a new GitHub repository. Upload the contents of this folder (not the ZIP file itself if you want the source visible). Keep `config/database.php` excluded; `.gitignore` already excludes it. GitHub is for source control only: **GitHub Pages does not execute PHP or host MySQL**. Deploy the PHP application to a PHP-capable host and optionally link the repository to that host.

## Configuration notes
- The organization name and logo are placeholders in `result.php`; update them before real use.
- The `score` field currently treats the value as a percentage from 0 to 100. If you need CGPA, change the validation and label to match your grading system.
- Add a privacy notice, retention policy, consent wording and HTTPS before collecting real applicant data.
- Configure automated backups and restrict database access in production.
- Consider adding rate limiting, email verification, admin access controls and application lookup authentication before public production use.

## Troubleshooting
- **Database connection failed:** check database name, host, username, password and `pdo_mysql`.
- **AJAX submission returns 500:** inspect the PHP error log; do not expose detailed errors publicly.
- **Photo upload fails:** check `fileinfo`, `upload_max_filesize`, `post_max_size`, folder permissions and hosting limits.
- **Page is blank:** check the PHP error log and ensure PHP 8.1+ is selected.

## License
Use and modify for your project. Add your institution's details and privacy requirements before production deployment.
