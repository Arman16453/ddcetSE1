-- Create the database
CREATE DATABASE IF NOT EXISTS ddcet_portal;
USE ddcet_portal;

-- Users table for authentication and role management
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'expert') NOT NULL
);

-- Questions table for MCQ test questions
CREATE TABLE IF NOT EXISTS questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    option1 VARCHAR(255) NOT NULL,
    option2 VARCHAR(255) NOT NULL,
    option3 VARCHAR(255) NOT NULL,
    option4 VARCHAR(255) NOT NULL,
    correct_option INT NOT NULL,
    subject VARCHAR(100) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Submissions table for test results
CREATE TABLE IF NOT EXISTS submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    score INT NOT NULL,
    submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Previous papers table for storing paper PDFs
CREATE TABLE IF NOT EXISTS previous_papers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    year INT NOT NULL,
    subject VARCHAR(100) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    uploaded_by INT NOT NULL,
    uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Syllabus table for storing course syllabus
CREATE TABLE IF NOT EXISTS syllabus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    subject VARCHAR(100) NOT NULL,
    description TEXT,
    file_path VARCHAR(255) NOT NULL,
    uploaded_by INT NOT NULL,
    uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert sample expert user (password: admin123)
INSERT INTO users (name, email, password, role) VALUES 
('Admin Expert', 'admin@ddcet.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'expert');

-- Insert sample student user (password: student123)
INSERT INTO users (name, email, password, role) VALUES 
('Test Student', 'student@ddcet.com', '$2y$10$zUv32ZaLJdRhOIMJ9VqC6.CH2FPz9kQTU1ycA08Lm1O.3Y5uWg7Vu', 'student');

-- Insert sample questions
INSERT INTO questions (question, option1, option2, option3, option4, correct_option, subject) VALUES
('What is the capital of India?', 'Mumbai', 'New Delhi', 'Kolkata', 'Chennai', 2, 'General Knowledge'),
('What is the chemical symbol for Gold?', 'Au', 'Ag', 'Fe', 'Cu', 1, 'Chemistry'),
('Which planet is known as the Red Planet?', 'Venus', 'Jupiter', 'Mars', 'Saturn', 3, 'Science'),
('What is the largest organ in the human body?', 'Heart', 'Brain', 'Liver', 'Skin', 4, 'Biology'),
('Which programming language is known as the "mother of all languages"?', 'Java', 'C', 'Assembly', 'FORTRAN', 2, 'Computer Science');

-- Create directory for uploads if it doesn't exist
-- Note: This needs to be done manually in the filesystem, SQL can't create directories
