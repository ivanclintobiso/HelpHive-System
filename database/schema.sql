CREATE DATABASE IF NOT EXISTS helphive;

USE helphive;

CREATE TABLE IF NOT EXISTS organizations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    logo VARCHAR(255) NOT NULL DEFAULT '',
    organization_name VARCHAR(150) NOT NULL,
    organization_type VARCHAR(100) NOT NULL,
    about TEXT NOT NULL,
    cause_areas VARCHAR(255) NOT NULL,
    city_province VARCHAR(150) NOT NULL,
    street_address VARCHAR(255) NOT NULL DEFAULT '',
    email VARCHAR(150) NOT NULL,
    contact_number VARCHAR(30) NOT NULL DEFAULT '',
    website VARCHAR(255) NOT NULL DEFAULT '',
    contact_name VARCHAR(150) NOT NULL,
    position_role VARCHAR(100) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    location VARCHAR(150) NOT NULL DEFAULT '',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS saved_opportunities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    opportunity_id INT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_saved (user_id, opportunity_id)
);

CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    opportunity_id INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

USE helphive;

ALTER TABLE organizations ADD COLUMN user_id INT NOT NULL DEFAULT 0 AFTER id;

ALTER TABLE applications ADD COLUMN attendance VARCHAR(20) NOT NULL DEFAULT 'not_recorded';
ALTER TABLE applications ADD COLUMN volunteer_hours DECIMAL(4,1) NOT NULL DEFAULT 0;
ALTER TABLE applications ADD COLUMN hours_verified TINYINT NOT NULL DEFAULT 0;
ALTER TABLE applications ADD COLUMN correction_requested TINYINT NOT NULL DEFAULT 0;

CREATE TABLE IF NOT EXISTS opportunities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    organization_id INT NOT NULL,
    image VARCHAR(255) NOT NULL DEFAULT '',
    title VARCHAR(150) NOT NULL,
    cause VARCHAR(100) NOT NULL DEFAULT '',
    short_description VARCHAR(255) NOT NULL DEFAULT '',
    about TEXT NOT NULL,
    what_youll_do TEXT NOT NULL,
    activity_date DATE NULL,
    location_type VARCHAR(20) NOT NULL DEFAULT '',
    start_time TIME NULL,
    end_time TIME NULL,
    location VARCHAR(255) NOT NULL DEFAULT '',
    volunteers_needed INT NOT NULL DEFAULT 0,
    good_for VARCHAR(255) NOT NULL DEFAULT '',
    duration VARCHAR(30) NOT NULL DEFAULT '',
    skills VARCHAR(255) NOT NULL DEFAULT '',
    instructions TEXT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'draft',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

USE helphive;

ALTER TABLE users ADD COLUMN phone VARCHAR(30) NOT NULL DEFAULT '';
ALTER TABLE users ADD COLUMN about_me VARCHAR(255) NOT NULL DEFAULT '';
ALTER TABLE users ADD COLUMN causes VARCHAR(255) NOT NULL DEFAULT '';
ALTER TABLE users ADD COLUMN skills VARCHAR(255) NOT NULL DEFAULT '';
ALTER TABLE users ADD COLUMN email_notifications TINYINT NOT NULL DEFAULT 0;
ALTER TABLE users ADD COLUMN profile_image VARCHAR(100) NOT NULL DEFAULT 'profile1-defaultrandomprofile.png';

CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type VARCHAR(40) NOT NULL,
    title VARCHAR(150) NOT NULL,
    message VARCHAR(255) NOT NULL,
    is_read TINYINT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

USE helphive;

ALTER TABLE users ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'volunteer';
ALTER TABLE users ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'active';

ALTER TABLE organizations ADD COLUMN rejection_reason VARCHAR(255) NOT NULL DEFAULT '';
ALTER TABLE opportunities ADD COLUMN rejection_reason VARCHAR(255) NOT NULL DEFAULT '';
ALTER TABLE contact_messages ADD COLUMN is_read TINYINT NOT NULL DEFAULT 0;

INSERT INTO users (first_name, last_name, email, password, location, role, status, profile_image)
VALUES ('Hive', 'Keeper', 'hivekeeper.ops@helphive.com', '$2y$10$X4LlFFE9GzvoDGh8xSEhTOsHZet/c0.TBCtxKpfUhtit3/UPx7rf2', '', 'admin', 'active', 'profile1-defaultrandomprofile.png');

ALTER TABLE users ADD COLUMN ban_reason VARCHAR(255) NOT NULL DEFAULT '';

ALTER TABLE applications ADD COLUMN contact_number VARCHAR(30) NOT NULL DEFAULT '';
ALTER TABLE applications ADD COLUMN reason TEXT NULL;
ALTER TABLE applications ADD COLUMN notes TEXT NULL;
