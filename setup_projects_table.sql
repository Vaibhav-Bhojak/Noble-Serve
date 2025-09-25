-- SQL script to create the projects table for NobleServe
-- Run this script in your MySQL database if the table doesn't exist

-- First, ensure organizations table exists (should already exist from registration)
CREATE TABLE IF NOT EXISTS organizations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    org_name VARCHAR(255) NOT NULL,
    org_type VARCHAR(255) NOT NULL,
    tax_id VARCHAR(255) NOT NULL,
    founding_date DATE NOT NULL,
    mission TEXT NOT NULL,
    contact_name VARCHAR(255) NOT NULL,
    contact_role VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(255) NOT NULL,
    country VARCHAR(255) NOT NULL,
    zip VARCHAR(255) NOT NULL,
    website VARCHAR(255),
    social TEXT,
    terms_accepted BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create projects table with organization relationship
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    org_id INT NOT NULL,
    org_name VARCHAR(255) NOT NULL,
    contact_person VARCHAR(255) NOT NULL,
    event_name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    location VARCHAR(255) NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    volunteers_needed INT NOT NULL,
    skills_required TEXT,
    status ENUM('active', 'completed', 'cancelled') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (org_id) REFERENCES organizations(id) ON DELETE CASCADE
);

-- Add some sample organizations for testing
INSERT IGNORE INTO organizations (org_name, org_type, tax_id, founding_date, mission, contact_name, contact_role, email, phone, address, city, country, zip, terms_accepted) VALUES
('Akshaya Patra Foundation', 'Non-Profit', 'TAX123456', '2020-01-01', 'Providing nutritious meals to children', 'Priya Sharma', 'Project Manager', 'priya@akshayapatra.org', '9876543210', '123 Main St', 'Bengaluru', 'India', '560001', TRUE),
('Swasthya Seva Foundation', 'Healthcare NGO', 'TAX789012', '2018-06-15', 'Healthcare access for rural communities', 'Dr. Rajesh Kumar', 'Medical Director', 'rajesh@swasthya.org', '9876543211', '456 Health St', 'Delhi', 'India', '110001', TRUE);

-- Add some sample projects for testing (only if organizations exist)
INSERT IGNORE INTO projects (org_id, org_name, contact_person, event_name, description, location, event_date, event_time, volunteers_needed, skills_required) 
SELECT 1, 'Akshaya Patra Foundation', 'Priya Sharma', 'Mid-Day Meal Program', 'Providing nutritious meals to school children in underserved communities. Volunteers needed for meal preparation and distribution.', 'Bengaluru', '2023-11-15', '09:00:00', 12, 'cooking,driving'
WHERE EXISTS (SELECT 1 FROM organizations WHERE id = 1);

INSERT IGNORE INTO projects (org_id, org_name, contact_person, event_name, description, location, event_date, event_time, volunteers_needed, skills_required) 
SELECT 2, 'Swasthya Seva Foundation', 'Dr. Rajesh Kumar', 'Rural Health Camp', 'Free medical checkup camp in rural villages. Doctors, nurses and volunteers needed for registration and support.', 'Uttar Pradesh', '2023-11-20', '08:00:00', 8, 'medical,translation'
WHERE EXISTS (SELECT 1 FROM organizations WHERE id = 2);
