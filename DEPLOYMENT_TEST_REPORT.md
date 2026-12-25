# Deployment Test Report — Hospital Management System

**Date:** 2026-12-25  
**Target:** Hostinger Unlimited Shared Hosting (`public_html/`, PHP 8.1 + MySQL)

> **Honesty Note:** The `php` CLI binary and a live MySQL server are **not installed** in this local workspace. Therefore, no live HTTP, PHP runtime, or MySQL execution tests were claimed as passed. All checks below distinguish clearly between **statically verified locally** vs **requires live Hostinger verification**.

---

## 1. Static Checks Performed Locally

| Check | Result | Details |
| :--- | :--- | :--- |
| Hardcoded `mysqli_connect("localhost", ...)` removed | **PASS** | Verified zero remaining across all `.php` files |
| XAMPP / Windows absolute paths removed | **PASS** | Removed `C:\xampp\htdocs\hospital\images\medical.jpg` and all XAMPP refs |
| Centralized DB config (`config/config.php`) | **PASS** | All DB-using files require `config/config.php`; reads `config/production.php` or env vars |
| Prepared statements for user/session input | **PASS** | Verified zero remaining interpolated `mysqli_query()` calls accepting user/session input |
| Password hashing & migration helper | **PASS** | `password_hash()` on new patient/doctor creation; `hms_verify_and_upgrade_password()` on login |
| Password columns widened in `hostinger_import.sql` | **PASS** | `admintb`, `doctb`, `patreg` password columns set to `VARCHAR(255)` |
| Invalid `0000-00-00` date fixed in SQL dump | **PASS** | Updated to `'2020-03-20'` for strict-mode compatibility |
| Session hardening & role guards | **PASS** | `httponly`, `samesite=Lax`, `secure` on HTTPS, `session_regenerate_id(true)`, 30-min timeout, role checks |
| CSRF tokens on login/register/prescribe forms | **PASS** | `hms_csrf_field()` and `hms_verify_csrf()` wired |
| XSS escaping (`e()`) on search results & PDF bill | **PASS** | `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` applied |
| Broken CSS/JS/image references | **PASS** | Fixed moved CSS paths, removed dead `font-awesome-4.7.0` / `style.css` links, upgraded `//` CDN URLs to `https://` |
| PHPMailer graceful fallback | **PASS** | Returns `false` cleanly when SMTP credentials are empty |
| TCPDF portability | **PASS** | Verified `TCPDF/config/tcpdf_config.php` uses auto-detected relative paths |
| `.htaccess` & `.gitignore` updated | **PASS** | HTTPS redirect, `Options -Indexes`, sensitive file/dir blocking, `config/production.php` gitignored |

---

## 2. Tests Requiring Live Hostinger Environment (Manual Verification Checklist)

Run each test after completing Steps 1–12 of `HOSTINGER_DEPLOYMENT.md`:

- [ ] **Homepage (`/` / `index.php`)**: Loads cleanly over `https://` with CSS, icons, and tabs working.
- [ ] **Patient Registration (`index.php` → Patient tab)**: Creates new account with bcrypt hash in `patreg` (verify in phpMyAdmin) and redirects to `admin-panel.php`.
- [ ] **Patient Login (`index1.php`)**: Logs in with registered account and legacy demo account (verify legacy password upgrades to `$2y$...` hash in `patreg`).
- [ ] **Appointment Booking (`admin-panel.php`)**: Doctor dropdown & auto-fetched fee work; booking inserts row into `appointmenttb`.
- [ ] **Appointment Cancellation (`admin-panel.php`)**: Cancels only the logged-in patient's own appointment.
- [ ] **Prescription Viewing (`admin-panel.php`)**: Displays prescriptions for the logged-in patient only.
- [ ] **PDF Bill Generation (`admin-panel.php?generate_bill=...`)**: Downloads valid PDF via TCPDF without PHP warnings corrupting output.
- [ ] **Doctor Login (`index.php` → Doctor tab)**: Logs in and redirects to `doctor-panel.php`.
- [ ] **Doctor Appointment List & Cancellation (`doctor-panel.php`)**: Shows only assigned appointments; cancels cleanly without crashing when SMTP is blank.
- [ ] **Doctor Patient Search (`search.php`)**: Returns matching appointments scoped to that doctor.
- [ ] **Prescription Creation (`prescribe.php`)**: Inserts prescription into `prestb` cleanly.
- [ ] **Admin Login (`index.php` → Receptionist tab)**: Logs in and redirects to `admin-panel1.php`.
- [ ] **Admin Doctor Management (`admin-panel1.php`)**: Add doctor stores bcrypt hash in `doctb`; remove doctor deletes by email.
- [ ] **Admin Search (`doctorsearch.php`, `patientsearch.php`, `appsearch.php`, `messearch.php`)**: Returns accurate rows, handles empty results gracefully, does **not** display passwords.
- [ ] **Contact Form (`contact.html` → `contact.php`)**: Saves message into `contact` table and shows confirmation alert.
- [ ] **Email Notifications (if SMTP configured)**: Confirm cancellation email arrives from configured `SMTP_USERNAME`.
- [ ] **Logout (`logout.php`, `logout1.php`)**: Destroys session; hitting Back or panel URL redirects to login.
- [ ] **Unauthorized Access**: Opening `admin-panel.php`, `doctor-panel.php`, `admin-panel1.php`, or `prescribe.php` while logged out redirects to login.
- [ ] **Security Blocks**: Visiting `/config/production.php`, `/config/config.php`, `/include/security.php`, and `/database/hostinger_import.sql` returns `403 Forbidden`.
- [ ] **Directory Listing**: Visiting `/css/`, `/images/`, `/vendor/` does not list directory contents.

