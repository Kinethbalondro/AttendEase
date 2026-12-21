ATTENDEASE - PHP + MYSQL PROJECT

PAGES
1. index.php     - Public home page
2. login.php     - Administrator login
3. dashboard.php - Summary dashboard (login required)
4. students.php  - Student CRUD: Create, Read, Update, Delete
5. attendance.php- Record and view attendance
6. logout.php    - End administrator session

REQUIREMENTS
- XAMPP (Apache + MySQL)
- PHP 7.4+ (PHP 8 recommended)
- MySQL / MariaDB

INSTALLATION
1. Extract the AttendEase folder into C:\xampp\htdocs\
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Open http://localhost/phpmyadmin
4. Choose Import, select AttendEase/database.sql, then click Import.
5. Check config/database.php. Default XAMPP settings are root with an empty password.
6. Open http://localhost/AttendEase/index.php

DEMO LOGIN
Email: admin@attendease.com
Password: password

FEATURES
- Public landing page
- Administrator login with PHP password verification
- Session-protected dashboard and management pages
- Student CRUD using prepared SQL statements
- Attendance recording with Present / Absent / Late status
- Duplicate attendance for the same student and date updates the existing status

For a real deployment, change the demo password and use HTTPS.
