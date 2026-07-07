# LearnHub LMS - Core PHP

A clean, premium, secure, and fully functional Learning Management System MVP built strictly with Core PHP, MySQL, and modern CSS. It strictly adheres to the requirements of not using any external frameworks, JavaScript, or AJAX.

## ✨ Features

- **Premium UI**: Modern layout with Google Fonts (Inter), glassmorphism hints, and custom CSS without relying on JS.
- **Three User Roles**: Admin, Instructor, Student.
- **Authentication**: Registration, Login, Forgot Password, and Reset Password token system.
- **Admin Dashboard**: Manage user roles, create global course categories, view all enrollments, and toggle platform settings (like enabling/disabling registration).
- **Instructor Dashboard**: Create courses and categorize them. Structure courses deeply using **Modules** and **Lessons**.
- **Resources**: Instructors can upload both **Video files** and **PDFs** directly to lessons.
- **Student Dashboard**: Browse published courses, enroll, track module/lesson progress natively via visual progress bars, watch videos, and download PDFs.
- **Security**: CSRF protection on all forms, Prepared Statements (PDO) for SQL Injection prevention, Password Hashing (bcrypt).

## 🚀 How to Run (Windows & Linux via XAMPP)

Because the project relies on Apache `.htaccess` URL rewriting, XAMPP is the recommended environment.

### Option 1: Using XAMPP (Recommended)

#### For Windows Users:
1. **Move the Project**: Copy the entire `lms` folder into your XAMPP `htdocs` directory (typically `C:\xampp\htdocs\lms`).
2. **Start XAMPP**: Open the XAMPP Control Panel and click "Start" next to both **Apache** and **MySQL**.
3. **Set Permissions**: (Optional on Windows) Ensure your `uploads` folder is not set to Read-Only so PHP can save videos and PDFs.
4. **Initialize Database**: 
   - Open your browser and go to `http://localhost/phpmyadmin`
   - Create a new database named `lms_db` (Collation: `utf8mb4_unicode_ci`)
   - Click "Import" and select the `database/schema.sql` file from your project folder to build the tables and insert the demo data.
5. **Open Browser**: Navigate to [http://localhost/lms](http://localhost/lms).

#### For Linux Users:
1. **Start XAMPP** (Apache & MySQL):
   ```bash
   sudo /opt/lampp/lampp start
   ```
2. **Symlink the Project**:
   Link your project folder to the XAMPP `htdocs` directory so it can be served. Assuming your code is on the Desktop:
   ```bash
   sudo ln -sfn /home/gourav/Desktop/code/lms /opt/lampp/htdocs/lms
   ```
3. **Set Permissions**:
   Make the uploads directory writable for videos and PDFs:
   ```bash
   chmod -R 777 /home/gourav/Desktop/code/lms/uploads
   ```
4. **Initialize Database**:
   Import the schema and seed data into the MySQL server:
   ```bash
   /opt/lampp/bin/mysql -u root -e "CREATE DATABASE IF NOT EXISTS lms_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   /opt/lampp/bin/mysql -u root lms_db < /home/gourav/Desktop/code/lms/database/schema.sql
   ```
5. **Open Browser**:
   Navigate to [http://localhost/lms](http://localhost/lms).

### Option 2: Using PHP Built-in Server (OS Independent)
If you prefer not to use Apache and your MySQL server is already running in the background:

1. Open your terminal or command prompt and navigate to the project directory.
2. Run the PHP built-in server:
   ```bash
   php -S localhost:8000
   ```
   *(For Linux XAMPP users, you may need to use `/opt/lampp/bin/php -S localhost:8000`)*
3. Access the app at [http://localhost:8000](http://localhost:8000).

*(Note: The built-in server resolves routes properly via `index.php` just like Apache).*

## 🔐 Demo Accounts

All seed users have their passwords pre-hashed and ready for use:

- **Admin:** `admin@example.com` / Password: `admin123`
- **Instructor:** `teacher@example.com` / Password: `teacher123`
- **Student 1:** `student1@example.com` / Password: `student123`

## 📁 Project Structure

- `app/controllers`: MVC Controllers handling Auth, Admin, Instructor, and Student logic.
- `app/models`: Database wrappers (Course, Module, Lesson, Category, User, Setting).
- `app/views`: Clean HTML5 views utilizing custom CSS (`style.css`).
- `config/database.php`: Secure PDO DB connection class.
- `database/schema.sql`: Database schema and robust mock data.
- `public/css/style.css`: The central stylesheet enforcing the premium aesthetic.
- `index.php`: The main router resolving all application paths.
