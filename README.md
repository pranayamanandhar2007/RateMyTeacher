# Rate My Teacher

Rate My Teacher is a PHP and MySQL web application for discovering teachers and sharing course experience reviews. Students can search the teacher directory, filter results, view teacher profiles, submit ratings, vote on helpful reviews, and report inappropriate content. Administrators can moderate reviews, manage professors and departments, and view moderation analytics.

## Features

- Institutional student registration and login
- KMC email validation (`@kmcen.edu.np`)
- Teacher and course search with rating filters
- Teacher profiles with overall and subject-specific statistics
- Quality and difficulty ratings, take-again feedback, and written reviews
- Helpful-review voting and duplicate-report prevention
- Automated review safety checks for unsafe or unsuitable content
- Admin dashboard with pending reviews and report moderation
- Professor and department management
- Responsive Bootstrap-based interface

## Technology Stack

- PHP
- MySQL and MySQLi
- HTML5 and CSS3
- Bootstrap 5
- Font Awesome
- PHPUnit

## Project Structure

```text
.
├── admin/                 Admin dashboard and management pages
├── config/
│   └── dbconn.php         Database connection settings
├── css/                   Application styles
├── images/                Logos and static images
├── includes/              Authentication and shared PHP helpers
├── js/                    Frontend JavaScript
├── pages/                 Student-facing pages
├── tests/                 PHPUnit unit, integration, and system tests
├── database.sql           Database schema and demo data
├── index.php              Public landing page
└── composer.json           PHPUnit development dependency
```

## Requirements

- PHP 8.1 or newer
- PHP MySQLi extension
- MySQL 8.0 or MariaDB
- Apache or the PHP built-in development server
- Composer

The project uses Bootstrap, Font Awesome, and Google Fonts through public CDNs, so an internet connection is required for those assets.

## Installation

### 1. Clone the repository

```powershell
git clone https://github.com/pranayamanandhar2007/RateMyTeacher.git
cd RateMyTeacher
```

### 2. Import the database

Create and populate the database using MySQL or phpMyAdmin:

```powershell
mysql -u root -p < database.sql
```

The SQL file creates the `RateMyTeacher` database, all required tables, and local demo data.

### 3. Configure the database connection

Update [config/dbconn.php](config/dbconn.php) with the credentials for your local MySQL server:

```php
$servername = "localhost";
$username = "root";
$password = "your_mysql_password";
$db = "RateMyTeacher";
```

### 4. Install development dependencies

```powershell
composer install
```

### 5. Start the application

From the project root, run:

```powershell
php -S localhost:8000
```

Open `http://localhost:8000` in a browser.

With XAMPP, place or clone the project inside `htdocs`, start Apache and MySQL, then open `http://localhost/RateMyProfessor`.

## Using the Application

### Student accounts

1. Open the registration page.
2. Register with an email ending in `@kmcen.edu.np`.
3. Select a course and enrollment year.
4. Use a password with at least eight characters.
5. Sign in and browse or search for teachers.

### Ratings

Signed-in students can:

- Submit quality and difficulty ratings from 1 to 5
- Choose whether they would take the course again
- Write a review
- Mark approved reviews as helpful
- Report reviews that require moderation

Safe submissions are approved automatically. Reviews that trigger safety rules remain pending until an administrator reviews them.

### Admin portal

Open:

```text
http://localhost:8000/admin/login.php
```

The database seed includes an `admin` account. Set or reset the administrator password through a secure PHP password hash before using the application, as credentials must not be stored as plaintext.

Example:

```powershell
php -r "echo password_hash('choose-a-strong-password', PASSWORD_DEFAULT), PHP_EOL;"
```

Update the `admin.password` column with the resulting hash.

## Database Tables

The main tables are:

- `students` - student accounts
- `teachers` - teacher directory
- `subjects` - subjects and courses
- `teacher_subjects` - teacher-to-subject assignments
- `ratings` - reviews and numerical ratings
- `rating_helpful_votes` - helpful-review votes
- `rating_reports` - review reports
- `admin` - administrator accounts

```


