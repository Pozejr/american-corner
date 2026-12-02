# American Corner Management System

A PHP/MySQL web application for managing day-to-day operations at an **American Corner** library space: registering clients, tracking check-ins and check-outs, booking computers, lending equipment, and recording attendance at training programs.

Developed by **KNLS Attachés, May–August 2024** (Kenya National Library Service).

---

## Features

### Staff portal (`staff/american/`)
- **Authentication**: login, logout, self-registration, and password reset via emailed token.
- **Client management**: register clients (name, email, phone, ID number, address) and search the client list.
- **Client check-in / check-out**: log arrival and departure times for each client.
- **Computer check-in / check-out**: assign a client to a free computer and release it on departure; computers already in use are hidden from the picker.
- **Merged check-in / check-out flow**: a single screen that handles client and computer together.
- **Equipment lending**: register equipment (laptop, mouse, charger, etc. with serial number and model), then check it in and out. Status is tracked as `available`, `checked-out` or `checked-in`.
- **Program attendance**: record and view attendance for programs, for both clients and trainers.
- **Dashboard**: search clients, trigger check-ins/outs, and (admins only) download the check-in list as a PDF via TCPDF.
- **Daily usage lookup**: pick a date and view computer usage for that day (`fetch_data.php` + `script.js`).

### Admin portal (`admin/`)
- Separate admin login, restricted to users with the `admin` role.
- Add and delete **users** (with password strength rules) and **clients**.
- Register **computers/assets**.
- Add **trainers** and **programs** (name, description, allocated day, assigned trainer).

---

## Tech stack

