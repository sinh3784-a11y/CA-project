-- Smart Attendance Database Setup
-- Run this SQL in phpMyAdmin or MySQL CLI

CREATE DATABASE IF NOT EXISTS Smart_Attendance CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE Smart_Attendance;

-- Admins Table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(150) DEFAULT 'Administrator',
    email VARCHAR(150) DEFAULT '',
    school_name VARCHAR(200) DEFAULT 'SETEC Institute',
    school_address VARCHAR(300) DEFAULT 'Phnom Penh, Cambodia',
    school_phone VARCHAR(50) DEFAULT '012 345 678',
    school_email VARCHAR(150) DEFAULT 'info@stec.edu.kh',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin (password: admin123)
INSERT INTO admins (username, password, full_name, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@gmail.com')
ON DUPLICATE KEY UPDATE username=username;

-- Students Table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(150) NOT NULL,
    gender ENUM('Male','Female') DEFAULT 'Male',
    class_name VARCHAR(50) DEFAULT '',
    qr_image VARCHAR(255) DEFAULT '',
    image_student VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Attendance Table
CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    attendance_time TIME NOT NULL,
    status ENUM('Present','Absent') DEFAULT 'Present',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (student_id, attendance_date)
);

-- Sample Students
INSERT INTO students (student_code, full_name, gender, class_name) VALUES
('ST001', 'YI YONGSINH', 'Male', 'IT-2A'),
('ST002', 'SOK SREYNEANG', 'Female', 'IT-2A'),
('ST003', 'CHHORN DAVID', 'Male', 'IT-2B'),
('ST004', 'NUTH SOPHEAK', 'Male', 'IT-2A'),
('ST005', 'TEP SOKHIM', 'Female', 'IT-2B')
ON DUPLICATE KEY UPDATE student_code=student_code;

SELECT 'Database setup complete!' AS message;
