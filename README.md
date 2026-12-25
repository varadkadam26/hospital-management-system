# Hospital Management System

A role-based **Hospital Management System (HMS)** built with **PHP, MySQL, Bootstrap, and JavaScript**, organized for direct deployment on **Hostinger** (or any standard PHP + MySQL hosting).

## Features

- **Patient Module** (`index1.php`, `admin-panel.php`)
  - Register & log in
  - Book appointments with auto-fetched doctor fees
  - View appointment history & cancel appointments
  - View prescriptions & generate PDF bills (TCPDF)
- **Doctor Module** (`index.php`, `doctor-panel.php`, `prescribe.php`)
  - Secure doctor login
  - View & cancel assigned appointments
  - Prescribe medicines & diagnosis
  - Search patients
- **Admin / Receptionist Module** (`index.php`, `admin-panel1.php`)
  - Manage patients & view contact queries
  - Add / remove doctors
  - View all appointments & prescriptions
  - Search doctors, patients, appointments, and messages
- **Optional Email Notifications** (`include/mail.php`)
  - Uses PHPMailer via SMTP; safely disabled when credentials are blank

## Project Structure

```text
hospital-management-system/
├── config/
│   └── config.php          # Centralized MySQL connection (Hostinger-ready)
├── database/
│   └── myhmsdb.sql         # MySQL schema & sample data
├── include/
│   └── mail.php            # Optional PHPMailer SMTP helper
├── css/                    # Application & Services page stylesheets
│   ├── bodybg/bg1.css
│   └── color/default.css
├── js/                     # Frontend scripts for Services page
├── fonts/                  # Bootstrap Glyphicons
├── images/                 # App icons & UI images
├── img/                    # Services page imagery
├── plugins/cubeportfolio/  # Portfolio plugin for Services page
├── vendor/
│   ├── PHPMailer/          # Email library
│   └── fontawesome/        # Icon library
├── TCPDF/                  # PDF bill generation library
├── .htaccess               # Security rules (blocks config/, database/, include/, *.sql)
├── .gitignore
├── index.php               # Home / Registration / Doctor & Admin login
├── index1.php              # Patient login
├── admin-panel.php         # Patient dashboard
├── doctor-panel.php        # Doctor dashboard
├── admin-panel1.php        # Admin dashboard
├── prescribe.php           # Doctor prescription form
├── services.html           # About / Services page
├── contact.html            # Contact form
├── contact.php             # Contact form handler
├── func.php, func1.php, func2.php, func3.php, newfunc.php
├── search.php, appsearch.php, doctorsearch.php, patientsearch.php, messearch.php
├── header.php, error1.php, logout.php, logout1.php
└── README.md
```

## Deploy on Hostinger (PHP + MySQL)

### 1. Create MySQL Database
1. Log in to **Hostinger hPanel** → **Databases** → **Management**.
2. Create a new database, username, and strong password.
3. Note down:
   - Database Host (usually `localhost`)
   - Database Name
   - Database Username
   - Database Password

### 2. Import the Database
1. Open **phpMyAdmin** for your newly created database in hPanel.
2. Go to **Import** → upload `database/myhmsdb.sql` → click **Go**.

### 3. Upload Project Files
Upload all files in this repository into your domain's `public_html/` folder (via File Manager, FTP/SFTP, or Hostinger Git Deployment).

### 4. Configure Database Credentials
Open `config/config.php` and replace the placeholder values with your Hostinger credentials:

```php
define('DB_SERVER', getenv('DB_HOST') ?: 'localhost');
define('DB_USER',   getenv('DB_USER') ?: 'your_hostinger_db_user');
define('DB_PASS',   getenv('DB_PASS') ?: 'your_hostinger_db_password');
define('DB_NAME',   getenv('DB_NAME') ?: 'your_hostinger_db_name');
```

> All PHP files include `config/config.php`, so you only need to configure the database in one place.

### 5. Optional: Configure SMTP Email
If you want appointment cancellation emails, set `SMTP_USER` and `SMTP_PASS` in `include/mail.php` (or via environment variables). Never commit real credentials to Git.

## Default Demo Logins

| Role | Username / Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin` | `admin123` |
| **Doctor** | `ashok` | `ashok123` |
| **Patient** | `ram@gmail.com` | `ram123` |

> Change all default passwords before using in production.

## Security Notes

- `.htaccess` blocks direct web access to `config/`, `database/`, `include/`, and `*.sql` files.
- Never commit live database or SMTP credentials.
- For production use beyond a demo, consider migrating passwords to `password_hash()` / `password_verify()` and converting queries to prepared statements.
