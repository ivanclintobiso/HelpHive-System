USE helphive;

INSERT INTO users (first_name, last_name, email, password, location, role, status, causes, skills) VALUES
('Tester', 'Volunteer', 'tester.volunteer@helphive.com', '$2y$12$1qqN0KUNWF4SbQwsvAhuB.Afs6pGzn7noTB4j61yphb9ZuSth6Edq', 'Cebu City', 'volunteer', 'active', '', ''),
('Tester', 'Organization', 'tester.organization@helphive.com', '$2y$12$1qqN0KUNWF4SbQwsvAhuB.Afs6pGzn7noTB4j61yphb9ZuSth6Edq', 'Cebu City', 'organization', 'active', '', '');

INSERT INTO organizations (user_id, organization_name, organization_type, about, cause_areas, city_province, street_address, email, contact_number, website, contact_name, position_role, status)
SELECT id, 'HelpHive Tester Organization', 'Community Group',
       'Organization account used for testing HelpHive features.',
       'community,environment', 'Cebu City, Cebu', 'Colon Street', 'tester.organization@helphive.com',
       '09171112222', '', 'Tester Organization', 'Coordinator', 'approved'
FROM users
WHERE email = 'tester.organization@helphive.com';

INSERT INTO opportunities (organization_id, title, cause, short_description, about, what_youll_do, activity_date, location_type, start_time, end_time, location, volunteers_needed, good_for, duration, skills, requirements, instructions, status)
SELECT o.id, 'Tester Beach Cleanup', 'environment',
       'Sample opportunity used for testing the search page.',
       'A sample cleanup activity made for the tester organization account.',
       'Pick up trash and sort recyclables.',
       DATE_ADD(CURDATE(), INTERVAL 14 DAY), 'On-site', '08:00:00', '11:00:00', 'Cebu City', 20,
       'beginners,groups', 'one-day', 'Physical Work,Communication', 'Must be 15 years old and above',
       'Bring water and wear closed shoes.', 'published'
FROM organizations o
INNER JOIN users u ON u.id = o.user_id
WHERE u.email = 'tester.organization@helphive.com';
