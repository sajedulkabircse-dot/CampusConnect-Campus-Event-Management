CREATE DATABASE IF NOT EXISTS campus_events CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campus_events;

CREATE TABLE admins (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE events (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(150) NOT NULL,
 description TEXT NOT NULL,
 category VARCHAR(40) NOT NULL DEFAULT 'Other',
 event_date DATE NOT NULL,
 event_time TIME NOT NULL,
 venue VARCHAR(150) NOT NULL,
 capacity INT UNSIGNED NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_event_date(event_date)
) ENGINE=InnoDB;

CREATE TABLE registrations (
 id INT AUTO_INCREMENT PRIMARY KEY,
 event_id INT NOT NULL,
 student_name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL,
 student_id VARCHAR(40) NOT NULL,
 registration_code CHAR(8) NOT NULL UNIQUE,
 status ENUM('active','cancelled') NOT NULL DEFAULT 'active',
 registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_registration_event FOREIGN KEY(event_id) REFERENCES events(id) ON DELETE CASCADE,
 INDEX idx_event_status(event_id,status),
 INDEX idx_email_code(email,registration_code)
) ENGINE=InnoDB;

-- Demo admin: username admin, password Admin@123
INSERT INTO admins(username,password_hash) VALUES
('admin','$2y$12$1QgewBuAIXXV9a7LlItgE.Tw56A4d8xTSQpRdjliajE4qdIXaz2vm');

INSERT INTO events(title,description,category,event_date,event_time,venue,capacity) VALUES
('Web Development Bootcamp','A practical introduction to building modern websites with HTML, CSS and JavaScript.','Workshop',DATE_ADD(CURDATE(),INTERVAL 7 DAY),'10:00:00','Computer Lab 2',40),
('Career Readiness Seminar','Learn how to prepare a CV, build a portfolio and approach internship opportunities.','Seminar',DATE_ADD(CURDATE(),INTERVAL 14 DAY),'14:00:00','Auditorium',120),
('Inter-University Programming Contest','Form a team and solve programming challenges in a friendly competition.','Competition',DATE_ADD(CURDATE(),INTERVAL 21 DAY),'09:30:00','Main Campus Hall',60);
