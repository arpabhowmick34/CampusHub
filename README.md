# 🚀 CampusHub Pro

---

## 📌 Overview

CampusHub Pro is a university management website that puts every campus service in one place.
Students can read notices, check the bus timetable, file complaints, post lost and found items,
share study materials and join clubs, all from one account with search on every page.

---

## 👥 Group Details

* **Group Number:** 07
* **Course Name:** Database Management System
* **Instructor:** Md. Fahmidur Rahman Sakib

### 🧑‍🤝‍🧑 Team Members

| Name                  | ID          | Contribution                                                                                                        |
| --------------------- | ----------- |---------------------------------------------------------------------------------------------------------------------|
| Arpa Bhowmick         | 242-115-289 | Authentication (login, registration, forgot password, OTP), Bus Information, Lost & Found, Complaints, Manage Users |
| Taiba Chowdhury       | 242-115-280 | Notices module                                                                                                      |
| Tamanna Jahin Manha   | 242-115-281 | Clubs module                                                                                                        |
| Baishakhy Paul Bristy | 242-115-278 | Study Materials module                                                                                              |

---

## 🎯 Objective

In our university every service is in a different place. Notices are on a board, bus timings you ask
from a friend, complaints you make in the office, and clubs you hear about from other students.
Nothing can be searched, so students waste time and sometimes miss important information.

CampusHub Pro solves this by keeping all of it in one website. Everything is behind one login, every
list has a search box and filters, and each user only sees what their role allows. It also saves
paperwork because complaints and club requests are handled inside the system.

---

## ✨ Features

* ✅ Register and login, with unique student ID and email
* ✅ Password rules (8 characters, one capital, one small letter, one number) and bcrypt hashing
* ✅ Forgot password with a 6 digit code sent by email, valid for 5 minutes
* ✅ Profile page to edit details, upload or remove a photo, and change password
* ✅ Three roles: student, club leader and admin
* ✅ Notices, with search, department filter and file attachment
* ✅ Bus schedule from the real university timetable, with stop search and next bus countdown
* ✅ Complaints with a status workflow (pending, in progress, resolved) and admin reply
* ✅ Lost and found, with photo upload and a claimed status
* ✅ Study materials, with upload, download and a download counter
* ✅ Clubs, with join requests, member approval and announcements
* ✅ Student dashboard and admin dashboard with live counts and bar charts
* ✅ Admin panel to manage users, notices, buses, clubs and complaints
* ✅ Search, filter and sort on every list page

---

## 🖼️ Project Preview

### 🔹 UI Screenshots

**Login page**

![Login](docs/screenshots/01-login.png)

**Student dashboard**

![Student dashboard](docs/screenshots/03-student-dashboard.png)

**Bus schedule**

![Bus schedule](docs/screenshots/04-bus-schedule.png)

**Complaints (admin view)**

![Admin complaints](docs/screenshots/06-admin-complaints.png)

**Clubs**

![Clubs](docs/screenshots/07-clubs.png)

**Admin dashboard**

![Admin dashboard](docs/screenshots/08-admin-dashboard.png)

<details>
<summary>More screenshots</summary>

**Registration**

![Register](docs/screenshots/02-register.png)

**Notices**

![Notices](docs/screenshots/05-notices.png)

**Profile**

![Profile](docs/screenshots/09-profile.png)

**Study materials**

![Study materials](docs/screenshots/10-study-materials.png)

</details>

### 🔹 ER Diagram

![ER Diagram](docs/screenshots/er-diagram.png)

9 tables and 8 foreign keys. The `users` table is in the middle because six tables point back to it.
`bus_routes` has no foreign key because a bus trip belongs to the university, not to a user.

---

## 🏗️ Tech Stack

**Frontend:**
Bootstrap 5.3 from CDN with our own `style.css` on top. The pages use the Bootstrap grid, cards,
tables and badges, so they also work on a mobile screen. The sidebar turns into a slide out menu on
small screens. The only JavaScript is the Bootstrap bundle and a confirm box before deleting
something.

**Backend:**
Plain PHP 8.2, no framework. There is one class for each table inside `classes/`, and every class
extends the `Database` class. All the SQL is inside these classes. The pages in `views/` and `admin/`
handle their own `$_POST` and print the HTML, so a page never writes SQL and a class never prints
HTML. Login is kept in the session, and two small files `auth_check.php` and `admin_check.php`
protect the pages. Emails are sent with PHPMailer.

**Database:**
MySQL 8.4 with the InnoDB engine, so foreign keys really work. There are 9 tables and 8 foreign keys.
`users` is the main table and six other tables point to it. `club_members` is a junction table that
connects students and clubs, with a UNIQUE key so a student cannot join the same club twice. Every
query is a prepared statement with `bind_param()`, so SQL injection does not work. Two delete rules
are used: RESTRICT stops a user being deleted while they still own rows, and CASCADE removes club
members and announcements when a club is deleted.

---

## ⚙️ Installation & Setup

```bash
# Clone the repository
git clone https://github.com/your-username/CampusHub.git

# Put the folder inside your web folder
#   Windows : C:\xampp\htdocs\CampusHub
#   Mac     : /Applications/XAMPP/htdocs/CampusHub

# Make the settings file (it is not in the repo because it has passwords)
cp config/config.example.php config/config.php

# Open config/config.php and write your MySQL username and password
#   define("DB_HOST", "127.0.0.1");   <- keep 127.0.0.1, not localhost
#   define("DB_USER", "root");
#   define("DB_PASS", "");

# Import the database
mysql -u root -p < database/campushub.sql            # 9 tables
mysql -u root -p campushub < database/bus_seed.sql   # 5 bus trips
mysql -u root -p campushub < database/demo_seed.sql  # test accounts and demo data

# Start XAMPP and open
#   http://localhost/CampusHub/
```

If you do not use XAMPP you can run it directly:

```bash
php -S localhost:8000
```

You can also import `database/campushub_export.sql` instead of the three files above. It has the
tables and all the data in one file. In phpMyAdmin use the Import tab.

### Test accounts

| Email                    | Password    | Role                          |
| ------------------------ | ----------- | ----------------------------- |
| admin@gmail.com          | Admin1234   | Admin                         |
| radhika@gmail.com        | Radhika1234 | Club leader of Debate Society |
| arpabhowmick88@gmail.com | Arpa1234    | Student                       |

---

## 🗂️ Project Structure

```
/CampusHub
│── index.php                first page
│── logout.php
│── config/                  settings, database connection, mail setup
│── classes/                 one class for each table (all the SQL)
│── includes/                login guards, helper functions, header, sidebar, footer
│── views/                   pages for logged in users
│── admin/                   pages only for admin
│── uploads/                 profile photos, item photos, notices, study materials
│── database/                the .sql files
│── docs/                    documentation, ER diagram, screenshots
│── assets/css/style.css
│── PHPMailer/               email library
│── README.md
```

---

## 🎥 Demo Video

👉 [Watch Project Demo](#) *(add your video link here)*
