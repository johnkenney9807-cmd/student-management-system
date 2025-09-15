-- USERS TABLE
CREATE TABLE IF NOT EXISTS users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100),
  email VARCHAR(100) UNIQUE,
  password VARCHAR(255),
  role ENUM('main_admin', 'sub_admin', 'student'),
  profile_photo VARCHAR(255)
);

INSERT INTO users (name, email, password, role, profile_photo) VALUES
('Alice Admin', 'alice@school.com', 'adminpass', 'main_admin', 'alice.jpg'),
('Bob Sub', 'bob@school.com', 'subpass', 'sub_admin', 'bob.jpg'),
('Charlie Student', 'charlie@student.com', 'studpass', 'student', 'charlie.jpg'),
('Diana Student', 'diana@student.com', 'studpass2', 'student', 'diana.jpg');

-- STUDENTS TABLE
CREATE TABLE IF NOT EXISTS students (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT,
  class VARCHAR(10),
  section VARCHAR(5),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

INSERT INTO students (user_id, class, section) VALUES
(3, '10', 'A'), -- Charlie
(4, '10', 'A'); -- Diana

-- ATTENDANCE TABLE
CREATE TABLE IF NOT EXISTS attendance (
  id INT PRIMARY KEY AUTO_INCREMENT,
  student_id INT,
  date DATE,
  status ENUM('present', 'absent'),
  marked_by INT,
  FOREIGN KEY (student_id) REFERENCES students(id),
  FOREIGN KEY (marked_by) REFERENCES users(id)
);

INSERT INTO attendance (student_id, date, status, marked_by) VALUES
(1, '2025-09-10', 'present', 2),
(1, '2025-09-11', 'absent', 2),
(1, '2025-09-12', 'present', 2),
(2, '2025-09-10', 'present', 2),
(2, '2025-09-11', 'present', 2),
(2, '2025-09-12', 'present', 2);

-- TEST_MARKS TABLE
CREATE TABLE IF NOT EXISTS test_marks (
  id INT PRIMARY KEY AUTO_INCREMENT,
  student_id INT,
  subject VARCHAR(50),
  marks INT,
  photo VARCHAR(255),
  uploaded_by INT,
  test_date DATE,
  FOREIGN KEY (student_id) REFERENCES students(id),
  FOREIGN KEY (uploaded_by) REFERENCES users(id)
);

INSERT INTO test_marks (student_id, subject, marks, photo, uploaded_by, test_date) VALUES
(1, 'Math', 88, 'charlie_math_test.jpg', 2, '2025-09-08'),
(1, 'Science', 92, 'charlie_science_test.jpg', 2, '2025-09-09'),
(2, 'Math', 78, 'diana_math_test.jpg', 2, '2025-09-08'),
(2, 'Science', 85, 'diana_science_test.jpg', 2, '2025-09-09');