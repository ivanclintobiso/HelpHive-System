-- =====================================================================
-- HelpHive sample data for development
-- Run AFTER schema.sql. Re-running will fail on duplicate emails, so
-- to reset: drop the database and re-import schema.sql then seed.sql.
--
-- Sample login password for every account except the admin: password123
-- (admin keeps the hash already used in the original schema.sql)
-- =====================================================================

USE helphive;

-- Users (ids 1-6) ------------------------------------------------------
INSERT INTO users (id, first_name, last_name, email, password, location, role, status, causes, skills) VALUES
(1, 'Hive',  'Keeper', 'hivekeeper.ops@helphive.com', '$2y$10$X4LlFFE9GzvoDGh8xSEhTOsHZet/c0.TBCtxKpfUhtit3/UPx7rf2', 'Cebu City', 'admin', 'active', '', ''),
(2, 'Maria', 'Santos',  'maria.santos@example.com',   '$2y$12$1qqN0KUNWF4SbQwsvAhuB.Afs6pGzn7noTB4j61yphb9ZuSth6Edq', 'Cebu City',   'volunteer',    'active', 'environment,education', 'teaching,communication'),
(3, 'Juan',  'Dela Cruz', 'juan.delacruz@example.com', '$2y$12$1qqN0KUNWF4SbQwsvAhuB.Afs6pGzn7noTB4j61yphb9ZuSth6Edq', 'Mandaue City', 'volunteer',  'active', 'community', 'first aid'),
(4, 'Ana',   'Reyes',  'ana.reyes@example.com',      '$2y$12$1qqN0KUNWF4SbQwsvAhuB.Afs6pGzn7noTB4j61yphb9ZuSth6Edq', 'Lapu-Lapu City', 'volunteer', 'active', 'animal', ''),
(5, 'Paolo', 'Garcia', 'paolo.garcia@example.com',   '$2y$12$1qqN0KUNWF4SbQwsvAhuB.Afs6pGzn7noTB4j61yphb9ZuSth6Edq', 'Cebu City',   'organization', 'active', '', ''),
(6, 'Liza',  'Mendoza','liza.mendoza@example.com',   '$2y$12$1qqN0KUNWF4SbQwsvAhuB.Afs6pGzn7noTB4j61yphb9ZuSth6Edq', 'Talisay City', 'organization', 'active', '', '');

-- Organizations (ids 1-3) ----------------------------------------------
INSERT INTO organizations (id, user_id, organization_name, organization_type, about, cause_areas, city_province, street_address, email, contact_number, website, contact_name, position_role, status) VALUES
(1, 5, 'Green Cebu Movement', 'Nonprofit Organization',
   'A community group that organizes tree planting and coastal cleanups around Cebu.',
   'environment,community', 'Cebu City, Cebu', 'Osmena Blvd', 'hello@greencebu.example.com', '09171234567', 'https://greencebu.example.com', 'Paolo Garcia', 'Coordinator', 'approved'),
(2, 6, 'Bright Minds Learning Hub', 'School / Educational Institution',
   'Free tutoring and reading programs for public school students.',
   'education', 'Talisay City, Cebu', 'Poblacion', 'info@brightminds.example.com', '09181234567', '', 'Liza Mendoza', 'Program Head', 'approved'),
(3, 6, 'Paws and Hearts Shelter', 'Community Group',
   'Volunteer-run animal rescue and adoption shelter.',
   'animal', 'Talisay City, Cebu', 'Bulacao', 'paws@example.com', '', '', 'Liza Mendoza', 'Founder', 'pending');

-- Opportunities (ids 1-5) ----------------------------------------------
INSERT INTO opportunities (id, organization_id, title, cause, short_description, about, what_youll_do, activity_date, location_type, start_time, end_time, location, volunteers_needed, good_for, duration, skills, instructions, status) VALUES
(1, 1, 'Coastal Cleanup Drive', 'environment,community', 'Help clean the shoreline and sort the collected waste.',
   'A morning cleanup along the Cebu City coast to remove plastic and other debris.',
   'Pick up trash, sort recyclables, and help log what was collected.',
   '2026-12-13', 'On-site', '07:00:00', '11:00:00', 'Cebu City South Coast', 30, 'students,groups,beginners', 'one-day', '', 'Wear closed shoes and bring a water bottle.', 'published'),
