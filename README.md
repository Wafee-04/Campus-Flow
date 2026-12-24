# Campus Flow MVC - Maintenance Staff
Requirements: PHP 8+, MySQL/MariaDB, Apache (XAMPP recommended).

Setup:
1. Put this folder in XAMPP's htdocs.
2. Start Apache and MySQL.
3. Import database/campus_flow.sql in phpMyAdmin.
4. Check app/config/database.php credentials.
5. Open http://localhost/CampusFlow_MVC/public/
Demo login: maintenance@campusflow.test / password

Routes: ?page=login, dashboard, complaints, tasks, logout.
Models contain SQL; Controllers handle requests; Views render pages.
AJAX endpoints are under public/ajax.
