# SCURMS - Smart College Utility & Resources Management System

A web-based system for managing college resources — room booking, equipment requests, and complaint handling — with role-based access for Admin, Faculty, and Students.

## Features

- **Room Booking** — Book classrooms/labs with admin approval tracking
- **Equipment Requests** — Request projectors, laptops, etc. with quantity management
- **Complaint System** — Submit complaints with priority levels, resolved by admin
- **User Management** — Admin manages faculty and student accounts
- **Reports** — View booking, equipment, and complaint statistics
- **Role-Based Access** — Three separate panels (Admin, Faculty, Student)

## Tech Stack

- **Frontend:** HTML, CSS, Font Awesome
- **Backend:** PHP
- **Database:** MySQL
- **Server:** XAMPP / Apache

## Installation

1. Clone the repo
2. Move to your web server directory (e.g., XAMPP `htdocs`)
3. Create database `scurms_db` in phpMyAdmin
4. Edit `config/db.php` with your DB credentials (default port: 3307)
5. Open `http://localhost/SCURMS` in browser

## Project Structure

<table>
<tr><th>Path</th><th>Description</th></tr>
<tr><td><code>admin/</code></td><td>Admin panel — dashboard, bookings, rooms, equipment, complaints, reports</td></tr>
<tr><td><code>assets/css/</code></td><td>Stylesheets</td></tr>
<tr><td><code>auth/</code></td><td>Login, Register, Profile, Logout</td></tr>
<tr><td><code>config/</code></td><td>Database configuration</td></tr>
<tr><td><code>faculty/</code></td><td>Faculty panel — dashboard, room/equipment booking, complaints</td></tr>
<tr><td><code>student/</code></td><td>Student panel — dashboard, room/equipment booking, complaints</td></tr>
<tr><td><code>index.php</code></td><td>Landing page</td></tr>
</table>