(2, 1, 'Mangrove Tree Planting', 'environment', 'Plant mangrove seedlings with our team.',
   'We are restoring mangrove areas to protect the coast from erosion.',
   'Plant seedlings, carry supplies, and help with watering.',
   '2027-01-10', 'On-site', '06:30:00', '10:30:00', 'Olango Island, Lapu-Lapu City', 25, 'individuals,groups', 'one-day', '', 'Bring a hat and extra clothes.', 'published'),
(3, 2, 'Weekend Reading Tutors', 'education', 'Read with grade school children every Saturday.',
   'A weekly reading program for children who need extra support in reading.',
   'Read aloud, guide simple reading exercises, and encourage the kids.',
   '2026-12-05', 'On-site', '09:00:00', '12:00:00', 'Talisay City Library', 10, 'beginners,individuals', 'ongoing', 'teaching,communication', 'Arrive 15 minutes early for the briefing.', 'published'),
(4, 2, 'Online Homework Helpers', 'education', 'Help students with homework over video call.',
   'Remote tutoring sessions for high school students.',
   'Answer questions and explain lessons in math and English.',
   '2027-01-20', 'Remote', '18:00:00', '20:00:00', 'Online', 15, 'students,individuals', 'few-days', 'teaching', 'A stable internet connection is required.', 'draft'),
(5, 1, 'Community Garden Setup', 'community', 'Help build a community vegetable garden.',
   'Setting up garden beds for a barangay food program.',
   'Build planter boxes, fill them with soil, and plant starter vegetables.',
   '2027-02-07', 'On-site', '08:00:00', '12:00:00', 'Barangay Guadalupe, Cebu City', 20, 'groups,beginners', 'one-day', '', 'Bring gloves if you have them.', 'pending_review');

-- Applications ---------------------------------------------------------
INSERT INTO applications (user_id, opportunity_id, status, attendance, volunteer_hours, hours_verified, contact_number, reason) VALUES
(2, 1, 'approved',  'not_recorded', 0,   0, '09171111111', 'I want to help keep our coast clean.'),
(2, 3, 'pending',   'not_recorded', 0,   0, '09171111111', 'I enjoy teaching children how to read.'),
(3, 1, 'approved',  'present',      4.0, 1, '09172222222', 'I joined a cleanup last year and want to join again.'),
(3, 2, 'declined',  'not_recorded', 0,   0, '09172222222', 'I would like to help plant mangroves.'),
(4, 2, 'pending',   'not_recorded', 0,   0, '09173333333', 'I care about protecting the environment.');

-- Saved opportunities --------------------------------------------------
INSERT INTO saved_opportunities (user_id, opportunity_id) VALUES
(2, 2),
(2, 4),
(4, 1);

-- Notifications --------------------------------------------------------
INSERT INTO notifications (user_id, type, title, message, is_read) VALUES
(2, 'application_approved', 'Application approved', 'Your application for Coastal Cleanup Drive was approved.', 0),
(5, 'organization_approved', 'Organization approved', 'Green Cebu Movement is now approved.', 1),
(6, 'organization_submitted', 'Organization submitted', 'Your organization Paws and Hearts Shelter was submitted for review.', 0);

-- Contact messages -----------------------------------------------------
INSERT INTO contact_messages (full_name, email, subject, message, is_read) VALUES
('Rosa Villanueva', 'rosa@example.com', 'Question about volunteering', 'Can minors join the beach cleanup with a parent?', 0),
('Mark Tan', 'mark@example.com', 'Partnership inquiry', 'Our company would like to sponsor a volunteer event.', 1);
