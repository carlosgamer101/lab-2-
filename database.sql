-- create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS lab2_dp_basics;

USE lab2_dp_basics;

-- Create the doctors table
CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    reg_no VARCHAR(50) NOT NULL UNIQUE,
    speciality VARCHAR(100),
    status VARCHAR(20) DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert 30 Kenyan sample doctors
INSERT INTO doctors (name, reg_no, speciality, status) VALUES
('Dr. Achieng Otieno', 'CA001', 'Cardiology', 'active'),
('Dr. Wanjiku Njoroge', 'SU002', 'Surgery', 'active'),
('Dr. Mwangi Kamau', 'PE003', 'Pediatrics', 'active'),
('Dr. Fatuma Hassan', 'RA004', 'Radiology', 'inactive'),
('Dr. Kiptoo Cheruiyot', 'OR005', 'Orthopedics', 'active'),
('Dr. Amina Abdallah', 'DE006', 'Dermatology', 'active'),
('Dr. Otieno Ouma', 'GE007', 'General Practice', 'active'),
('Dr. Njoki Muthoni', 'NE008', 'Neurology', 'active'),
('Dr. Onyango Okoth', 'EN009', 'ENT', 'active'),
('Dr. Cherop Koech', 'ON010', 'Oncology', 'active'),
('Dr. Baraka Muli', 'PS011', 'Psychiatry', 'active'),
('Dr. Saitoti Lempurkel', 'UR012', 'Urology', 'active'),
('Dr. Zainab Omar', 'EN013', 'Endocrinology', 'active'),
('Dr. Odhiambo Were', 'GA014', 'Gastroenterology', 'active'),
('Dr. Kendi Kagendo', 'OB015', 'Obstetrics & Gynecology', 'active'),
('Dr. Juma Wekesa', 'AN016', 'Anesthesiology', 'active'),
('Dr. Mutiso Mwasya', 'FA017', 'Family Medicine', 'active'),
('Dr. Naliaka Simiyu', 'HE018', 'Hematology', 'active'),
('Dr. Njoroge Kiarie', 'RH019', 'Rheumatology', 'active'),
('Dr. Halima Yusuf', 'NE020', 'Nephrology', 'inactive'),
('Dr. Muthomi Gikunda', 'PL021', 'Plastic Surgery', 'active'),
('Dr. Kibet Langat', 'PU022', 'Pulmonology', 'active'),
('Dr. Purity Wairimu', 'PA023', 'Pathology', 'active'),
('Dr. Otieno Awino', 'IN024', 'Infectious Disease', 'active'),
('Dr. Nyambura Njeri', 'PE025', 'Pediatrics', 'active'),
('Dr. Abdalla Mohamed', 'SU026', 'General Surgery', 'active'),
('Dr. Lorna Chebet', 'DE027', 'Dermatology', 'active'),
('Dr. Omondi Awuor', 'CA028', 'Cardiology', 'active'),
('Dr. Veronica Atieno', 'OR029', 'Orthopedics', 'active'),
('Dr. Brian Mutua', 'RA030', 'Radiology', 'active');

-- List 5 doctors
SELECT * FROM doctors Limit 5;
