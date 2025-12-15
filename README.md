# School Management System

A comprehensive PHP-based web application for managing school data including teachers, classes, pupils, and parents.

## Features

- **Full CRUD Operations**: Create, Read, Update, and Delete for all entities
- **One-to-One Relationship**: Teachers can only teach one class
- **One-to-One Relationship**: Pupils can only be in one class
- **JavaScript Validation**: Client-side form validation for better user experience
- **Modern UI**: Clean, professional interface
- **Database Integration**: MySQL database with proper relationships

## Database Structure

- **Teachers**: Name, address, phone, salary, background check
- **Classes**: Class name, capacity, assigned teacher (one-to-one)
- **Pupils**: Name, address, medical info, assigned class
- **Parents**: Name, address, phone
- **Pupil-Parent Links**: Many-to-many relationship between pupils and parents

## Setup Instructions

1. **Database Setup**:
   - Import `setup_database.sql` to create the database and tables
   - Update `db.php` with your database credentials

2. **Server Requirements**:
   - PHP 7.4 or higher
   - MySQL 5.7 or higher
   - Apache web server (XAMPP recommended)

3. **Installation**:
   - Place files in your web server directory (e.g., `htdocs/WebAPP`)
   - Ensure Apache and MySQL are running
   - Access via `http://localhost/WebAPP/`

## File Structure

- `index.php` - Homepage with navigation and statistics
- `teachers.php` - Add teacher form
- `classes.php` - Add class form
- `Pupil.php` - Add pupil form
- `parents.php` - Add parent form
- `pupil_parent.php` - Link parent to pupil form
- `view_*.php` - View all records pages
- `edit_*.php` - Edit forms
- `update_*.php` - Update handlers
- `delete_*.php` - Delete handlers
- `insert_*.php` - Insert handlers

## Technologies Used

- PHP
- MySQL
- JavaScript
- HTML/CSS

## License

This project is open source and available for educational purposes.

