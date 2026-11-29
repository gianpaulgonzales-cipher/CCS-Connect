# CCS Connect
### The Lewis College — College of Computer Studies

CCS Connect is a PHP and MySQL web application starter project with separate Administration and Student portals. It is designed to run locally using **VS Code, XAMPP, and phpMyAdmin**.

## Included in this version

- Login-first experience: unauthenticated visitors see the login screen before any dashboard.
- Separate Admin and Student portal selection and role validation.
- Admin dashboard with student, program, announcement, and pending-request counts.
- Student directory: create student accounts and search records.
- Program-targeted announcements (all CCS programs or one program).
- Student announcement feed.
- Student document request submission and request status tracking.
- Admin request review: approve, reject, or mark approved requests completed.
- In-app notifications are generated for new announcements and request status updates.
- Password hashing, PDO prepared statements, CSRF tokens, session regeneration, role checks, and basic audit logs.
- Responsive interface and replaceable image assets.

> This is a functional starter version, not a complete production deployment. Confirm the school's actual policies, program names, data fields, and approval workflow before using real student data.

---

## 1. Requirements

- Windows computer
- XAMPP with Apache, PHP 8.1+ and MySQL/MariaDB
- VS Code
- A modern browser (Chrome, Edge, Firefox)

No Composer, Laravel, Node.js, or external PHP framework is required.

## 2. Install XAMPP

1. Install XAMPP.
2. Open **XAMPP Control Panel**.
3. Start **Apache**.
4. Start **MySQL**.
5. If either service fails to start, resolve the port conflict before continuing.

## 3. Put the project in htdocs

1. Extract the `CCS-Connect` folder.
2. Copy it into:

   `C:\xampp\htdocs\CCS-Connect`

3. Open that folder in VS Code.

Your entry file should be:

`C:\xampp\htdocs\CCS-Connect\index.php`

## 4. Create the MySQL database

1. Open `http://localhost/phpmyadmin/`.
2. Select the **Import** tab.
3. Choose the project's `database.sql` file.
4. Click **Import** / **Go**.
5. Confirm that the `ccs_connect` database and its tables were created.

The SQL file creates the database and inserts the initial program directory:
- BSIT
- BSIS
- ACT
- BSCSE
- OTHER

If your MySQL root account has a password, edit `config/database.php` and update `DB_PASS`.

Default XAMPP settings are commonly:
- Host: `127.0.0.1`
- Database: `ccs_connect`
- Username: `root`
- Password: blank

## 5. Create the first administrator account

1. Visit `http://localhost/CCS-Connect/setup.php`.
2. Enter the administrator's full name.
3. Enter an email address.
4. Create a password with at least 10 characters.
5. Submit the form.
6. After successful setup, **delete `setup.php`** from the project folder.

The first administrator account is created with a hashed password. There is no hard-coded default admin password.

## 6. Sign in

Open:

`http://localhost/CCS-Connect/`

The login screen appears first. Choose the correct portal:
- **Student** — student accounts only
- **Administration** — administrator accounts only

The account's database role must match the selected portal.

### Create a student account

1. Sign in through the Administration portal.
2. Open **Students** in the sidebar.
3. Use the Add a Student form.
4. Enter the student's name, email, student number, program, year level, and a temporary password.
5. Give the student their login details through a secure channel.
6. The student signs in using the Student portal.

Do not use real student information during initial testing. Use sample accounts and fictional data.

## 7. Add your own logos and images

Image files are stored in:

`assets/images/`

The interface currently uses:

`assets/images/ccs-logo.svg`

To use your own logo:
1. Prepare a transparent PNG or SVG logo.
2. Put it in `assets/images/`, for example `ccs-logo.png`.
3. Open `index.php` and `includes/header.php`.
4. Find `ccs-logo.svg` and change it to `ccs-logo.png`.
5. Keep the image filename and path exact.

For other images, add them to `assets/images/` and reference them in HTML/PHP, for example:

```html
<img src="assets/images/tlc-campus.jpg" alt="The Lewis College campus">
```

For images inside `admin/` or `student/`, use:

```html
<img src="../assets/images/tlc-campus.jpg" alt="The Lewis College campus">
```

Use images that the school has authorized you to use. Avoid very large images; optimize them before adding them to the project.

## 8. Main project structure

```text
CCS-Connect/
├── admin/
│   ├── index.php
│   ├── students.php
│   ├── announcements.php
│   └── requests.php
├── assets/
│   ├── css/style.css
│   ├── js/app.js
│   └── images/ccs-logo.svg
├── config/
│   └── database.php
├── includes/
│   ├── bootstrap.php
│   ├── functions.php
│   ├── header.php
│   └── footer.php
├── student/
│   ├── index.php
│   ├── announcements.php
│   └── requests.php
├── database.sql
├── index.php
├── login.php
├── logout.php
├── setup.php
└── README.md
```

## 9. Troubleshooting

### Apache or MySQL will not start
- Check whether another application is using ports 80, 443, or 3306.
- Close conflicting services or configure XAMPP to use available ports.

### Database connection error
- Confirm MySQL is running in XAMPP.
- Confirm that `ccs_connect` exists in phpMyAdmin.
- Check `config/database.php` for the correct username and password.

### Page shows PHP source code or downloads the PHP file
- Do not open the file by double-clicking it.
- Start Apache and open the project through `http://localhost/CCS-Connect/`.

### Login does not work
- Confirm that the account exists in the `users` table.
- Confirm its `role` is `admin` or `student`, matching the selected portal.
- Confirm `is_active` is set to `1`.
- Check that the student has a matching row in the `students` table and a valid program.

### CSS or images do not load
- Confirm the folder and filename spelling.
- Keep the project folder named `CCS-Connect`, or update paths if you rename it.
- Hard-refresh the browser using Ctrl + F5.

---

## 10. Important security and production notes

This project is intended for local development and academic demonstration. Before a real school deployment:

- Use HTTPS and a properly configured production server.
- Use a dedicated database account instead of MySQL root.
- Set strong database and administrator passwords.
- Delete `setup.php` after installation.
- Add password reset and password change workflows.
- Add pagination and stronger account lifecycle controls.
- Add file upload validation if student documents or profile images are accepted.
- Review privacy, retention, consent, and access policies with the school.
- Back up the database and test restoration.
- Conduct security testing before exposing the system to the internet.

The current version does not send email or SMS. Notifications are stored inside the MySQL database and displayed in the relevant workflows; a notification inbox can be added as a later module.

## 11. Suggested next development features

1. Student profile editing and password change.
2. Notification inbox with read/unread state.
3. Program, year-level, and block management screens.
4. Class schedules and academic calendar.
5. Appointment booking.
6. Student concern ticketing and staff replies.
7. Report exports (CSV/PDF).
8. Profile image upload with secure validation.
9. Full audit log viewer.
10. Automated tests and deployment configuration.

---

**Project:** CCS Connect  
**Institution:** The Lewis College  
**Department:** College of Computer Studies  
**Stack:** PHP OOP-compatible structure, MySQL, HTML, CSS, JavaScript  
**Local environment:** XAMPP + phpMyAdmin + VS Code
