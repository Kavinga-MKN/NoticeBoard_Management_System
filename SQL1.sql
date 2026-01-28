CREATE DATABASE NoticeBoardDB;
USE NoticeBoardDB;


CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100),
    password VARCHAR(255) NOT NULL,
    role ENUM('student','admin') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);



INSERT INTO users (username, email, password, role) VALUES
('student1', 'student1@example.com', '1234', 'student'),
('student2', 'student2@example.com', '1234', 'student'),
('admin', 'admin@example.com', 'admin123', 'admin');



CREATE TABLE notices (
    notice_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category ENUM('General', 'Examination', 'Event', 'Urgent') NOT NULL,
    target_department ENUM(
        'All Departments',
        'Faculty of Technological Studies',
        'Faculty of Applied Science',
        'Faculty of Management'
    ) NOT NULL DEFAULT 'All Departments',
    content TEXT NOT NULL,
    attachment VARCHAR(255) DEFAULT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);



INSERT INTO notices (title, category, target_department, content, created_by)
VALUES
('Exam Notice', 'Examination', 'Faculty of Technological Studies', 'Exam details', 1),
('Event Notice', 'Event', 'All Departments', 'Event details', 1),
('General Notice', 'General', 'All Departments', 'General info', 1);