| Layer      | Technology                                   |
|------------|----------------------------------------------|
| Backend    | PHP (`mysqli`, sessions, `password_hash`)    |
| Database   | MySQL 8 / MariaDB                            |
| Frontend   | HTML, CSS, JavaScript, Bootstrap 4.5, Font Awesome 4.7 |
| PDF export | [TCPDF](https://tcpdf.org/)                  |
| Local dev  | XAMPP (Apache + MySQL) or any LAMP stack     |

---

## Project structure

```
american-corner/
├── index.php                  # Landing page with Admin / Staff entry points
├── styles.css
├── client_management.sql      # Database schema with dummy sample data
├── admin/                     # Admin portal
│   ├── admin_login.php / admin_logout.php / admin_session.php
│   ├── admin.php              # User and client management
│   ├── add_program.php, add_trainer.php
│   ├── register_computer.php, register_computer_process.php
│   ├── db.php                 # Database connection
│   └── images/
└── staff/
    └── american/              # Staff portal
        ├── login.php, logout.php, register.php, session.php
        ├── request_reset.php, reset_password.php
        ├── mailer.php, mail_config.example.php   # Gmail SMTP for reset emails
        ├── dashboard.php
        ├── register_client.php, add_user.php
        ├── check_in*.php, check_out*.php        # Client and computer flows
        ├── registereq.php, checkin_equipment.php, checkout_equipment.php
        ├── equipcheckin.php, equipcheckout.php
        ├── add_attendance.php, view_attendance.php
        ├── fetch_data.php, fetch_computers.php, script.js
        ├── db.php             # Database connection
        └── tcpdf/             # Place the TCPDF library here (see below)
```

---

## Database

The database is named **`client_management`**. Main tables:

| Table               | Purpose                                                        |
|---------------------|----------------------------------------------------------------|
| `users`             | Staff and admin accounts (`role` is `admin` or `user`)         |
| `clients`           | Registered clients                                             |
| `check_ins`         | Client check-in / check-out times                              |
| `computer`          | Registered computers                                           |
| `computer_check_in` | Computer usage sessions (client, computer, in/out times)       |
| `equipment`         | Lendable equipment and its status                              |
| `equipment_log`     | Equipment check-in / check-out history                         |
| `password_resets`   | Password reset tokens and expiry times                         |
| `trainers`          | Program trainers                                               |
| `programs`          | Programs with description, allocated day and assigned trainer  |
| `program_attendance`| Attendance records for clients and trainers per program        |

> **Note:** `client_management.sql` contains **dummy data only**. The `trainers`, `programs` and `program_attendance` tables were missing from the original export, so their columns were inferred from the code (`add_program.php`, `add_attendance.php`, `view_attendance.php`).

---

## Getting started

### Prerequisites
- PHP 7.4 or newer with the `mysqli` extension
- MySQL 8 or MariaDB
- Apache (XAMPP, WAMP, MAMP or a LAMP stack)
- A Gmail account with an App Password, for password-reset emails (see step 5 below)

### Installation

1. **Clone the repository** into your web server's document root (for XAMPP, `htdocs`):
   ```bash
   git clone https://github.com/Pozejr/american-corner.git
   ```

2. **Create the database and import the schema:**
   ```bash
   mysql -u root -p -e "CREATE DATABASE client_management;"
   mysql -u root -p client_management < client_management.sql
   ```

3. **Install TCPDF.** The `staff/american/tcpdf/tcpdf.php` file in the repository is an empty placeholder. Download the [TCPDF library](https://github.com/tecnickcom/TCPDF) and copy its contents into `staff/american/tcpdf/`. PDF export on the dashboard will not work without it.

4. **Configure the database connection.** Edit both `admin/db.php` and `staff/american/db.php`:
   ```php
   $servername = "localhost";
   $username   = "root";
   $password   = "";
   $dbname     = "client_management";
   ```

5. **Set up Gmail for password-reset emails.** The "Forgot your password?" page sends its link through Gmail SMTP.
   1. Turn on 2-Step Verification for the Gmail account ([security settings](https://myaccount.google.com/security)).
   2. Create an App Password at <https://myaccount.google.com/apppasswords>. Your normal Gmail password will not work.
   3. Copy `staff/american/mail_config.example.php` to `staff/american/mail_config.php` and fill in your Gmail address and the App Password. This file is git-ignored, so your credentials are never committed.
   4. Optionally set `base_url` in that file to the public address of the app so reset links point to the right place.

   If you get a "certificate verify failed" error on XAMPP/Windows, set `openssl.cafile` in `php.ini` to a CA bundle (for example from <https://curl.se/ca/cacert.pem>), or as a last resort set `'verify_peer' => false`. Failures are written to the PHP error log.

6. **Start Apache and MySQL**, then open the app in your browser:
   ```
   http://localhost/american-corner/
   ```

7. **Sign in or create your own admin.** The sample data includes demo accounts (`admin_demo`, `staff_demo1`, `staff_demo2`) that all use the password `ChangeMe123!`. Change or delete them before real use. To add your own admin, generate a hashed password:
   ```php
   <?php echo password_hash('YourStrongPassword1!', PASSWORD_BCRYPT);
   ```
   ```sql
   INSERT INTO users (username, email, password, role)
   VALUES ('admin', 'you@example.com', '<hash from above>', 'admin');
   ```

---

## Usage

| Who   | Entry point                         | What they do                                              |
|-------|-------------------------------------|-----------------------------------------------------------|
| Admin | `/admin/index.php` → admin login    | Manage users, clients, computers, trainers and programs   |
| Staff | `/staff/american/index.php` → login | Check clients and equipment in and out, record attendance |

The landing page (`index.php`) links to both portals.

---

## Known limitations and security notes

This project was built as an internship system and is best treated as a starting point. Before using it in production, consider:

- **SQL injection:** several scripts (for example `admin/admin.php`, `admin/admin_login.php`, `staff/american/register.php`; the password-reset pages already use prepared statements) build queries by concatenating user input. Switch these to prepared statements, as `dashboard.php` and `add_program.php` already do.
- **Database credentials:** the default is `root` with an empty password. Use a dedicated MySQL user with a strong password and move credentials out of version control.
- **Demo accounts:** the sample users share a known password. Remove them or change the passwords before deploying.
- **Hard-coded paths:** some links and defaults assume a specific local setup (for example `/dashboard.php` and a Windows `htdocs` path for profile pictures).
- **Duplicate files:** image copies exist in several folders and could be consolidated.

---

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/my-change`)
3. Commit your changes and open a pull request

---

## Credits

Developed by KNLS Attachés, May–August 2024, for the American Corner at the Kenya National Library Service.
