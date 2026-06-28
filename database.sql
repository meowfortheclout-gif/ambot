-- Create Database
CREATE DATABASE IF NOT EXISTS ambot_db;
USE ambot_db;

-- Create Responses Table
CREATE TABLE IF NOT EXISTS responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    response_type VARCHAR(10) NOT NULL,
    date_selected VARCHAR(50),
    time_selected VARCHAR(50),
    location VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample data (optional)
-- INSERT INTO responses (name, response_type, date_selected, time_selected, location) 
-- VALUES ('John', 'tara', '2024-01-15', '8:00 PM - 10:00 PM', 'KOR BAR');
