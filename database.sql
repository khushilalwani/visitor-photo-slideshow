CREATE DATABASE IF NOT EXISTS visitor_slideshow
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE visitor_slideshow;

CREATE TABLE IF NOT EXISTS visitors (
    visitor_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_visit TIMESTAMP NULL DEFAULT NULL,
    UNIQUE KEY uq_visitors_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
    admin_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_admins_username (username),
    UNIQUE KEY uq_admins_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS photos (
    photo_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    visitor_id INT UNSIGNED NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_type VARCHAR(100) NOT NULL,
    file_size BIGINT UNSIGNED NOT NULL,
    uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    approval_status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    display_status TINYINT(1) NOT NULL DEFAULT 1,
    reviewed_by INT UNSIGNED NULL,
    reviewed_at TIMESTAMP NULL DEFAULT NULL,
    KEY idx_photos_visitor (visitor_id),
    KEY idx_photos_slideshow (approval_status, display_status, uploaded_at),
    CONSTRAINT fk_photos_visitor FOREIGN KEY (visitor_id) REFERENCES visitors(visitor_id)
      ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_photos_reviewer FOREIGN KEY (reviewed_by) REFERENCES admins(admin_id)
      ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS consent_records (
    consent_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    visitor_id INT UNSIGNED NOT NULL,
    photo_id INT UNSIGNED NULL,
    consent_given TINYINT(1) NOT NULL,
    consent_text_version VARCHAR(50) NOT NULL DEFAULT 'v1',
    consent_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    withdrawn_at TIMESTAMP NULL DEFAULT NULL,
    KEY idx_consent_visitor (visitor_id),
    KEY idx_consent_photo (photo_id),
    KEY idx_consent_active (visitor_id, photo_id, consent_given, withdrawn_at),
    CONSTRAINT fk_consent_visitor FOREIGN KEY (visitor_id) REFERENCES visitors(visitor_id)
      ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_consent_photo FOREIGN KEY (photo_id) REFERENCES photos(photo_id)
      ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;
