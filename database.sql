CREATE DATABASE IF NOT EXISTS timetable_management
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE timetable_management;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role ENUM('admin','staff','student') NOT NULL,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(150) NOT NULL,
  email VARCHAR(190) NULL,
  phone VARCHAR(30) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS classes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  department VARCHAR(100) NOT NULL,
  semester TINYINT UNSIGNED NOT NULL,
  section VARCHAR(20) NOT NULL,
  UNIQUE KEY uq_class (department, semester, section)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS subjects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  subject_code VARCHAR(40) NOT NULL UNIQUE,
  subject_name VARCHAR(180) NOT NULL,
  semester TINYINT UNSIGNED NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS classrooms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  room_name VARCHAR(80) NOT NULL,
  building VARCHAR(100) NOT NULL,
  room_type ENUM('Classroom','Laboratory','Seminar Hall') NOT NULL,
  capacity INT UNSIGNED NOT NULL DEFAULT 1,
  UNIQUE KEY uq_room (room_name, building)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS teachers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL UNIQUE,
  teacher_code VARCHAR(40) NOT NULL UNIQUE,
  department VARCHAR(100) NOT NULL,
  CONSTRAINT fk_teacher_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL UNIQUE,
  roll_no VARCHAR(60) NOT NULL UNIQUE,
  batch VARCHAR(40) NOT NULL,
  class_id INT NULL,
  CONSTRAINT fk_student_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE SET NULL,
  CONSTRAINT fk_student_class FOREIGN KEY (class_id) REFERENCES classes(id)
    ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS timetable (
  id INT AUTO_INCREMENT PRIMARY KEY,
  day ENUM('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday') NOT NULL,
  subject_id INT NOT NULL,
  teacher_id INT NOT NULL,
  class_id INT NOT NULL,
  classroom_id INT NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_tt_subject FOREIGN KEY (subject_id) REFERENCES subjects(id),
  CONSTRAINT fk_tt_teacher FOREIGN KEY (teacher_id) REFERENCES teachers(id),
  CONSTRAINT fk_tt_class FOREIGN KEY (class_id) REFERENCES classes(id),
  CONSTRAINT fk_tt_room FOREIGN KEY (classroom_id) REFERENCES classrooms(id),
  INDEX idx_tt_day_time (day, start_time, end_time),
  CHECK (end_time > start_time)
) ENGINE=InnoDB;

CREATE OR REPLACE VIEW timetable_details AS
SELECT t.id, t.day, t.start_time, t.end_time,
       s.subject_code, s.subject_name,
       u.full_name AS teacher_name, tr.teacher_code,
       c.department, c.semester, c.section,
       CONCAT(c.department, ' Semester ', c.semester, ' - ', c.section) AS class_name,
       r.room_name, r.building, r.room_type,
       CONCAT(r.room_name, ' (', r.building, ')') AS classroom
FROM timetable t
JOIN subjects s ON s.id=t.subject_id
JOIN teachers tr ON tr.id=t.teacher_id
JOIN users u ON u.id=tr.user_id
JOIN classes c ON c.id=t.class_id
JOIN classrooms r ON r.id=t.classroom_id;
