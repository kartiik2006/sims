-- =============================================
-- Student Information Management System (SIMS)
-- MySQL Database Schema
-- =============================================

CREATE DATABASE IF NOT EXISTS sims_db;
USE sims_db;

-- =============================================
-- 1. Users Table (Authentication)
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff') NOT NULL DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- 2. Students Table
-- =============================================
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    contact VARCHAR(20) NOT NULL,
    address TEXT,
    department VARCHAR(100) NOT NULL,
    semester INT NOT NULL CHECK (semester BETWEEN 1 AND 8),
    admission_number VARCHAR(50) NOT NULL UNIQUE,
    admission_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_department (department),
    INDEX idx_name (name),
    INDEX idx_semester (semester)
) ENGINE=InnoDB;

-- =============================================
-- 3. Courses Table
-- =============================================
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_name VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- 4. Student_Courses Table (Many-to-Many)
-- =============================================
CREATE TABLE IF NOT EXISTS student_courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_enrollment (student_id, course_id),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- 5. Attendance Table
-- =============================================
CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('Present', 'Absent') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_student_date (student_id, date),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- 6. Marks Table
-- =============================================
CREATE TABLE IF NOT EXISTS marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject VARCHAR(100) NOT NULL,
    marks INT NOT NULL CHECK (marks BETWEEN 0 AND 100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_student_marks (student_id),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- SEED DATA
-- =============================================

-- Default Admin User (password: admin123)
INSERT INTO users (username, password, role) VALUES
('admin', '$2a$10$sc7di//A8SzSauS7.w/Ccu36RYiaOB9tazsW2orikqkIeLJb5YhEm', 'admin'),
('staff1', '$2a$10$sc7di//A8SzSauS7.w/Ccu36RYiaOB9tazsW2orikqkIeLJb5YhEm', 'staff');

-- Sample Students
INSERT INTO students (name, date_of_birth, gender, contact, address, department, semester, admission_number, admission_date) VALUES
('Aarav Sharma', '2003-05-15', 'Male', '9876543210', '123 MG Road, Delhi', 'Computer Science', 4, 'CS2024001', '2024-08-01'),
('Priya Patel', '2004-02-20', 'Female', '9876543211', '456 Park Street, Mumbai', 'Computer Science', 2, 'CS2024002', '2024-08-01'),
('Rahul Verma', '2003-11-08', 'Male', '9876543212', '789 Lake View, Bangalore', 'Electronics', 4, 'EC2024001', '2024-08-01'),
('Ananya Singh', '2004-07-12', 'Female', '9876543213', '321 River Road, Chennai', 'Mechanical', 2, 'ME2024001', '2024-08-01'),
('Vikram Kumar', '2003-09-25', 'Male', '9876543214', '654 Hill Top, Pune', 'Electronics', 6, 'EC2023001', '2023-08-01'),
('Sneha Reddy', '2004-01-30', 'Female', '9876543215', '987 Valley View, Hyderabad', 'Computer Science', 2, 'CS2024003', '2024-08-01'),
('Arjun Nair', '2003-03-18', 'Male', '9876543216', '147 Beach Road, Kochi', 'Civil', 4, 'CE2024001', '2024-08-01'),
('Kavya Menon', '2004-06-22', 'Female', '9876543217', '258 Garden Lane, Jaipur', 'Mechanical', 2, 'ME2024002', '2024-08-01');

-- Sample Courses
INSERT INTO courses (course_name) VALUES
('Data Structures & Algorithms'),
('Database Management Systems'),
('Operating Systems'),
('Digital Electronics'),
('Thermodynamics'),
('Structural Analysis'),
('Machine Learning'),
('Computer Networks');

-- Sample Enrollments
INSERT INTO student_courses (student_id, course_id) VALUES
(1, 1), (1, 2), (1, 7),
(2, 1), (2, 2),
(3, 4), (3, 8),
(4, 5),
(5, 4), (5, 8),
(6, 1), (6, 2), (6, 7),
(7, 6),
(8, 5);

-- Sample Attendance
INSERT INTO attendance (student_id, date, status) VALUES
(1, '2025-04-28', 'Present'), (1, '2025-04-29', 'Present'), (1, '2025-04-30', 'Absent'),
(1, '2025-05-01', 'Present'), (1, '2025-05-02', 'Present'),
(2, '2025-04-28', 'Present'), (2, '2025-04-29', 'Absent'), (2, '2025-04-30', 'Present'),
(2, '2025-05-01', 'Absent'), (2, '2025-05-02', 'Present'),
(3, '2025-04-28', 'Present'), (3, '2025-04-29', 'Present'), (3, '2025-04-30', 'Present'),
(3, '2025-05-01', 'Present'), (3, '2025-05-02', 'Absent'),
(4, '2025-04-28', 'Absent'), (4, '2025-04-29', 'Present'), (4, '2025-04-30', 'Present'),
(5, '2025-04-28', 'Present'), (5, '2025-04-29', 'Present'), (5, '2025-04-30', 'Present'),
(6, '2025-04-28', 'Present'), (6, '2025-04-29', 'Absent'), (6, '2025-04-30', 'Present'),
(7, '2025-04-28', 'Present'), (7, '2025-04-29', 'Present'),
(8, '2025-04-28', 'Absent'), (8, '2025-04-29', 'Present');

-- Sample Marks
INSERT INTO marks (student_id, subject, marks) VALUES
(1, 'Data Structures & Algorithms', 85),
(1, 'Database Management Systems', 92),
(1, 'Machine Learning', 78),
(2, 'Data Structures & Algorithms', 76),
(2, 'Database Management Systems', 88),
(3, 'Digital Electronics', 91),
(3, 'Computer Networks', 84),
(4, 'Thermodynamics', 72),
(5, 'Digital Electronics', 95),
(5, 'Computer Networks', 89),
(6, 'Data Structures & Algorithms', 82),
(6, 'Database Management Systems', 79),
(6, 'Machine Learning', 90),
(7, 'Structural Analysis', 86),
(8, 'Thermodynamics', 74);
