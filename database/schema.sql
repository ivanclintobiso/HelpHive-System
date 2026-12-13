-- =====================================================================
-- HelpHive database schema (consolidated)
-- S3-02: Create MySQL Database and Tables
-- Run in phpMyAdmin > Import (or SQL tab). Safe to re-run: uses IF NOT EXISTS.
-- Requires MySQL 8.0.16+ or MariaDB 10.2+ (Laragon default) for CHECK constraints.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS helphive
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE helphive;

-- ---------------------------------------------------------------------
-- 1. users  (volunteers, organization owners, admins)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    first_name          VARCHAR(100) NOT NULL,
    last_name           VARCHAR(100) NOT NULL,
    email               VARCHAR(150) NOT NULL UNIQUE,
    password            VARCHAR(255) NOT NULL,
    location            VARCHAR(150) NOT NULL DEFAULT '',
    phone               VARCHAR(30)  NOT NULL DEFAULT '',
    about_me            VARCHAR(255) NOT NULL DEFAULT '',
    causes              VARCHAR(255) NOT NULL DEFAULT '',
    skills              VARCHAR(255) NOT NULL DEFAULT '',
    email_notifications TINYINT      NOT NULL DEFAULT 0,
    profile_image       VARCHAR(100) NOT NULL DEFAULT 'profile1-defaultrandomprofile.png',
    role                VARCHAR(20)  NOT NULL DEFAULT 'volunteer',
    status              VARCHAR(20)  NOT NULL DEFAULT 'active',
    ban_reason          VARCHAR(255) NOT NULL DEFAULT '',
    created_at          TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_users_role   CHECK (role   IN ('volunteer', 'organization', 'admin')),
    CONSTRAINT chk_users_status CHECK (status IN ('active', 'suspended', 'banned'))
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 2. organizations  (each belongs to the user who registered it)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS organizations (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    user_id           INT          NOT NULL,
    logo              VARCHAR(255) NOT NULL DEFAULT '',
    organization_name VARCHAR(150) NOT NULL,
    organization_type VARCHAR(100) NOT NULL,
    about             TEXT         NOT NULL,
    cause_areas       VARCHAR(255) NOT NULL,
    city_province     VARCHAR(150) NOT NULL,
    street_address    VARCHAR(255) NOT NULL DEFAULT '',
    email             VARCHAR(150) NOT NULL,
    contact_number    VARCHAR(30)  NOT NULL DEFAULT '',
    website           VARCHAR(255) NOT NULL DEFAULT '',
    contact_name      VARCHAR(150) NOT NULL,
    position_role     VARCHAR(100) NOT NULL,
    status            VARCHAR(20)  NOT NULL DEFAULT 'pending',
    rejection_reason  VARCHAR(255) NOT NULL DEFAULT '',
    created_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_organizations_user (user_id),
    INDEX idx_organizations_status (status),
    CONSTRAINT fk_organizations_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT chk_organizations_status
        CHECK (status IN ('pending', 'approved', 'rejected', 'declined', 'suspended'))
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 3. opportunities  (volunteer activities posted by organizations)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS opportunities (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    organization_id   INT          NOT NULL,
    image             VARCHAR(255) NOT NULL DEFAULT '',
    title             VARCHAR(150) NOT NULL,
    cause             VARCHAR(100) NOT NULL DEFAULT '',
    short_description VARCHAR(255) NOT NULL DEFAULT '',
    about             TEXT         NOT NULL,
    what_youll_do     TEXT         NOT NULL,
    activity_date     DATE         NULL,
    location_type     VARCHAR(20)  NOT NULL DEFAULT '',
    start_time        TIME         NULL,
    end_time          TIME         NULL,
    location          VARCHAR(255) NOT NULL DEFAULT '',
    volunteers_needed INT          NOT NULL DEFAULT 0,
    good_for          VARCHAR(255) NOT NULL DEFAULT '',
    duration          VARCHAR(30)  NOT NULL DEFAULT '',
    skills            VARCHAR(255) NOT NULL DEFAULT '',
    requirements      VARCHAR(255) NOT NULL DEFAULT '',
    instructions      TEXT         NOT NULL,
    status            VARCHAR(20)  NOT NULL DEFAULT 'draft',
    rejection_reason  VARCHAR(255) NOT NULL DEFAULT '',
    is_featured       TINYINT(1)   NOT NULL DEFAULT 0,
    created_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_opportunities_org (organization_id),
    INDEX idx_opportunities_status_date (status, activity_date),
    CONSTRAINT fk_opportunities_organization
        FOREIGN KEY (organization_id) REFERENCES organizations(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT chk_opportunities_volunteers CHECK (volunteers_needed >= 0)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 4. applications  (volunteer registrations for an opportunity)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS applications (
    id                   INT AUTO_INCREMENT PRIMARY KEY,
    user_id              INT           NOT NULL,
    opportunity_id       INT           NOT NULL,
    status               VARCHAR(20)   NOT NULL DEFAULT 'pending',
    attendance           VARCHAR(20)   NOT NULL DEFAULT 'not_recorded',
    volunteer_hours      DECIMAL(4,1)  NOT NULL DEFAULT 0,
    hours_verified       TINYINT       NOT NULL DEFAULT 0,
    correction_requested TINYINT       NOT NULL DEFAULT 0,
    correction_reason    VARCHAR(255)  NOT NULL DEFAULT '',
    organizer_notes      VARCHAR(255)  NOT NULL DEFAULT '',
    contact_number       VARCHAR(30)   NOT NULL DEFAULT '',
    reason               TEXT          NULL,
    notes                TEXT          NULL,
    created_at           TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_applications_user_opportunity (user_id, opportunity_id),
    INDEX idx_applications_opportunity (opportunity_id),
    CONSTRAINT fk_applications_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_applications_opportunity
        FOREIGN KEY (opportunity_id) REFERENCES opportunities(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT chk_applications_status
        CHECK (status IN ('pending', 'approved', 'declined', 'rejected', 'cancelled', 'completed')),
    CONSTRAINT chk_applications_attendance
        CHECK (attendance IN ('not_recorded', 'present', 'absent', 'excused')),
    CONSTRAINT chk_applications_hours CHECK (volunteer_hours >= 0)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 5. saved_opportunities  (bookmarks)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS saved_opportunities (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT       NOT NULL,
    opportunity_id INT       NOT NULL,
    created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_saved (user_id, opportunity_id),
    CONSTRAINT fk_saved_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_saved_opportunity
        FOREIGN KEY (opportunity_id) REFERENCES opportunities(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 6. notifications
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS notifications (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT          NOT NULL,
    type       VARCHAR(40)  NOT NULL,
    title      VARCHAR(150) NOT NULL,
    message    VARCHAR(255) NOT NULL,
    is_read    TINYINT      NOT NULL DEFAULT 0,
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_notifications_user_read (user_id, is_read),
    CONSTRAINT fk_notifications_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 7. contact_messages  (from the public Contact page, so no user FK)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS contact_messages (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(150) NOT NULL,
    email      VARCHAR(150) NOT NULL,
    subject    VARCHAR(200) NOT NULL,
    message    TEXT         NOT NULL,
    is_read    TINYINT      NOT NULL DEFAULT 0,
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 8. password_resets  (6-digit codes for Forgot Password)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS password_resets (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    email      VARCHAR(150) NOT NULL,
    code_hash  VARCHAR(255) NOT NULL,
    attempts   TINYINT      NOT NULL DEFAULT 0,
    expires_at DATETIME     NOT NULL,
    created_at DATETIME     NOT NULL,
    INDEX idx_password_resets_email (email)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 9. login_attempts  (wrong passwords, used to lock too many tries)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS login_attempts (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    email        VARCHAR(150) NOT NULL,
    ip_address   VARCHAR(60)  NOT NULL DEFAULT '',
    attempted_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_login_attempts_email (email, attempted_at)
) ENGINE=InnoDB;
