1️⃣ Set Up Your Environment

Install XAMPP

Download and install from: https://www.apachefriends.org/index.html

Make sure Apache and MySQL are running.

Create Project Folder

Go to your XAMPP folder → htdocs

Create a new folder:

htdocs/indian_army_website/


Open Project in VS Code

Open indian_army_website folder in VS Code.

2️⃣ Create Database

Open phpMyAdmin: http://localhost/phpmyadmin

Create a database:

indian_army_db


Create tables:

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15),
    blood_group VARCHAR(5),
    dob DATE,
    gender VARCHAR(10),
    org_relationship VARCHAR(50),
    join_date DATE,
    
);

-- Attendance Table
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    date DATE NOT NULL,
    mark_in TIME,
    mark_out TIME,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Duty Schedule Table
CREATE TABLE duty_schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    duty_date DATE NOT NULL,
    duty_details TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Tickets Table
CREATE TABLE tickets (
    ticket_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subject VARCHAR(255),
    message TEXT,
    status ENUM('Open','Closed') DEFAULT 'Open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Payslips Table
CREATE TABLE payslips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    file_path VARCHAR(255),
    month VARCHAR(20),
    year INT,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Reminders Table
CREATE TABLE reminders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    reminder_text TEXT,
    status ENUM('Pending','Done') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

3️⃣ Project File Structure
indian_army_website/
│
├── index.php          -- Landing / Login page
├── signup.php         -- Signup page
├── dashboard.php      -- Dashboard after login
├── mark_attendance.php-- Mark In/Out logic
├── duty_schedule.php  -- Duty schedule page
├── tickets.php        -- Customer care tickets
├── reminders.php      -- Add/view reminders
├── payslips.php       -- Upload & download payslips
├── profile.php        -- View/Edit user profile
├── logout.php         -- Logout logic
├── ai_ask.php         -- AI Ask page
├── config.php         -- DB connection
├── style.css          -- CSS for UI
└── uploads/           -- Folder to store uploaded payslips