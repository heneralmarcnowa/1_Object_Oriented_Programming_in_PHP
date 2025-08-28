-- Database Name (attendance_db)
-- Create students table
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    course VARCHAR(100) NOT NULL,
    date_created DATETIME NOT NULL,
    last_updated DATETIME DEFAULT NULL
);

-- Create attendance table
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('Present', 'Absent', 'Late') NOT NULL,
    time_recorded DATETIME NOT NULL,
    last_updated DATETIME DEFAULT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    UNIQUE KEY unique_student_date (student_id, date)
);

-- Insert sample students
INSERT INTO students (name, email, course, date_created) VALUES
('Juan Dela Cruz', 'juan@email.com', 'Computer Science', NOW()),
('Maria Santos', 'maria@email.com', 'Information Technology', NOW()),
('Pedro Garcia', 'pedro@email.com', 'Computer Engineering', NOW()),
('Ana Rodriguez', 'ana@email.com', 'Computer Science', NOW()),
('Marc Olinares', 'marcnuwaaa@email.com', 'Computer Science', NOW());

-- Insert sample attendance records
INSERT INTO attendance (student_id, date, status, time_recorded) VALUES
(1, '2025-01-15', 'Present', NOW()),
(1, '2025-01-16', 'Late', NOW()),
(1, '2025-01-17', 'Present', NOW()),
(2, '2025-01-15', 'Present', NOW()),
(2, '2025-01-16', 'Absent', NOW()),
(2, '2025-01-17', 'Present', NOW()),
(3, '2025-01-15', 'Late', NOW()),
(3, '2025-01-16', 'Present', NOW()),
(3, '2025-01-17', 'Present', NOW()),
(4, '2025-01-15', 'Present', NOW()),
(4, '2025-01-16', 'Present', NOW()),
(4, '2025-01-17', 'Absent', NOW());
