-- Volunteer Management System Demo Data
-- This file contains sample data for testing and demonstration purposes

USE volunteer_management;

-- Insert demo volunteer users (password: volunteer123 for all)
INSERT INTO users (username, email, password_hash, first_name, last_name, phone, user_type) VALUES
('john_doe', 'john.doe@email.com', '$2y$10$Zlr75nlUdlYelzdZc4WevO6vWoPfm9fNNj8ZX0ejnkBsK2LZ2jB56', 'John', 'Doe', '555-0101', 'volunteer'),
('jane_smith', 'jane.smith@email.com', '$2y$10$Zlr75nlUdlYelzdZc4WevO6vWoPfm9fNNj8ZX0ejnkBsK2LZ2jB56', 'Jane', 'Smith', '555-0102', 'volunteer'),
('mike_johnson', 'mike.johnson@email.com', '$2y$10$Zlr75nlUdlYelzdZc4WevO6vWoPfm9fNNj8ZX0ejnkBsK2LZ2jB56', 'Mike', 'Johnson', '555-0103', 'volunteer'),
('sarah_wilson', 'sarah.wilson@email.com', '$2y$10$Zlr75nlUdlYelzdZc4WevO6vWoPfm9fNNj8ZX0ejnkBsK2LZ2jB56', 'Sarah', 'Wilson', '555-0104', 'volunteer'),
('david_brown', 'david.brown@email.com', '$2y$10$Zlr75nlUdlYelzdZc4WevO6vWoPfm9fNNj8ZX0ejnkBsK2LZ2jB56', 'David', 'Brown', '555-0105', 'volunteer'),
('lisa_davis', 'lisa.davis@email.com', '$2y$10$Zlr75nlUdlYelzdZc4WevO6vWoPfm9fNNj8ZX0ejnkBsK2LZ2jB56', 'Lisa', 'Davis', '555-0106', 'volunteer'),
('robert_miller', 'robert.miller@email.com', '$2y$10$Zlr75nlUdlYelzdZc4WevO6vWoPfm9fNNj8ZX0ejnkBsK2LZ2jB56', 'Robert', 'Miller', '555-0107', 'volunteer'),
('emily_garcia', 'emily.garcia@email.com', '$2y$10$Zlr75nlUdlYelzdZc4WevO6vWoPfm9fNNj8ZX0ejnkBsK2LZ2jB56', 'Emily', 'Garcia', '555-0108', 'volunteer'),
('james_rodriguez', 'james.rodriguez@email.com', '$2y$10$Zlr75nlUdlYelzdZc4WevO6vWoPfm9fNNj8ZX0ejnkBsK2LZ2jB56', 'James', 'Rodriguez', '555-0109', 'volunteer'),
('amanda_lee', 'amanda.lee@email.com', '$2y$10$Zlr75nlUdlYelzdZc4WevO6vWoPfm9fNNj8ZX0ejnkBsK2LZ2jB56', 'Amanda', 'Lee', '555-0110', 'volunteer');

-- Insert additional demo opportunities
INSERT INTO opportunities (title, description, location, event_date, start_time, end_time, required_skills, max_volunteers, created_by) VALUES
('Animal Shelter Care', 'Help care for animals at the local shelter. Tasks include feeding, cleaning, and socializing with pets.', 'Happy Paws Animal Shelter, 321 Elm St', '2025-02-28', '08:00:00', '12:00:00', 'Love for animals, patience, physical ability to handle pets', 8, 1),
('Library Book Sorting', 'Assist with organizing and cataloging books at the public library.', 'Central Public Library, 654 Maple Dr', '2025-03-05', '13:00:00', '17:00:00', 'Attention to detail, organizational skills', 6, 1),
('Park Cleanup Event', 'Help clean up the city park and maintain walking trails.', 'Riverside Park, 987 River Rd', '2025-03-10', '09:00:00', '15:00:00', 'Physical fitness, outdoor work experience', 20, 1),
('Hospital Gift Shop', 'Volunteer at the hospital gift shop to help patients and visitors.', 'City General Hospital, 147 Health Ave', '2025-03-15', '10:00:00', '16:00:00', 'Customer service skills, friendly demeanor', 4, 1),
('Youth Mentoring Program', 'Mentor local youth in after-school programs.', 'Community Youth Center, 258 Youth Blvd', '2025-03-20', '15:00:00', '18:00:00', 'Teaching experience, patience, background check required', 10, 1),
('Blood Drive Support', 'Support staff at the community blood drive event.', 'Community Center, 369 Center St', '2025-03-25', '08:00:00', '16:00:00', 'Medical knowledge helpful, organizational skills', 12, 1),
('Food Kitchen Service', 'Help prepare and serve meals at the local soup kitchen.', 'Hope Kitchen, 741 Hope St', '2025-03-30', '11:00:00', '15:00:00', 'Food safety knowledge, kitchen experience preferred', 8, 1),
('Environmental Education', 'Lead educational sessions about environmental conservation.', 'Nature Center, 852 Nature Way', '2025-04-05', '10:00:00', '14:00:00', 'Environmental knowledge, public speaking skills', 6, 1),
('Senior Transportation', 'Provide transportation assistance for seniors to medical appointments.', 'Senior Services Center, 963 Senior Ave', '2025-04-10', '09:00:00', '17:00:00', 'Valid driver license, clean driving record, patience', 5, 1),
('Community Theater Support', 'Help with set construction and backstage support for community theater.', 'Community Theater, 159 Stage St', '2025-04-15', '14:00:00', '20:00:00', 'Construction skills helpful, teamwork', 15, 1);

