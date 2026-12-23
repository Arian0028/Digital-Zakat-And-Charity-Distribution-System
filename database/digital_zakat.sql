CREATE DATABASE IF NOT EXISTS digital_zakat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE digital_zakat;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  phone VARCHAR(30) DEFAULT NULL,
  address VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE donations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  donor_id INT UNSIGNED NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  category ENUM('Zakat','Sadaqah','Fitrana','General Charity') NOT NULL,
  payment_method ENUM('Cash','Bank Transfer','Mobile Banking','Other') NOT NULL,
  reference VARCHAR(100) DEFAULT NULL,
  anonymous TINYINT(1) NOT NULL DEFAULT 0,
  note VARCHAR(500) DEFAULT NULL,
  status ENUM('Pending','Verified','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_donation_donor FOREIGN KEY (donor_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
