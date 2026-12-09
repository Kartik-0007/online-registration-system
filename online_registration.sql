CREATE DATABASE IF NOT EXISTS online_registration
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE online_registration;

CREATE TABLE IF NOT EXISTS applications (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  application_id VARCHAR(32) NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  date_of_birth DATE NOT NULL,
  gender VARCHAR(30) NOT NULL,
  father_name VARCHAR(120) NULL,
  mother_name VARCHAR(120) NULL,
  nationality VARCHAR(80) NULL,
  email VARCHAR(190) NOT NULL,
  phone CHAR(10) NOT NULL,
  alternate_phone CHAR(10) NULL,
  address VARCHAR(500) NOT NULL,
  city VARCHAR(100) NOT NULL,
  state VARCHAR(100) NOT NULL,
  pin_code CHAR(6) NOT NULL,
  qualification VARCHAR(80) NOT NULL,
  institution VARCHAR(180) NOT NULL,
  university VARCHAR(180) NULL,
  course VARCHAR(120) NULL,
  passing_year SMALLINT UNSIGNED NULL,
  score DECIMAL(5,2) NULL,
  category VARCHAR(60) NOT NULL,
  purpose VARCHAR(200) NOT NULL,
  skills TEXT NULL,
  comments TEXT NULL,
  photo_path VARCHAR(255) NULL,
  declaration_accepted TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_application_id (application_id),
  KEY idx_email (email),
  KEY idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
