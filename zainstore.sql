CREATE DATABASE IF NOT EXISTS zainstore;
USE zainstore;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    fine_per_day DECIMAL(6,2) NOT NULL DEFAULT 10.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    isbn VARCHAR(50) NOT NULL UNIQUE,
    total_copies INT NOT NULL DEFAULT 1,
    copies_available INT NOT NULL DEFAULT 1,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS issued_books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    book_id INT NOT NULL,
    issue_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE DEFAULT NULL,
    status ENUM('Issued', 'Returned') NOT NULL DEFAULT 'Issued',
    fine_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

INSERT INTO users (name, email, password, role) VALUES
('Library Admin', 'admin@zainlibrary.com', 'admin123', 'admin'),
('Student User', 'student@zainlibrary.com', 'student123', 'student');

INSERT INTO students (user_id, phone, fine_per_day) VALUES
(2, '03123456789', 10.00);

INSERT INTO books (title, author, category, isbn, total_copies, copies_available, description) VALUES
('Modern PHP Programming', 'Ayesha Khan', 'Programming', '978-1-23456-789-0', 5, 5, 'Learn modern PHP development with practical examples.'),
('Database Systems', 'Ali Ahmed', 'Database', '978-1-23456-789-1', 3, 3, 'A comprehensive guide to relational database design.'),
('Web Application Security', 'Sara Iqbal', 'Security', '978-1-23456-789-2', 4, 4, 'Best practices for securing web applications and user data.');
