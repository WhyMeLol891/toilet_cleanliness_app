CREATE DATABASE IF NOT EXISTS toilet_monitoring;
USE toilet_monitoring;

-- 1. Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Toilets Table
CREATE TABLE toilets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    location_details VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Many-to-Many Assignment: Users <-> Toilets
CREATE TABLE user_toilets (
    user_id INT NOT NULL,
    toilet_id INT NOT NULL,
    PRIMARY KEY (user_id, toilet_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (toilet_id) REFERENCES toilets(id) ON DELETE CASCADE
);

-- 4. Toilet Visits / Sessions
CREATE TABLE toilet_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    toilet_id INT NOT NULL,
    user_id INT NOT NULL,
    check_in_time DATETIME NOT NULL,
    check_in_comment TEXT,
    check_out_time DATETIME NULL,
    check_out_comment TEXT,
    status ENUM('checked_in', 'completed') DEFAULT 'checked_in',
    FOREIGN KEY (toilet_id) REFERENCES toilets(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 5. Session Photos (One-to-Many with Sessions)
CREATE TABLE session_photos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id INT NOT NULL,
    photo_type ENUM('check_in', 'check_out') NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (session_id) REFERENCES toilet_sessions(id) ON DELETE CASCADE
);