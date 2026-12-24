CREATE DATABASE IF NOT EXISTS campus_flow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campus_flow;
CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(100) NOT NULL,
 email VARCHAR(150) UNIQUE NOT NULL, password VARCHAR(255) NOT NULL,
 role ENUM('admin','maintenance') NOT NULL DEFAULT 'maintenance'
);
CREATE TABLE complaints (
 id INT AUTO_INCREMENT PRIMARY KEY, complaint_code VARCHAR(30) UNIQUE NOT NULL,
 student_name VARCHAR(100) NOT NULL, title VARCHAR(150) NOT NULL,
 description TEXT NOT NULL, location VARCHAR(150) NOT NULL,
 category VARCHAR(60) DEFAULT 'General',
 priority ENUM('Low','Medium','High') DEFAULT 'Medium',
 status ENUM('Pending','In Progress','Resolved') DEFAULT 'Pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE tasks (
 id INT AUTO_INCREMENT PRIMARY KEY, complaint_id INT NOT NULL,
 assigned_to INT NOT NULL, instructions TEXT, due_date DATE,
 status ENUM('Assigned','In Progress','Completed') DEFAULT 'Assigned',
 FOREIGN KEY (complaint_id) REFERENCES complaints(id) ON DELETE CASCADE,
 FOREIGN KEY (assigned_to) REFERENCES users(id)
);
-- Demo password: password
INSERT INTO users(full_name,email,password,role) VALUES
('Maintenance Staff','maintenance@campusflow.test',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llB4p4k8x1b3QqJ5g5G6e','maintenance')
ON DUPLICATE KEY UPDATE email=email;
INSERT INTO complaints(complaint_code,student_name,title,description,location,category,priority,status) VALUES
('CF-1001','Amina Rahman','Water leakage in Room 203','Water is leaking near the window.','Building A, Room 203','Plumbing','High','Pending'),
('CF-1002','Rahim Ahmed','Broken classroom fan','The ceiling fan is not working.','Building B, Room 105','Electrical','Medium','In Progress'),
('CF-1003','Nusrat Jahan','Damaged classroom door','The door handle needs repair.','Building C, Room 301','Carpentry','Low','Resolved')
ON DUPLICATE KEY UPDATE complaint_code=complaint_code;
INSERT INTO tasks(complaint_id,assigned_to,instructions,due_date,status)
SELECT c.id,u.id,'Inspect and report the repair work.',DATE_ADD(CURDATE(),INTERVAL 2 DAY),'Assigned'
FROM complaints c JOIN users u ON u.email='maintenance@campusflow.test'
WHERE c.complaint_code='CF-1001'
AND NOT EXISTS(SELECT 1 FROM tasks t WHERE t.complaint_id=c.id AND t.assigned_to=u.id);
