# Deployment Audit — Hospital Management System (Hostinger Shared Hosting)

**Audit Date:** 2026-12-25  
**Target Environment:** Hostinger Unlimited Shared Hosting (`public_html/`, PHP + MySQL, Apache, phpMyAdmin, Hostinger SSL)  
**Runtime:** Native PHP (no Node.js, React, Laravel, Composer, or SSH required)

---

## 1. Existing Architecture

Flat PHP + MySQL web application using Bootstrap 4, jQuery, Font Awesome, TCPDF, and PHPMailer.

### Application Entry Points & Modules
| File | Role / Purpose |
| :--- | :--- |
| `index.php` | Public homepage, patient registration, doctor login, admin/receptionist login |
| `index1.php` | Patient login page |
| `services.html` | Public About / Services page |
| `contact.html` | Public Contact form |
| `contact.php` | Contact form `POST` handler |
| `admin-panel.php` | Patient dashboard (book/cancel appointments, view prescriptions, generate PDF bill) |
| `doctor-panel.php` | Doctor dashboard (view/cancel assigned appointments, view prescriptions, link to prescribe) |
| `admin-panel1.php` | Admin/Receptionist dashboard (manage doctors, view patients/appointments/prescriptions/messages) |
| `prescribe.php` | Doctor prescription creation form & handler |
| `func.php` | Patient login handler (`POST patsub`) |
| `func1.php` | Doctor login handler (`POST docsub1`) |
| `func2.php` | Patient registration handler (`POST patsub1`) |
| `func3.php` | Admin login handler (`POST adsub`) |
| `newfunc.php` | Shared doctor/specialization dropdown helpers |
| `search.php` | Doctor patient search by contact number |
| `doctorsearch.php` | Admin doctor search by email |
| `patientsearch.php` | Admin patient search by contact number |
| `appsearch.php` | Admin appointment search by contact number |
| `messearch.php` | Admin contact message search by contact number |
| `header.php` | Shared favicon snippet |
| `error1.php` | Password mismatch registration error page |
| `logout.php`, `logout1.php` | Session destruction and redirect |
| `config/config.php` | Centralized MySQL connection loader |
| `include/security.php` | Session hardening, role guards, CSRF, XSS escaping, password migration helper |
| `include/mail.php` | Optional PHPMailer SMTP helper |

---

## 2. Database Structure (`myhmsdb`)

Six existing tables preserved without renaming any tables or columns:

| Table | Purpose | Key Columns |
| :--- | :--- | :--- |
| `admintb` | Admin credentials | `username`, `password` (widened to `VARCHAR(255)` in `database/hostinger_import.sql` for bcrypt) |
| `doctb` | Doctors catalog & login | `username`, `password` (widened to `VARCHAR(255)`), `email`, `spec`, `docFees` |
| `patreg` | Registered patients | `pid` (PK, AUTO_INCREMENT), `fname`, `lname`, `gender`, `email`, `contact`, `password` (`VARCHAR(255)`), `cpassword` (`VARCHAR(255)`) |
| `appointmenttb` | Appointments | `ID` (PK, AUTO_INCREMENT), `pid`, `fname`, `lname`, `gender`, `email`, `contact`, `doctor`, `docFees`, `appdate`, `apptime`, `userStatus`, `doctorStatus` |
| `prestb` | Prescriptions | `doctor`, `pid`, `ID`, `fname`, `lname`, `appdate`, `apptime`, `disease`, `allergy`, `prescription` |
| `contact` | Contact queries | `name`, `email`, `contact`, `message` |

**Import issue found in original dump:**
- Row `ID = 10` in `appointmenttb` had invalid date `0000-00-00`, which fails under strict MySQL/MariaDB mode on shared hosting. Fixed in both `database/myhmsdb.sql` and `database/hostinger_import.sql`.
- Password columns were `VARCHAR(30)` / `VARCHAR(50)` which truncates `password_hash()` (60+ char bcrypt hashes). Widened to `VARCHAR(255)` in `database/hostinger_import.sql`.
- Tables used `latin1` charset; `database/hostinger_import.sql` standardizes on `utf8mb4` / `utf8mb4_unicode_ci`.

---

## 3. Dependencies & Bundled Libraries

