-- schema.sql


USE anime_quiz_mini;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    age INT,
    birthdate DATE
);

-- Quizzes table
CREATE TABLE quizzes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    options JSON NOT NULL,
    answer VARCHAR(100) NOT NULL
);

-- Scores table
CREATE TABLE scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    quiz_id INT,
    points INT,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id)
);

-- Multiplayer Rooms table
CREATE TABLE rooms (
    room_id INT AUTO_INCREMENT PRIMARY KEY,
    room_name VARCHAR(50),
    status ENUM('waiting','active','finished') DEFAULT 'waiting'
);

-- Disable foreign key checks temporarily
SET FOREIGN_KEY_CHECKS = 0;

-- Clear existing data
TRUNCATE TABLE scores;
TRUNCATE TABLE users;
TRUNCATE TABLE quizzes;

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- Insert sample users
INSERT INTO users (id, first_name, last_name, email, password)
VALUES
(1, 'Naruto', 'Uzumaki', 'naruto@example.com', 'hashedpassword1'),
(2, 'Sasuke', 'Uchiha', 'sasuke@example.com', 'hashedpassword2');

-- Insert sample quizzes
INSERT INTO quizzes (id, question, options, answer)
VALUES
(1, 'Who is Naruto''s father?', '["Minato","Jiraiya","Kakashi"]', 'Minato'),
(2, 'What is Sasuke''s clan?', '["Uchiha","Hyuga","Senju"]', 'Uchiha'),
(3, 'Which village is Naruto from?', '["Leaf","Sand","Mist"]', 'Leaf');
