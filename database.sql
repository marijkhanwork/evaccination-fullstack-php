-- Create Database
CREATE DATABASE IF NOT EXISTS evaccination_system;
USE evaccination_system;

-- ============================================
-- 1. USERS TABLE (All users: Admin, Parents, Hospital)
-- ============================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role ENUM('admin', 'parent', 'hospital') NOT NULL DEFAULT 'parent',
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    contact VARCHAR(50),
    address TEXT,
    location VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================
-- 2. PARENTS TABLE (Extended parent details)
-- ============================================
CREATE TABLE parents (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    contact VARCHAR(50),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================
-- 3. HOSPITALS TABLE
-- ============================================
CREATE TABLE hospitals (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    location VARCHAR(100) NOT NULL,
    contact VARCHAR(50) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================
-- 4. CHILDREN TABLE
-- ============================================
CREATE TABLE children (
    id INT PRIMARY KEY AUTO_INCREMENT,
    parent_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    dob DATE NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    blood_group VARCHAR(10) DEFAULT 'Unknown',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES parents(id) ON DELETE CASCADE
);

-- ============================================
-- 5. VACCINES TABLE
-- ============================================
CREATE TABLE vaccines (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    target_age VARCHAR(50) NOT NULL,
    age_months DECIMAL(5,2) NOT NULL COMMENT 'Recommended age in months',
    status ENUM('Available', 'Unavailable') DEFAULT 'Available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================
-- 6. HOSPITAL_VACCINES TABLE (Inventory per hospital)
-- ============================================
CREATE TABLE hospital_vaccines (
    id INT PRIMARY KEY AUTO_INCREMENT,
    hospital_id INT NOT NULL,
    vaccine_id INT NOT NULL,
    status ENUM('Available', 'Unavailable') DEFAULT 'Available',
    stock_quantity INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (hospital_id) REFERENCES hospitals(id) ON DELETE CASCADE,
    FOREIGN KEY (vaccine_id) REFERENCES vaccines(id) ON DELETE CASCADE,
    UNIQUE KEY unique_hospital_vaccine (hospital_id, vaccine_id)
);

-- ============================================
-- 7. BOOKINGS TABLE (Appointments)
-- ============================================
CREATE TABLE bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    child_id INT NOT NULL,
    parent_id INT NOT NULL,
    hospital_id INT NOT NULL,
    vaccine_id INT NOT NULL,
    booking_date DATE NOT NULL,
    time_slot VARCHAR(50) NOT NULL,
    status ENUM('pending', 'approved', 'rejected', 'vaccinated', 'not-vaccinated') DEFAULT 'pending',
    rejection_reason TEXT,
    administered_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (child_id) REFERENCES children(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES parents(id) ON DELETE CASCADE,
    FOREIGN KEY (hospital_id) REFERENCES hospitals(id) ON DELETE CASCADE,
    FOREIGN KEY (vaccine_id) REFERENCES vaccines(id) ON DELETE CASCADE
);

-- ============================================
-- 8. VACCINATION_RECORDS TABLE
-- ============================================
CREATE TABLE vaccination_records (
    id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT NOT NULL,
    child_id INT NOT NULL,
    vaccine_id INT NOT NULL,
    hospital_id INT NOT NULL,
    administered_by INT NOT NULL COMMENT 'Hospital user who administered',
    administered_date DATE NOT NULL,
    dose_number INT DEFAULT 1,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (child_id) REFERENCES children(id) ON DELETE CASCADE,
    FOREIGN KEY (vaccine_id) REFERENCES vaccines(id) ON DELETE CASCADE,
    FOREIGN KEY (hospital_id) REFERENCES hospitals(id) ON DELETE CASCADE,
    FOREIGN KEY (administered_by) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================
-- 9. NOTIFICATIONS TABLE
-- ============================================
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('booking', 'reminder', 'alert', 'info') DEFAULT 'info',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================
-- ============================================
-- INSERT DEFAULT DATA
-- ============================================

-- Insert Admin User (password: admin123 hashed)
INSERT INTO users (role, name, email, password, contact, address) VALUES 
('admin', 'System Administrator', 'admin@evaccine.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1 555-0000', 'Central Admin Office');

-- Insert Default Vaccines
INSERT INTO vaccines (name, description, target_age, age_months, status) VALUES 
('BCG (Tuberculosis)', 'Protects against tuberculosis meningitis and miliary disease.', 'At Birth', 0, 'Available'),
('HepB (Hepatitis B)', 'Prevents viral infection of the liver leading to chronic illness.', 'At Birth', 0, 'Available'),
('OPV (Oral Polio)', 'Provides essential protection against Poliomyelitis virus types.', '6 Weeks', 1.5, 'Available'),
('DTaP (Diphtheria, Tetanus, Pertussis)', 'Triple vaccine protecting children against three severe bacterial infections.', '10 Weeks', 2.3, 'Available'),
('PCV (Pneumococcal Conjugate)', 'Prevents pneumonia, meningitis, and bloodstream infections.', '14 Weeks', 3.2, 'Available'),
('MMR (Measles, Mumps, Rubella)', 'Protects against highly contagious viral infections causing rash and fever.', '9 Months', 9, 'Available');

-- Insert Sample Parent
INSERT INTO users (role, name, email, password, contact, address) VALUES 
('parent', 'Jane Doe', 'parent@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1 555-0303', '123 Elm Street, City Center');

SET @parent_id = LAST_INSERT_ID();
INSERT INTO parents (user_id, contact, address) VALUES (@parent_id, '+1 555-0303', '123 Elm Street, City Center');

-- Insert Sample Hospital
INSERT INTO users (role, name, email, password, contact, address, location) VALUES 
('hospital', 'Aga Khan University Hospital', 'hospital@evaccine.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+92 21-111-911-911', 'National Stadium Road', 'Karachi');

SET @hospital_id = LAST_INSERT_ID();
INSERT INTO hospitals (user_id, name, address, location, contact, email) VALUES 
(@hospital_id, 'Aga Khan University Hospital', 'National Stadium Road', 'Karachi', '+92 21-111-911-911', 'hospital@evaccine.com');

-- Insert Sample Children
INSERT INTO children (parent_id, name, dob, gender, blood_group) VALUES 
((SELECT id FROM parents WHERE user_id = (SELECT id FROM users WHERE email = 'parent@gmail.com')), 'Tommy Doe', '2025-10-15', 'Male', 'O+'),
((SELECT id FROM parents WHERE user_id = (SELECT id FROM users WHERE email = 'parent@gmail.com')), 'Lily Doe', '2026-04-10', 'Female', 'A+');

-- Insert Hospital Vaccine Inventory
INSERT INTO hospital_vaccines (hospital_id, vaccine_id, status, stock_quantity)
SELECT h.id, v.id, 'Available', 10
FROM hospitals h, vaccines v
WHERE h.email = 'hospital@evaccine.com';

-- Sample Bookings
INSERT INTO bookings (child_id, parent_id, hospital_id, vaccine_id, booking_date, time_slot, status) 
SELECT 
    (SELECT id FROM children WHERE name = 'Tommy Doe' LIMIT 1),
    (SELECT id FROM parents WHERE user_id = (SELECT id FROM users WHERE email = 'parent@gmail.com')),
    (SELECT id FROM hospitals WHERE email = 'hospital@evaccine.com'),
    (SELECT id FROM vaccines WHERE name = 'BCG (Tuberculosis)'),
    '2026-01-20',
    '10:00 AM - 11:00 AM',
    'vaccinated'
UNION ALL
SELECT 
    (SELECT id FROM children WHERE name = 'Tommy Doe' LIMIT 1),
    (SELECT id FROM parents WHERE user_id = (SELECT id FROM users WHERE email = 'parent@gmail.com')),
    (SELECT id FROM hospitals WHERE email = 'hospital@evaccine.com'),
    (SELECT id FROM vaccines WHERE name = 'OPV (Oral Polio)'),
    '2026-06-25',
    '02:00 PM - 03:00 PM',
    'vaccinated'
UNION ALL
SELECT 
    (SELECT id FROM children WHERE name = 'Lily Doe' LIMIT 1),
    (SELECT id FROM parents WHERE user_id = (SELECT id FROM users WHERE email = 'parent@gmail.com')),
    (SELECT id FROM hospitals WHERE email = 'hospital@evaccine.com'),
    (SELECT id FROM vaccines WHERE name = 'BCG (Tuberculosis)'),
    '2026-07-02',
    '11:00 AM - 12:00 PM',
    'pending';