| Library | Bundled Version | Path | Status |
| :--- | :--- | :--- | :--- |
| **PHPMailer** | `7.0.2` | `vendor/PHPMailer/` | Bundled, no Composer needed, PHP 8.x compatible |
| **TCPDF** | `6.3.5` | `TCPDF/` | Bundled, portable auto-detected paths, no Composer needed |
| **Font Awesome** | 4.x | `vendor/fontawesome/` | Bundled, single copy |
| **Bootstrap / jQuery** | 4.x / 3.x | CDN (`https://`) | Loaded over HTTPS |
| **CubePortfolio / CSS / JS** | — | `plugins/`, `css/`, `js/` | Bundled for `services.html` |

---

## 4. Required PHP Extensions & Recommended Version

- **Recommended PHP Version in Hostinger hPanel:** **PHP 8.1** (best balance for TCPDF `6.3.5` and PHPMailer `7.0.2`). PHP 8.2/8.3 works when `display_errors` is `Off` (configured in `.htaccess`).
- **Required PHP Extensions** (all enabled by default on Hostinger):
  - `mysqli` (database connectivity)
  - `mbstring` (UTF-8 & TCPDF string handling)
  - `openssl` (PHPMailer TLS/STARTTLS SMTP & HTTPS)
  - `gd` (TCPDF image/PDF rendering)
  - `zlib` (TCPDF compression)
  - `curl` (optional)
  - `session` (authentication)
  - `filter` (input validation)

---

## 5. Configuration Requirements

- No hardcoded database credentials in application files.
- All files load `config/config.php`, which reads credentials from:
  1. `config/production.php` (created on Hostinger from `config/production.example.php`, gitignored), **or**
  2. Environment variables (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`).
- Optional SMTP configuration reads `SMTP_HOST`, `SMTP_PORT`, `SMTP_USERNAME`, `SMTP_PASSWORD`, `SMTP_ENCRYPTION`, `SMTP_FROM_NAME`.
- No file upload directories exist in this application.

---

## 6. Security Vulnerabilities Identified & Addressed

| Severity | Finding in Original Code | Remediation |
| :--- | :--- | :--- |
| **Critical** | SQL injection in login, registration, search, booking, prescription, doctor management, and contact queries | Replaced with `mysqli` prepared statements (`bind_param`) across all modules |
| **Critical** | Plaintext password storage & comparison (`admintb`, `doctb`, `patreg`) | Switched to `password_hash()` / `password_verify()`, widened columns to `VARCHAR(255)`, and implemented one-time transparent upgrade on login (legacy plaintext is immediately replaced with bcrypt hash in DB; no permanent plaintext fallback) |
| **High** | Hardcoded `root` / empty password DB connections duplicated across 10+ files | Centralized into `config/config.php` backed by gitignored `config/production.php` |
| **High** | Missing auth/role checks on dashboards (`admin-panel.php`, `doctor-panel.php`, `admin-panel1.php`, `prescribe.php`, search pages) | Added session hardening (`httponly`, `samesite=Lax`, `secure` on HTTPS), `session_regenerate_id(true)` on login, 30-min inactivity timeout, and role guards |
| **High** | No CSRF protection on `POST` forms | Added CSRF token generation/verification helpers in `include/security.php` and embedded tokens in active forms |
| **High** | Unescaped user-generated output (Stored/Reflected XSS) | Added `e()` (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`) escaping across views and search results |
| **High** | Unconditional `sendMail()` call in `admin-panel.php` and broken query in `doctor-panel.php` | Removed crashing unconditional call; fixed `doctor-panel.php` cancellation query & made `sendMail()` fail gracefully |
| **Medium** | Exposed `config/`, `database/`, `include/`, `*.sql`, directory listings, no HTTPS redirect | Added hardened `.htaccess` (HTTPS redirect, `Options -Indexes`, blocked sensitive paths/files, `display_errors Off`) |
| **Medium** | Hardcoded Windows XAMPP path (`C:\xampp\htdocs\hospital\images\medical.jpg`) | Removed |

---

## 7. Hostinger Compatibility Notes & Prerequisites

- **No SSH / Composer / Node.js required:** Upload directly to `public_html/` via File Manager or FTP.
- **File Uploads:** The application does not accept user file uploads, so no writable upload directory is required.
- **TCPDF Temp Files:** Uses PHP's system temp directory automatically (`K_PATH_CACHE` auto-detected). No special `chmod` needed on Hostinger.
- **Important Legacy Note:** Existing demo records in `database/hostinger_import.sql` are preserved cleanly. On first login after deployment, change default credentials immediately.

