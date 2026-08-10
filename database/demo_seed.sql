-- demo data so no page looks empty.
-- this file is self contained: it also creates the three test accounts and
-- both clubs, so it works on a brand new database.
-- safe to run more than once, it clears its own rows first.
--   mysql -u root -p campushub < database/demo_seed.sql
--
-- accounts it creates
--   admin@gmail.com          / Admin1234    (admin)
--   radhika@gmail.com        / Radhika1234  (club leader, Debate Society)
--   arpabhowmick88@gmail.com / Arpa1234     (student)

USE campushub;

-- delete old rows first (order matters because of foreign keys)
DELETE FROM club_announcements;
DELETE FROM club_members;
DELETE FROM materials;
DELETE FROM lost_found;
DELETE FROM complaints;
DELETE FROM notices;

DELETE FROM clubs WHERE name IN ('Cultural Club', 'Debate Society');
DELETE FROM users WHERE email IN
    ('admin@gmail.com', 'radhika@gmail.com', 'arpabhowmick88@gmail.com');


-- users (3). the passwords are bcrypt hashes made with password_hash()
INSERT INTO users (name, student_id, department, email, phone, password, role) VALUES

('Admin', 'ADMIN-001', 'CSE', 'admin@gmail.com', '01700000001',
 '$2y$10$CkcZYszSZD.LicOEIpMDGuOxYbF5LMIB.jkxJvRd8JNMnZPeHWM8y', 'admin'),

('Radhika', 'CSE-2021-077', 'BBA', 'radhika@gmail.com', '01700000077',
 '$2y$10$DbHAH1ZdnvMZuTtswL8Zdejf6LG67czKDxIsXTA7Mf65s3A.9Gq.S', 'club_leader'),

('Arpa Bhowmick', 'CSE-2021-088', 'CSE', 'arpabhowmick88@gmail.com', '01700000088',
 '$2y$10$BsQLcddQRyQQW3YT4LSuMuK9QFbuR/fhkjq.tTPPgpWY9t8u8bM1m', 'student');


-- clubs (2). Cultural Club has no leader on purpose, so you can
-- demonstrate appointing one from Manage Clubs.
INSERT INTO clubs (name, description, club_type, logo, leader_id) VALUES

('Cultural Club',
 'Music, drama and cultural events across campus.',
 'Cultural', NULL, NULL),

('Debate Society',
 'Weekly debates on current affairs. Open to every department.',
 'Debate', NULL, (SELECT id FROM users WHERE email = 'radhika@gmail.com'));


-- notices (2)
INSERT INTO notices (title, description, department, file, posted_by) VALUES

('Midterm Exam Routine Published',
 'The midterm routine for this semester is now available. Exams begin on 20 August. Please check your section time and bring your student ID card to every exam.',
 'CSE', NULL, (SELECT id FROM users WHERE email = 'admin@gmail.com')),

('Library Open Until 10 PM During Exams',
 'From Sunday the central library will stay open until 10 PM for the exam period. The reading room on the second floor has 40 extra seats.',
 'EEE', NULL, (SELECT id FROM users WHERE email = 'admin@gmail.com'));


-- complaints (4) - one of each status.
-- the admin dashboard draws a bar per status, so we need all of them.
INSERT INTO complaints (user_id, title, category, description, status, admin_response) VALUES

((SELECT id FROM users WHERE email = 'arpabhowmick88@gmail.com'),
 'Projector not working in Room 301',
 'Classroom',
 'The projector in Room 301 does not turn on. We could not see the slides in yesterday''s class.',
 'pending', NULL),

((SELECT id FROM users WHERE email = 'arpabhowmick88@gmail.com'),
 'Canteen prices are not displayed',
 'Canteen',
 'There is no price list on the canteen wall, so students are charged different amounts.',
 'in_progress',
 'We have asked the canteen manager to put up a printed price list this week.'),

((SELECT id FROM users WHERE email = 'arpabhowmick88@gmail.com'),
 'Wi-Fi very slow in the library',
 'IT',
 'The Wi-Fi on the second floor of the library is too slow to open online resources.',
 'resolved',
 'The IT team has replaced the router on the second floor. Please let us know if it is still slow.'),

-- from a different person so the admin list is not all one name
((SELECT id FROM users WHERE email = 'radhika@gmail.com'),
 'Morning bus leaves before the scheduled time',
 'Transport',
 'The 8:10 AM bus from Rikabibazar left at 8:05 on Tuesday and Wednesday. Several students were left behind.',
 'pending', NULL);


-- lost and found (2) - one open, one claimed
INSERT INTO lost_found (user_id, item_name, description, type, location, item_date, image, status) VALUES

((SELECT id FROM users WHERE email = 'arpabhowmick88@gmail.com'),
 'Black Wallet',
 'A black leather wallet containing a student ID card and a bus pass.',
 'lost', 'Library, second floor', '2026-08-05', NULL, 'open'),

((SELECT id FROM users WHERE email = 'admin@gmail.com'),
 'Blue Umbrella',
 'A blue folding umbrella left on the back seat of the morning bus.',
 'found', 'Bus 11-0900', '2026-08-06', NULL, 'claimed');


-- study materials (2), files are in uploads/materials/
INSERT INTO materials (title, subject, department, semester, file_path, uploaded_by, download_count) VALUES

('Data Structures - Chapter 3 Notes',
 'Data Structures', 'CSE', '3rd',
 'demo_ds_chapter3.pdf',
 (SELECT id FROM users WHERE email = 'arpabhowmick88@gmail.com'), 12),

('Previous Year Question Paper 2025',
 'Database Systems', 'CSE', '4th',
 'demo_db_questions.pdf',
 (SELECT id FROM users WHERE email = 'admin@gmail.com'), 27);


-- club members - one pending request so the approve screen is not empty
INSERT INTO club_members (club_id, user_id, status) VALUES

((SELECT id FROM clubs WHERE name = 'Cultural Club'),
 (SELECT id FROM users WHERE email = 'arpabhowmick88@gmail.com'),
 'pending'),

((SELECT id FROM clubs WHERE name = 'Cultural Club'),
 (SELECT id FROM users WHERE email = 'admin@gmail.com'),
 'approved');


-- club announcement (1)
INSERT INTO club_announcements (club_id, title, message) VALUES

((SELECT id FROM clubs WHERE name = 'Cultural Club'),
 'Cultural Night Rehearsal',
 'Rehearsal for Cultural Night is on Friday at 4 PM in the auditorium. Please bring your own instruments.');
