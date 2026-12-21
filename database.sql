CREATE DATABASE IF NOT EXISTS attendease CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE attendease;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_no VARCHAR(30) NOT NULL UNIQUE,
  full_name VARCHAR(120) NOT NULL,
  course VARCHAR(80) NOT NULL,
  year_level VARCHAR(20) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  attendance_date DATE NOT NULL,
  status ENUM('Present','Absent','Late') NOT NULL,
  CONSTRAINT fk_attendance_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  UNIQUE KEY unique_student_day (student_id, attendance_date)
);

-- Demo login: admin@attendease.com / password
-- Password hash is generated for the word "password".
INSERT INTO users (full_name,email,password)
SELECT 'System Administrator','admin@attendease.com',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llA3J4e4K9X5f7fQ5b8eK'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email='admin@attendease.com');

INSERT IGNORE INTO students (student_no,full_name,course,year_level) VALUES
('2026-001','Alex Santos','BSIT','1st Year'),
('2026-002','Jamie Cruz','BSIT','2nd Year'),
('2026-003','Taylor Reyes','BSCS','1st Year');
