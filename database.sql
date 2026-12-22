

CREATE DATABASE RateMyTeacher;
USE RateMyTeacher;

CREATE TABLE `students` (
  `s_id` int NOT NULL AUTO_INCREMENT,
  `s_course` varchar(50) NOT NULL,
  `enrollment_year` year NOT NULL,
  `s_email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  PRIMARY KEY (`s_id`),
  UNIQUE KEY `s_email` (`s_email`)
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `teachers` (
  `t_id` int NOT NULL AUTO_INCREMENT,
  `t_name` varchar(100) NOT NULL,
  PRIMARY KEY (`t_id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `subjects` (
  `subject_id` int NOT NULL AUTO_INCREMENT,
  `subject_name` varchar(100) NOT NULL,
  `course` varchar(50) NOT NULL,
  `semester` varchar(20) NOT NULL,
  PRIMARY KEY (`subject_id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `admin` (
  `admin_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `teacher_subjects` (
  `t_id` int NOT NULL,
  `subject_id` int NOT NULL,
  PRIMARY KEY (`t_id`,`subject_id`),
  KEY `subject_id` (`subject_id`),
  CONSTRAINT `teacher_subjects_ibfk_1` FOREIGN KEY (`t_id`) REFERENCES `teachers` (`t_id`),
  CONSTRAINT `teacher_subjects_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `ratings` (
  `r_id` int NOT NULL AUTO_INCREMENT,
  `quality_rating` int NOT NULL,
  `difficulty_rating` int NOT NULL,
  `take_again` varchar(10) NOT NULL,
  `review` text,
  `review_date` date NOT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `semester` varchar(20) NOT NULL,
  `s_id` int NOT NULL,
  `t_id` int NOT NULL,
  `subject_id` int NOT NULL,
  `admin_id` int DEFAULT NULL,
  PRIMARY KEY (`r_id`),
  KEY `s_id` (`s_id`),
  KEY `t_id` (`t_id`),
  KEY `subject_id` (`subject_id`),
  KEY `admin_id` (`admin_id`),
  CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`s_id`) REFERENCES `students` (`s_id`),
  CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`t_id`) REFERENCES `teachers` (`t_id`),
  CONSTRAINT `ratings_ibfk_3` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`),
  CONSTRAINT `ratings_ibfk_4` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=357 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `rating_helpful_votes` (
  `r_id` int NOT NULL,
  `s_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`r_id`,`s_id`),
  KEY `s_id` (`s_id`),
  CONSTRAINT `rating_helpful_votes_ibfk_1` FOREIGN KEY (`r_id`) REFERENCES `ratings` (`r_id`) ON DELETE CASCADE,
  CONSTRAINT `rating_helpful_votes_ibfk_2` FOREIGN KEY (`s_id`) REFERENCES `students` (`s_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `rating_reports` (
  `report_id` int NOT NULL AUTO_INCREMENT,
  `r_id` int NOT NULL,
  `s_id` int NOT NULL,
  `reason` varchar(255) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Open',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`report_id`),
  UNIQUE KEY `unique_rating_reporter` (`r_id`,`s_id`),
  KEY `s_id` (`s_id`),
  CONSTRAINT `rating_reports_ibfk_1` FOREIGN KEY (`r_id`) REFERENCES `ratings` (`r_id`) ON DELETE CASCADE,
  CONSTRAINT `rating_reports_ibfk_2` FOREIGN KEY (`s_id`) REFERENCES `students` (`s_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Sample admin
INSERT INTO admin (admin_id, username, password)
VALUES (1, 'admin', '$2y$10$Ca08QsncrUb76pdaQUzsTeerJNs38mlQxbHiTLGFJvPxtdANH6Jpe');

-- Demo data for local development and testing.
INSERT INTO teachers (t_id, t_name) VALUES
    (1, 'Sushil Ghimire'),
    (2, 'Rajit Bhusal'),
    (3, 'Sushil Khadka'),
    (4, 'Bishal Lama'),
    (5, 'Anita Shrestha'),
    (6, 'Prakash Adhikari'),
    (7, 'Nisha Karki'),
    (8, 'Ramesh Thapa'),
    (9, 'Mina Gurung'),
    (10, 'Dipak Poudel'),
    (11, 'Sarita Rai'),
    (12, 'Kiran Maharjan');

INSERT INTO subjects (subject_id, subject_name, course, semester) VALUES
    (1, 'Object-Oriented Programming', 'BCA', '1'),
    (2, 'Web Technology', 'BCA', '2'),
    (3, 'Data Structures and Algorithms', 'BCA', '3'),
    (4, 'Introduction to Artificial Intelligence', 'BCA', '4'),
    (5, 'Business Communication', 'BBA', '1'),
    (6, 'Database Systems', 'BCA', '2');

INSERT INTO teacher_subjects (t_id, subject_id) VALUES
    (1, 1), (1, 2), (1, 5),
    (2, 3), (2, 4),
    (3, 6),
    (4, 5);

INSERT INTO students (s_id, s_course, enrollment_year, s_email, password_hash) VALUES
    (1, 'BCA', YEAR(CURDATE()) - 1, 'demo.student@kmcen.edu.np', '$2y$10$ivjalL5F9ZSHEDyAlhhdouD/1r2JBW1tbSbExJ8wL.WJMIGfNI/Ka');

INSERT INTO ratings
    (r_id, quality_rating, difficulty_rating, take_again, review, review_date, status, semester, s_id, t_id, subject_id)
VALUES
    (1, 5, 3, 'yes', 'Clear explanations and helpful examples throughout the course.', '2026-01-12', 'Approved', '1', 1, 1, 1),
    (2, 4, 4, 'yes', 'Well-organized classes with challenging but fair assignments.', '2026-02-18', 'Approved', '2', 1, 1, 2),
    (3, 4, 3, 'yes', 'Good lectures and practical exercises.', '2026-03-04', 'Approved', '3', 1, 2, 3),
    (4, 3, 5, 'no', 'The workload is heavy, so plan time for every assignment.', '2026-03-22', 'Approved', '4', 1, 2, 4),
    (5, 5, 2, 'yes', 'The pending review should not appear on the public profile yet.', '2026-04-01', 'Pending', '2', 1, 3, 6),
    (6, 5, 2, 'yes', 'Very approachable and excellent at breaking down difficult topics.', '2026-04-12', 'Approved', '2', 1, 3, 6),
    (7, 4, 4, 'yes', 'Useful examples and a practical approach to algorithms.', '2026-04-20', 'Approved', '1', 1, 4, 5);
