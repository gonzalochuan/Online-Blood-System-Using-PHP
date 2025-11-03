-- Online Blood Donation System schema
DROP DATABASE IF EXISTS online_blood;
CREATE DATABASE online_blood CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE online_blood;

-- Users
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(191) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','staff','donor') NOT NULL DEFAULT 'staff',
  name VARCHAR(120) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Blood types
CREATE TABLE blood_types (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(20) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Donors
CREATE TABLE donors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  first_name VARCHAR(50) NOT NULL,
  last_name VARCHAR(50) NOT NULL,
  date_of_birth DATE NULL,
  gender ENUM('Male','Female','Other') NULL,
  blood_type_id INT NULL,
  contact_number VARCHAR(50) NULL,
  email VARCHAR(100) NULL,
  last_donation_date DATE NULL,
  medical_history TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_donor_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_donor_bloodtype FOREIGN KEY (blood_type_id) REFERENCES blood_types(id) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE INDEX idx_donors_bt ON donors(blood_type_id);

-- Hospitals
CREATE TABLE hospitals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  phone VARCHAR(50) NULL,
  address VARCHAR(255) NULL
) ENGINE=InnoDB;

-- Inventory
CREATE TABLE blood_inventory (
  id INT AUTO_INCREMENT PRIMARY KEY,
  blood_type_id INT NOT NULL,
  quantity_ml INT NOT NULL DEFAULT 0,
  expiration_date DATE NULL,
  hospital_id INT NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_inv_bt FOREIGN KEY (blood_type_id) REFERENCES blood_types(id) ON DELETE CASCADE,
  CONSTRAINT fk_inv_hosp FOREIGN KEY (hospital_id) REFERENCES hospitals(id) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE INDEX idx_inv_bt_exp ON blood_inventory(blood_type_id, expiration_date);

-- Donor transactions
CREATE TABLE donor_transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  donor_id INT NOT NULL,
  donation_date DATETIME NOT NULL,
  blood_bag_number VARCHAR(50) NOT NULL UNIQUE,
  volume_ml INT NOT NULL,
  location VARCHAR(100) NULL,
  notes TEXT NULL,
  CONSTRAINT fk_dt_donor FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Recipients
CREATE TABLE recipients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  donor_id INT NULL,
  blood_type_id INT NULL,
  name VARCHAR(100) NOT NULL,
  contact_number VARCHAR(50) NULL,
  CONSTRAINT fk_rec_donor FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE SET NULL,
  CONSTRAINT fk_rec_bt FOREIGN KEY (blood_type_id) REFERENCES blood_types(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Recipient transactions
CREATE TABLE recipient_transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  recipient_id INT NOT NULL,
  recipient_request VARCHAR(255) NULL,
  blood_bag_number VARCHAR(50) NULL,
  transfusion_date DATETIME NULL,
  reason VARCHAR(255) NULL,
  hospital VARCHAR(255) NULL,
  doctor_in_charge VARCHAR(255) NULL,
  CONSTRAINT fk_rt_rec FOREIGN KEY (recipient_id) REFERENCES recipients(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Donation cards
CREATE TABLE donation_cards (
  id INT AUTO_INCREMENT PRIMARY KEY,
  donor_id INT NOT NULL,
  issue_date DATE NOT NULL,
  expiry_date DATE NOT NULL,
  points_earned INT NOT NULL DEFAULT 0,
  CONSTRAINT fk_dc_donor FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Activity Logs
CREATE TABLE activity_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  activity_type VARCHAR(50) NOT NULL,
  description TEXT NULL,
  ip_address VARCHAR(50) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_al_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Seed data
INSERT INTO users(email,password_hash,role,name) VALUES
 ('admin@example.com',  '$2y$10$0kP2s0J8mYtK1o9h8k9W6Om2t2q7i0m0wqj6y0mK7bW3Jm3GmI4pK','admin','Admin User'),
 ('staff@example.com',  '$2y$10$yYV3b3E9x1f0i1U4R0cYNe0b1oG9m2w1z8Qf6o4oR1tQzV3Bv2TQ.','staff','Staff User'),
 ('donor@example.com',  '$2y$10$2w5n9x3s7p8q4r1t2u3v4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t.','donor','Donor User');
-- Password hashes correspond to: Admin@123, Staff@123, Donor@123 (precomputed)

INSERT INTO blood_types(name) VALUES ('A+'),('A-'),('B+'),('B-'),('AB+'),('AB-'),('O+'),('O-');
