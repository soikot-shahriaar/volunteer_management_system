-- Volunteer Management System Database Setup
-- Run this script to create the database and tables

CREATE DATABASE IF NOT EXISTS volunteer_management;
USE volunteer_management;

-- Users table for both volunteers and admins
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    phone VARCHAR(20),
    user_type ENUM('volunteer', 'admin') DEFAULT 'volunteer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Volunteer opportunities table
CREATE TABLE opportunities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    location VARCHAR(200) NOT NULL,
    event_date DATE NOT NULL,
    start_time TIME,
    end_time TIME,
    required_skills TEXT,
    max_volunteers INT DEFAULT NULL,
    status ENUM('active', 'inactive', 'completed') DEFAULT 'active',
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Applications table for volunteer signups
CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    opportunity_id INT NOT NULL,
    volunteer_id INT NOT NULL,
    application_message TEXT,
    status ENUM('pending', 'approved', 'rejected', 'withdrawn') DEFAULT 'pending',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (opportunity_id) REFERENCES opportunities(id) ON DELETE CASCADE,
    FOREIGN KEY (volunteer_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_application (opportunity_id, volunteer_id)
);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password_hash, first_name, last_name, user_type) 
VALUES ('admin', 'admin@example.com', '$2y$10$oW2p1F7xA6j2ydW8uwbP7Ouxr6vgo26aLBAbDWP7BDIV7wOoNygD2', 'System', 'Administrator', 'admin');

-- Create indexes for better performance
CREATE INDEX idx_opportunities_date ON opportunities(event_date);
CREATE INDEX idx_opportunities_status ON opportunities(status);
CREATE INDEX idx_applications_status ON applications(status);
CREATE INDEX idx_users_type ON users(user_type);

-- Sample volunteer opportunities for testing
INSERT INTO opportunities (title, description, location, event_date, start_time, end_time, required_skills, max_volunteers, created_by) VALUES
('Community Garden Cleanup', 'Help clean and maintain our community garden. Tasks include weeding, planting, and general maintenance.', 'Central Community Garden, 123 Main St', '2025-02-15', '09:00:00', '13:00:00', 'Physical fitness, gardening experience preferred', 10, 1),
('Food Bank Sorting', 'Assist with sorting and organizing food donations at the local food bank.', 'City Food Bank, 456 Oak Ave', '2025-02-20', '10:00:00', '14:00:00', 'Attention to detail, ability to lift 25lbs', 15, 1),
('Senior Center Tech Help', 'Provide technology assistance to seniors, including basic computer and smartphone help.', 'Sunset Senior Center, 789 Pine Rd', '2025-02-25', '14:00:00', '17:00:00', 'Computer skills, patience, communication skills', 5, 1);

