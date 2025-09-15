# Student Management System (PHP, MySQL)

## Features

- User roles: Main Admin, Sub Admin, Student
- Attendance marking and stats (charts, calendar)
- Test marks upload (with photo)
- Student profile photo upload
- Role-based dashboards (admin, sub-admin, student)
- Responsive UI (Bootstrap)

## Setup

1. Import `sql/schema_with_dummy_data.sql` into your MySQL.
2. Configure `config/db.php` for your DB credentials.
3. Place project in your web root (e.g., XAMPP/htdocs).
4. Place Chart.js and FullCalendar in `js/` (or use CDN links).
5. Login as:
   - Main Admin: alice@school.com / adminpass
   - Sub Admin: bob@school.com / subpass
   - Student: charlie@student.com / studpass

## Customization

- Add more fields/tables as needed for your use case.
- Expand the UI for editing, deleting, and file uploads.

## Libraries Used

- Bootstrap (UI)
- Chart.js (Charts)
- FullCalendar (Calendar)