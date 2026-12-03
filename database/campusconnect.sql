CREATE DATABASE IF NOT EXISTS campusconnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campusconnect;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,email VARCHAR(150) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,role ENUM('student','admin') NOT NULL DEFAULT 'student',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE tickets(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,subject VARCHAR(150) NOT NULL,category VARCHAR(50) NOT NULL,priority ENUM('Low','Medium','High') NOT NULL DEFAULT 'Medium',description TEXT NOT NULL,status ENUM('Pending','In Progress','Resolved') NOT NULL DEFAULT 'Pending',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,INDEX(status));
CREATE TABLE ticket_responses(id INT AUTO_INCREMENT PRIMARY KEY,ticket_id INT NOT NULL,user_id INT NOT NULL,message TEXT NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(ticket_id) REFERENCES tickets(id) ON DELETE CASCADE,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE);
CREATE TABLE faqs(id INT AUTO_INCREMENT PRIMARY KEY,question VARCHAR(255) NOT NULL,answer TEXT NOT NULL,category VARCHAR(50) NOT NULL DEFAULT 'Other');
-- Default admin: admin@campus.local / Admin@12345  (CHANGE THIS after first login)
INSERT INTO users(name,email,password,role) VALUES('Support Admin','admin@campus.local','$2y$10$HfwmpnZCO0ZVPrq8.94e2u7Tcl9b0zILmlap/QEwd6mb0bT6YtuF.','admin');
INSERT INTO faqs(question,answer,category) VALUES
('How can I reset my password?','Open the university login page, choose "Forgot password", and follow the email link. If no email arrives within 10 minutes, submit a Password Reset request.','Password Reset'),
('How do I access the LMS?','Log in with your university email and password. If you see an access error, clear your browser cache, then submit an LMS Access request with a screenshot.','LMS Access'),
('How do I register for courses?','Registration opens through the student portal on the dates announced by the registrar. Contact the registrar if a course shows as full.','Registration'),
('How can I submit a support request?','Create an account, log in, and choose "New request". You can track the status under "My tickets".','Other');
