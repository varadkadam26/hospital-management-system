# Hostinger Deployment Guide — Hospital Management System

Complete step-by-step guide to deploy this **PHP + MySQL** Hospital Management System directly onto your **Hostinger Unlimited Shared Hosting** plan inside `public_html/`.

> No Node.js, React, Laravel, Composer, or SSH access is required.

---

## STEP 1: Create a Website in Hostinger hPanel
1. Log in to your Hostinger account and open **hPanel**.
2. Go to **Websites** → click **Add Website** (or **Create Website**).

## STEP 2: Choose PHP/HTML Hosting
1. Select **Custom PHP/HTML Website** (do **not** select WordPress or Node.js).

## STEP 3: Connect Your Domain
1. Choose your existing domain or a temporary Hostinger domain.
2. Complete the website setup wizard so Hostinger provisions `public_html/`.

## STEP 4: Select a Compatible PHP Version
1. In hPanel, open **Websites** → click **Manage** next to your domain.
2. Go to **Advanced** → **PHP Configuration**.
3. Select **PHP 8.1** (recommended for TCPDF `6.3.5` and PHPMailer `7.0.2`).
4. Confirm these extensions are enabled (enabled by default on Hostinger):
   - `mysqli`, `mbstring`, `openssl`, `gd`, `zlib`, `session`, `filter`
5. Click **Update**.

## STEP 5: Create a New MySQL Database
1. In hPanel, go to **Databases** → **Management**.
2. Under **Create a New MySQL Database and Database User**, enter:
   - A database name (e.g., `hms`)
   - A database username (e.g., `hms_user`)
   - A strong password
3. Click **Create**.

## STEP 6: Note Your Exact Database Credentials
Hostinger prefixes database names and usernames (e.g., `u123456789_hms`). Write down:
- **Database Host:** `localhost` (shown in hPanel under Database Management)
- **Database Name:** `u123456789_...`
- **Database Username:** `u123456789_...`
- **Database Password:** *(the password you set)*

## STEP 7: Open phpMyAdmin
1. In hPanel → **Databases** → **Management**, find your new database row.
2. Click **Enter phpMyAdmin**.

## STEP 8: Import the Deployment SQL File
1. In phpMyAdmin, select your newly created database in the left sidebar.
2. Click the **Import** tab at the top.
3. Click **Choose File** and select:
   ```text
   database/hostinger_import.sql
   ```
4. Ensure format is **SQL**, then click **Go** / **Import**.
5. Confirm all 6 tables appear: `admintb`, `appointmenttb`, `contact`, `doctb`, `patreg`, `prestb`.

> `database/hostinger_import.sql` uses `utf8mb4`, fixes the legacy `0000-00-00` date, and widens password columns to `VARCHAR(255)` for `password_hash()`.

## STEP 9: Upload Project Files to `public_html/`
1. In hPanel, open **Files** → **File Manager**.
2. Open the `public_html/` directory (remove any default Hostinger `default.php` placeholder if present).
3. Upload the entire project contents directly into `public_html/` (via ZIP upload + Extract, or FTP/SFTP):
   ```text
   public_html/
   ├── index.php
   ├── index1.php
   ├── admin-panel.php
   ├── admin-panel1.php
   ├── doctor-panel.php
   ├── prescribe.php
   ├── contact.html / contact.php
   ├── services.html
   ├── func.php / func1.php / func2.php / func3.php / newfunc.php
   ├── search.php / appsearch.php / doctorsearch.php / patientsearch.php / messearch.php
   ├── header.php / error1.php / logout.php / logout1.php
   ├── .htaccess
   ├── config/
   ├── include/
   ├── css/
   ├── js/
   ├── images/
   ├── img/
   ├── fonts/
   ├── plugins/
   ├── TCPDF/
   └── vendor/
   ```
4. **Security note:** You do **not** need to upload `database/`, `DEPLOYMENT_AUDIT.md`, `DEPLOYMENT_TEST_REPORT.md`, or `HOSTINGER_DEPLOYMENT.md` to `public_html/` (though `.htaccess` blocks HTTP access to them even if present).

## STEP 10: Configure Production Database Credentials
1. In Hostinger **File Manager**, open `public_html/config/`.
2. Copy `production.example.php` and rename the copy to `production.php`.
3. Edit `public_html/config/production.php` and enter your real Hostinger MySQL credentials:
   ```php
   return [
       'DB_HOST' => 'localhost',
       'DB_USER' => 'u123456789_your_user',
       'DB_PASS' => 'your_strong_db_password',
       'DB_NAME' => 'u123456789_your_db',

       'SMTP_HOST'       => 'smtp.hostinger.com',
       'SMTP_PORT'       => 587,
       'SMTP_USERNAME'   => '',
       'SMTP_PASSWORD'   => '',
       'SMTP_ENCRYPTION' => 'tls',
       'SMTP_FROM_NAME'  => 'Global Hospitals',

       'SESSION_TIMEOUT' => 1800,
   ];
   ```
4. Save the file. **Never commit `config/production.php` to GitHub** (it is already in `.gitignore`).

## STEP 11: Configure SMTP Email (Optional)
If you want appointment cancellation emails sent to patients:
1. Create an email account in hPanel → **Emails** (or use Gmail with an App Password).
2. Fill in `SMTP_HOST`, `SMTP_PORT`, `SMTP_USERNAME`, `SMTP_PASSWORD`, and `SMTP_ENCRYPTION` inside `public_html/config/production.php`.
3. Leave `SMTP_USERNAME` and `SMTP_PASSWORD` empty to safely keep email disabled.

## STEP 12: Enable SSL (HTTPS)
1. In hPanel, go to **Security** → **SSL**.
2. Install / activate the free Hostinger SSL certificate for your domain.
3. Wait for SSL status to show **Active**.
4. `.htaccess` automatically redirects HTTP traffic to HTTPS once SSL is active.

## STEP 13: Test the Live Application
Follow every item in `DEPLOYMENT_TEST_REPORT.md` to verify:
1. Homepage loads over `https://`.
2. Patient registration (`index.php`), login (`index1.php`), booking, cancellation, prescription view, and PDF bill download (`TCPDF`).
3. Doctor login (`index.php`), assigned appointments, patient search, prescription creation, and cancellation.
4. Admin login (`index.php`), add/remove doctor, all search tabs, and contact messages.
5. Contact form submission (`contact.html`).
6. Confirm direct access to `/config/production.php`, `/config/config.php`, `/include/security.php`, and `/database/hostinger_import.sql` returns **403 Forbidden**.

### First-Login Password Upgrade Note
Legacy demo accounts in `database/hostinger_import.sql` are automatically upgraded from plaintext to bcrypt (`password_hash()`) in MySQL the first time each account logs in. Change all default passwords after deployment.

---

## Troubleshooting

| Symptom | Cause / Fix |
| :--- | :--- |
| `Service temporarily unavailable. Database configuration is missing.` | `config/production.php` does not exist yet or still has placeholder values. |
| `Database connection error. Please try again later.` | Wrong `DB_HOST` / `DB_USER` / `DB_PASS` / `DB_NAME` in `config/production.php`. |
| Blank PDF or PDF error | Switch PHP version to **8.1** in hPanel → PHP Configuration and confirm `gd` and `mbstring` are enabled. |
| `Session expired. Please try again.` | Browser blocked cookies or session timed out after 30 minutes; reload the login page and sign in again. |
| Redirect loop on HTTP→HTTPS | Wait for Hostinger SSL certificate to finish activating in hPanel → Security → SSL. |

