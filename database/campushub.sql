-- CampusHub Pro database
-- import this in phpMyAdmin, or run:
--   mysql -u root -p < database/campushub.sql

CREATE DATABASE IF NOT EXISTS campushub
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE campushub;


-- 1. Users
CREATE TABLE IF NOT EXISTS users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100) NOT NULL,
    student_id    VARCHAR(30)  NOT NULL UNIQUE,
    department    VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    phone         VARCHAR(20),
    password      VARCHAR(255) NOT NULL,
    role          ENUM('student','club_leader','admin') DEFAULT 'student',
    profile_image VARCHAR(255) DEFAULT NULL,
    otp           VARCHAR(6)   DEFAULT NULL,
    otp_expire    DATETIME     DEFAULT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- 2. Bus Routes
CREATE TABLE IF NOT EXISTS bus_routes (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    route_name     VARCHAR(255) NOT NULL,
    arrival_time   TIME DEFAULT NULL,
    departure_time TIME DEFAULT NULL,
    bus_number     VARCHAR(50),
    driver_name    VARCHAR(100) DEFAULT NULL,
    bus_for        ENUM('student','teacher','staff') DEFAULT 'student',
    is_temporary   TINYINT(1) DEFAULT 0,
    remarks        VARCHAR(255) DEFAULT NULL,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- 3. Clubs
CREATE TABLE IF NOT EXISTS clubs (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    description TEXT,
    club_type   VARCHAR(50),
    logo        VARCHAR(255) DEFAULT NULL,
    leader_id   INT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (leader_id) REFERENCES users(id)
);


-- 4. Club Members
CREATE TABLE IF NOT EXISTS club_members (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    club_id   INT,
    user_id   INT,
    status    ENUM('pending','approved') DEFAULT 'pending',
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY one_join_per_user (club_id, user_id),
    FOREIGN KEY (club_id) REFERENCES clubs(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id)
);


-- 5. Club Announcements
CREATE TABLE IF NOT EXISTS club_announcements (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    club_id    INT,
    title      VARCHAR(150),
    message    TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (club_id) REFERENCES clubs(id) ON DELETE CASCADE
);


-- 6. Complaints
CREATE TABLE IF NOT EXISTS complaints (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT,
    title          VARCHAR(150),
    category       VARCHAR(50),
    description    TEXT,
    status         ENUM('pending','in_progress','resolved') DEFAULT 'pending',
    admin_response TEXT DEFAULT NULL,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);


-- 7. Lost & Found
CREATE TABLE IF NOT EXISTS lost_found (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT,
    item_name   VARCHAR(150),
    description TEXT,
    type        ENUM('lost','found') NOT NULL,
    location    VARCHAR(150),
    item_date   DATE,
    image       VARCHAR(255) DEFAULT NULL,
    status      ENUM('open','claimed') DEFAULT 'open',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);


-- 8. Notices
CREATE TABLE IF NOT EXISTS notices (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(150),
    description TEXT,
    department  VARCHAR(100),
    file        VARCHAR(255) DEFAULT NULL,
    posted_by   INT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (posted_by) REFERENCES users(id)
);


-- 9. Study Materials
CREATE TABLE IF NOT EXISTS materials (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    title          VARCHAR(150),
    subject        VARCHAR(100),
    department     VARCHAR(100),
    semester       VARCHAR(20),
    file_path      VARCHAR(255),
    uploaded_by    INT,
    download_count INT DEFAULT 0,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (uploaded_by) REFERENCES users(id)
);


-- if the users table already exists with data, use this instead:
-- ALTER TABLE users
--     ADD COLUMN role ENUM('student','club_leader','admin') DEFAULT 'student',
--     ADD COLUMN profile_image VARCHAR(255) DEFAULT NULL,
--     ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;


-- make yourself admin (change the email first)
-- UPDATE users SET role = 'admin' WHERE email = 'your@email.com';