-- Insert demo applications with various statuses
INSERT INTO applications (opportunity_id, volunteer_id, application_message, status) VALUES
-- Community Garden Cleanup applications
(1, 2, 'I have experience with gardening and would love to help maintain the community garden. I can bring my own tools if needed.', 'approved'),
(1, 3, 'I enjoy outdoor work and have some gardening experience. Available for the full duration.', 'approved'),
(1, 4, 'I would like to contribute to the community garden. I have basic gardening knowledge.', 'pending'),
(1, 5, 'I am interested in helping with the garden cleanup. I can work the full shift.', 'approved'),

-- Food Bank Sorting applications
(2, 2, 'I have experience with organizing and sorting. I can help with food bank operations.', 'approved'),
(2, 6, 'I am detail-oriented and can help sort food donations efficiently.', 'approved'),
(2, 7, 'I would like to volunteer at the food bank. I can lift heavy items.', 'pending'),
(2, 8, 'I have experience with inventory management and can help with sorting.', 'approved'),

-- Senior Center Tech Help applications
(3, 9, 'I have strong computer skills and enjoy teaching others. I can help seniors with technology.', 'approved'),
(3, 10, 'I am patient and have experience helping people with technology. I can assist with basic computer and phone help.', 'approved'),
(3, 2, 'I have some computer knowledge and would like to help seniors with technology questions.', 'pending'),

-- Animal Shelter Care applications
(4, 3, 'I love animals and have experience with pet care. I can help with feeding and cleaning.', 'approved'),
(4, 6, 'I have volunteered at animal shelters before and can help with various tasks.', 'approved'),
(4, 7, 'I am passionate about animals and would like to help at the shelter.', 'pending'),

-- Library Book Sorting applications
(5, 4, 'I enjoy organizing and have experience with library systems. I can help with book sorting.', 'approved'),
(5, 8, 'I am detail-oriented and can help organize the library books efficiently.', 'approved'),

-- Park Cleanup Event applications
(6, 2, 'I enjoy outdoor work and can help clean up the park. I can work the full duration.', 'approved'),
(6, 5, 'I am physically fit and can help with park maintenance tasks.', 'approved'),
(6, 9, 'I would like to contribute to keeping our parks clean and beautiful.', 'pending'),
(6, 10, 'I can help with trail maintenance and general cleanup tasks.', 'approved'),

-- Hospital Gift Shop applications
(7, 6, 'I have customer service experience and enjoy helping people. I can work at the gift shop.', 'approved'),
(7, 7, 'I am friendly and can provide good customer service to patients and visitors.', 'pending'),

-- Youth Mentoring Program applications
(8, 3, 'I have teaching experience and enjoy working with youth. I can mentor students in various subjects.', 'approved'),
(8, 8, 'I have experience with youth programs and can provide mentoring support.', 'approved'),
(8, 9, 'I would like to mentor youth and help them develop their skills.', 'pending'),

-- Blood Drive Support applications
(9, 4, 'I have medical knowledge and can help support the blood drive event.', 'approved'),
(9, 10, 'I can help with organization and support tasks during the blood drive.', 'approved'),

-- Food Kitchen Service applications
(10, 2, 'I have kitchen experience and can help prepare and serve meals.', 'approved'),
(10, 5, 'I enjoy cooking and can help with meal preparation and service.', 'pending'),
(10, 7, 'I have food safety training and can help in the kitchen.', 'approved'),

-- Environmental Education applications
(11, 6, 'I have environmental science background and can lead educational sessions.', 'approved'),
(11, 9, 'I am passionate about environmental conservation and can help with education.', 'pending'),

-- Senior Transportation applications
(12, 3, 'I have a clean driving record and can provide transportation for seniors.', 'approved'),
(12, 8, 'I am patient and can help seniors with transportation to appointments.', 'pending'),

-- Community Theater Support applications
(13, 4, 'I have construction experience and can help with set building.', 'approved'),
(13, 7, 'I can help with backstage support and set construction tasks.', 'pending'),
(13, 10, 'I enjoy theater and can help with various backstage tasks.', 'approved');

-- Update some opportunities to show different statuses
UPDATE opportunities SET status = 'completed' WHERE id = 1;
UPDATE opportunities SET status = 'inactive' WHERE id = 2;
UPDATE opportunities SET max_volunteers = 3 WHERE id = 3;
UPDATE opportunities SET max_volunteers = 5 WHERE id = 4;

-- Add some withdrawn applications
UPDATE applications SET status = 'withdrawn' WHERE id = 15;
UPDATE applications SET status = 'rejected' WHERE id = 20;
UPDATE applications SET status = 'withdrawn' WHERE id = 25;
