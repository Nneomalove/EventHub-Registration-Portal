# EventHub | Event Registration Portal

A PHP and MySQL event management portfolio project. Organisers can create events, manage registrations, and review attendee lists. Visitors can browse events and register.

## Stack
- PHP 8.1+
- MySQL 8+
- PDO with prepared statements
- HTML5, CSS3 and vanilla JavaScript

## Features
- Public event listing and event details
- Attendee registration with duplicate-email protection per event
- Admin login and logout
- Admin dashboard with event and registration statistics
- Create, edit and publish/unpublish events
- View registrations for each event
- Search and filter registrations
- Export an event's attendee list to CSV
- CSRF protection, password hashing, input validation and output escaping

This is a portfolio/demo application. Use fictional attendee data while testing.

## Requirements
- PHP 8.1 or newer with PDO MySQL enabled
- MySQL 8+
- XAMPP, WAMP, Laragon, or a PHP development server

## Setup with XAMPP on Windows
1. Install and open XAMPP.
2. Start **Apache** and **MySQL**.
3. Extract this project folder into `C:\xampp\htdocs\`.
4. Open phpMyAdmin at `http://localhost/phpmyadmin`.
5. Import `database/schema.sql`.
6. Open `config/database.php` and confirm the database username and password. XAMPP commonly uses `root` with an empty password.
7. Visit `http://localhost/eventhub-registration-portal/setup_admin.php` once to create the demo admin.
8. Delete `setup_admin.php` after the admin account is created.
9. Open `http://localhost/eventhub-registration-portal/`.

## Demo admin
- Email: `admin@eventhub.test`
- Password: `ChangeMe123!`

Change this password after the first login. The one-time setup script refuses to create another admin if an admin already exists.

## Setup using PHP's built-in server
After importing the SQL and configuring the database:
```powershell
cd path\to\eventhub-registration-portal
php -S localhost:8000
```
Then visit `http://localhost:8000/setup_admin.php` once, remove the setup script, and open `http://localhost:8000`.

## Project structure
```text
eventhub-registration-portal/
├── admin/
│   ├── dashboard.php
│   ├── events.php
│   ├── event_form.php
│   ├── registrations.php
│   └── logout.php
├── assets/
│   ├── app.js
│   └── styles.css
├── config/
│   ├── bootstrap.php
│   └── database.php
├── database/schema.sql
├── includes/
│   ├── admin_header.php
│   ├── admin_footer.php
│   ├── functions.php
│   └── public_header.php
├── index.php
├── event.php
├── register.php
├── setup_admin.php
└── README.md
```

## GitHub
Create an empty GitHub repository, then run from the project directory:
```powershell
git init
git add .
git commit -m "Build EventHub PHP event registration portal"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/eventhub-registration-portal.git
git push -u origin main
```

Do not commit real attendee information or production credentials.
