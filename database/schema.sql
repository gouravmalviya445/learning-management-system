DROP DATABASE IF EXISTS lms_db;
CREATE DATABASE lms_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lms_db;

CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('Admin', 'Instructor', 'Student') NOT NULL,
    reset_token VARCHAR(255) NULL,
    reset_expires DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    thumbnail VARCHAR(255),
    instructor_id INT NOT NULL,
    category_id INT NULL,
    status ENUM('Draft', 'Published') DEFAULT 'Draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (instructor_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE modules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    module_order INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE lessons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    module_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT,
    pdf_resource VARCHAR(255),
    video_resource VARCHAR(255),
    lesson_order INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE
);

CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY (student_id, course_id),
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE lesson_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    lesson_id INT NOT NULL,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY (student_id, lesson_id),
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
);

-- Seed Data
INSERT INTO settings (setting_key, setting_value) VALUES ('site_name', 'LearnHub LMS'), ('allow_registration', '1');

INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@example.com', '$2y$10$.tSc5vFbPcPzqT9KxcruNul5D.eenfKHwKAu1LB4Qjac6g88OT2Ju', 'Admin'),
('Teacher', 'teacher@example.com', '$2y$10$frFOKBwy8yHlwz2dS/LR9e359cwhU/oB8bS.gFZ9BzFet.FPpBXOm', 'Instructor'),
('Student 1', 'student1@example.com', '$2y$10$JlH3J4aCTMaD/dOuadQEB.4g4xjO2teleynvmT.ogA6qgchyffdNm', 'Student'),
('Student 2', 'student2@example.com', '$2y$10$JlH3J4aCTMaD/dOuadQEB.4g4xjO2teleynvmT.ogA6qgchyffdNm', 'Student');

INSERT INTO categories (name) VALUES ('Programming'), ('Design'), ('Marketing');

INSERT INTO courses (title, description, thumbnail, instructor_id, category_id, status) VALUES
('PHP for Beginners', 'Learn the basics of Core PHP.', 'default.jpg', 2, 1, 'Published'),
('Advanced PHP', 'Master MVC, PDO, and OOP.', 'default.jpg', 2, 1, 'Published'),
('Web Security 101', 'Learn CSRF, XSS, and more.', 'default.jpg', 2, 1, 'Draft');

INSERT INTO modules (course_id, title, module_order) VALUES
(1, 'Getting Started', 1),
(1, 'Advanced Concepts', 2),
(2, 'Object Oriented', 1),
(3, 'Security Basics', 1);

INSERT INTO lessons (module_id, title, content, lesson_order) VALUES
(1, 'Introduction to PHP', '<p>PHP is a server-side scripting language.</p>', 1, NULL, NULL),
(1, 'Variables and Data Types', '<p>Learn about strings, integers, arrays.</p>', 2, NULL, NULL),
(2, 'Control Structures', '<p>If statements, loops, etc.</p>', 1, NULL, NULL),
(2, 'Functions', '<p>Creating and using functions.</p>', 2, NULL, NULL),
(2, 'Forms and Superglobals', '<p>Handling POST and GET requests.</p>', 3, NULL, NULL),
(3, 'Object-Oriented Programming', '<p>Classes and Objects in PHP.</p>', 1, NULL, NULL),
(3, 'PDO and Database Access', '<p>Secure database queries.</p>', 2, NULL, NULL),
(3, 'Building an MVC Framework', '<p>Routing, Controllers, Views.</p>', 3, NULL, NULL),
(4, 'Understanding CSRF', '<p>How to prevent Cross-Site Request Forgery.</p>', 1, NULL, NULL),
(4, 'Preventing XSS', '<p>Sanitizing inputs and escaping outputs.</p>', 2, NULL, NULL);

INSERT INTO enrollments (student_id, course_id) VALUES (3, 1), (4, 1), (3, 2);
