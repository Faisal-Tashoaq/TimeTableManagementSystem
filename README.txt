TIMETABLE MANAGEMENT SYSTEM - PHP + MYSQL BACKEND

IMPORTANT
This package provides the PHP/MySQL backend and database foundation. Your existing HTML pages still need their JavaScript connected to these endpoints. Do not delete your current HTML/CSS or sidebars.

INSTALL
1. Keep your existing project folder:
   C:\xampp\htdocs\TimeTableManagementSystem
2. Copy the config, includes, auth, database.sql, api.php and setup_admin.php files from this package into that folder.
3. Start Apache and MySQL in XAMPP.
4. Open http://localhost/phpmyadmin
5. Import database.sql.
6. Edit config/database.php if your MySQL username/password differs from default XAMPP.
7. Open http://localhost/TimeTableManagementSystem/setup_admin.php
8. Create the administrator username and a strong password (10+ characters).
9. DELETE setup_admin.php after the admin account is created.
10. Test login endpoint by connecting your login form to auth/login.php.

LOGIN REQUEST
POST JSON to auth/login.php:
{"role":"admin","username":"your-admin-username","password":"your-password"}
For staff use role "staff" and teacher code as username.
For students use role "student" and roll number as username.
Successful login creates a PHP session cookie.

CHECK CURRENT SESSION
GET auth/me.php

LOGOUT
POST auth/logout.php

API EXAMPLES
GET api.php?entity=teachers
GET api.php?entity=students
GET api.php?entity=subjects
GET api.php?entity=classes
GET api.php?entity=classrooms
GET api.php?entity=timetable

POST JSON to api.php with entity/action fields:
{"entity":"subjects","action":"save","code":"ITE501","name":"Database Systems","semester":5}
{"entity":"classes","action":"save","department":"B.Tech ITE","semester":5,"section":"A"}
{"entity":"classrooms","action":"save","roomName":"Lab 1","building":"Block A","roomType":"Laboratory","capacity":30}
{"entity":"teachers","action":"save","name":"Teacher Name","teacherId":"T001","department":"ITE","email":"teacher@example.com","phone":"9999999999"}
{"entity":"students","action":"save","name":"Student Name","rollNo":"ITE23001","batch":"2023-2027","class_id":1}
{"entity":"timetable","action":"save","day":"Monday","subject_id":1,"teacher_id":1,"class_id":1,"classroom_id":1,"start_time":"09:00","end_time":"10:00"}
Delete:
{"entity":"subjects","action":"delete","id":1}

SECURITY
- Passwords are stored using PHP password_hash(), never in localStorage.
- Teacher/student creation generates a random one-time password and returns it only in the creation response. Show it once to the admin, then require a password change.
- Timetable conflicts are checked on the server for overlapping teacher, class, or classroom slots.
- All data writes use prepared SQL statements.
- Use HTTPS when deployed publicly.
- The API requires a logged-in PHP session. Admin-only write actions are enforced server-side.

INTEGRATION STATUS
Backend/database foundation is provided. Existing pages (firstpage.html, admin-dashboard.html, teachers.html, subjects.html, classes.html, classrooms.html, students.html, timetable.html, profile pages, staff pages, student pages, and view-timetable pages) need their localStorage/demo JavaScript replaced with fetch() calls to these PHP endpoints. Their current CSS/layout should be retained. The next integration pass should connect one page at a time, starting with firstpage.html login, then admin CRUD pages, timetable, and role dashboards.


PAGE PROTECTION
Before making the system live, rename protected HTML pages to .php and put this at the very top, before any HTML output:
<?php $allowedRoles = ['admin']; require_once __DIR__ . '/includes/page_guard.php'; ?>
Use ['staff'] for staff-only pages and ['student'] for student-only pages. For pages shared by multiple roles, list the allowed roles. The landing/login page remains public. After successful login, redirect by role to the matching dashboard PHP page.
