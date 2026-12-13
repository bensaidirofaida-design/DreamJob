# DreamJob

**Discover Opportunities. Build Your Future.**

DreamJob is a PHP and MySQL job portal that connects candidates with employers. It includes job discovery, candidate profiles, employer job management, applications, saved jobs, and an administration area.

**Project owner:** Benhafsa Mehadji Kaddour

## Features

- Candidate and employer registration and authentication
- Candidate profile and CV management
- Employer job posting and management
- Job search and category browsing
- Job applications and saved jobs
- Admin dashboard for jobs, categories, administrators, messages, and company logos
- Responsive interface for desktop, tablet, and mobile

## Technology Stack

- PHP 8+
- MySQL / MariaDB
- HTML5, CSS3, JavaScript
- Bootstrap and jQuery

## Screenshots

These are genuine screenshots captured from the DreamJob application.

### Job Search

![DreamJob Job Search](screenshots/photo_2_2026-12-12_07-03-21.jpg)

### Candidate Registration

![Candidate Registration](screenshots/photo_3_2026-12-12_07-03-21.jpg)

### Login

![DreamJob Login](screenshots/photo_4_2026-12-12_07-03-22.jpg)

### Admin Dashboard

![Admin Dashboard](screenshots/photo_8_2026-12-12_07-03-22.jpg)

### Admin Management

![Admin Management](screenshots/photo_9_2026-12-12_07-03-22.jpg)

### Admin Categories

![Admin Categories](screenshots/photo_10_2026-12-12_07-03-22.jpg)

### Admin Jobs

![Admin Jobs](screenshots/photo_11_2026-12-12_07-03-22.jpg)

### Admin Messages

![Admin Messages](screenshots/photo_12_2026-12-12_07-03-22.jpg)

### Company Logos Management

![Company Logos Management](screenshots/photo_13_2026-12-12_07-03-22.jpg)

### Additional Screenshots

![DreamJob Screenshot 1](screenshots/photo_1_2026-12-12_07-03-21.jpg)

![DreamJob Screenshot 5](screenshots/photo_5_2026-12-12_07-03-22.jpg)

![DreamJob Screenshot 6](screenshots/photo_6_2026-12-12_07-03-22.jpg)

![DreamJob Screenshot 7](screenshots/photo_7_2026-12-12_07-03-22.jpg)

## Run Locally with XAMPP

1. Install XAMPP and start **Apache** and **MySQL**.
2. Copy the `DreamJob` folder into `C:\xampp\htdocs\jobboard`.
3. Open phpMyAdmin and create a database named `jobboard`.
4. Import `SQL_FILE/jobboard.sql` into the `jobboard` database.
5. Open PowerShell in `C:\xampp\htdocs\jobboard` and create or reset the local admin account:

```powershell
$env:DREAMJOB_ADMIN_EMAIL = "admin001@dreamjob.example"
$env:DREAMJOB_ADMIN_PASSWORD = "Choose-Your-Own-Strong-Password!"
C:\xampp\php\php.exe .\scripts\reset-admin-password.php
Remove-Item Env:\DREAMJOB_ADMIN_EMAIL
Remove-Item Env:\DREAMJOB_ADMIN_PASSWORD
```

Choose your own strong password with at least 12 characters. The setup script runs from the command line and hashes the password before saving it.

6. Open `http://localhost/jobboard`.

The default local database settings are `localhost`, database `jobboard`, user `root`, and an empty password, matching a typical fresh XAMPP installation.

For other environments, configure these environment variables instead of adding credentials to source files:

- `DREAMJOB_DB_HOST`
- `DREAMJOB_DB_NAME`
- `DREAMJOB_DB_USER`
- `DREAMJOB_DB_PASSWORD`
- `DREAMJOB_APP_URL` (optional)
- `DREAMJOB_ADMIN_URL` (optional)

## Demo Data and Accounts

The SQL seed contains fictional demo identities and sample job content. Passwords in the seed are intended for demonstration and should not be used as production credentials.

Create an admin password using the CLI instructions above. Register new candidate and employer accounts through the application.

Do not use the demo database as production data.

## Security and Deployment Notes

- Do not commit passwords, API keys, local environment files, or real user uploads.
- Uploaded CVs, profile images, and company logos are runtime data and should be excluded from source control.
- Review server configuration and HTTPS settings before deploying publicly.
- Change all local and demo credentials before any production deployment.
- Back up the database before applying data-cleanup or migration SQL.

## Verification Status

The project package was checked for PHP syntax and JavaScript syntax. This does not guarantee that every browser workflow or database operation works correctly.

Run the application locally with MySQL and verify registration, login, job posting, applications, uploads, and admin actions before treating it as production-ready.
