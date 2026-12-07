# CampusConnect — Campus Event Management System

A PHP/MySQL database-driven web application developed for ULAB CSE 3120 (Web Programming), Fall 2026.

## Features
- Browse upcoming campus events and event details.
- Register students for an event.
- Prevent duplicate active registrations for the same event/email.
- Cancel a registration using the registered email and one-time cancellation code.
- Admin login and event CRUD (create, read, update, delete).
- Seat availability count and capacity validation.
- Responsive layout, server-side validation, PDO prepared statements, HTML escaping and CSRF tokens.

## Technology
HTML5, CSS3, JavaScript-free progressive form interactions, PHP 8+, MySQL 8+/MariaDB, PDO.

## Local setup (XAMPP)
1. Install and start Apache and MySQL from XAMPP.
2. Copy the `Campus_Event_Management_System` folder into `xampp/htdocs/`.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database.sql`. It creates the `campus_events` database and sample events.
5. Check `config.php`. Default XAMPP settings are host `localhost`, user `root`, blank password.
6. Visit `http://localhost/Campus_Event_Management_System/`.
7. Admin URL: `http://localhost/Campus_Event_Management_System/admin/login.php`.

## Demo admin account
- Username: `admin`
- Password: `Admin@123`

**Important:** Change the demo password hash in the database before using this outside a local classroom demonstration. Generate a new hash with PHP: `echo password_hash('your-new-password', PASSWORD_DEFAULT);` and update the `admins.password_hash` field.

## Database design
- `admins`: administrator login records.
- `events`: event information and seat capacity.
- `registrations`: student registrations, unique cancellation code, and active/cancelled status.
- Relationship: one event has many registrations. Deleting an event cascades to its registrations.

## Main workflow
1. Admin creates an event.
2. Students browse upcoming events.
3. Student submits name, student ID and email.
4. Server checks capacity and duplicate active registration, then creates a registration and returns a cancellation code.
5. Student may cancel using their email and code.
6. Admin edits or deletes events from the dashboard.

## Notes and limitations
- This is an academic prototype, not a production deployment.
- Email confirmation is not configured; the cancellation code is shown after successful registration and should be saved by the student.
- Admin password rotation, HTTPS, rate limiting, audit logs and verified university email integration should be added before production use.
- Add real screenshots from your own local run to the report if your instructor expects evidence of execution.
