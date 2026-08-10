-- 5 sample bus trips from the real university timetable.
-- the full list is in docs/bus_schedule.md
-- run this after campushub.sql

USE campushub;

-- so running it twice does not duplicate rows
TRUNCATE TABLE bus_routes;

INSERT INTO bus_routes
    (route_name, arrival_time, departure_time, bus_number, driver_name, bus_for, is_temporary, remarks)
VALUES

-- early student bus
('Rikabibazar, Kumarpara, Shahi Eidgah, Tilagarh, Campus',
 '08:10:00', '15:10:00', '11-0900', 'Mintu', 'student', 0, NULL),

-- BRTC double decker
('Humayun Chattar, Naiorpul, Shibganj, Tilagarh, Campus',
 '08:15:00', '17:05:00', 'BRTC Double-decker', NULL, 'student', 0, '1 bus'),

-- teacher bus
('Madina Market, Ambarkhana, Chouhatta, Kumarpara, Shahi Eidgah, Tilagarh, Campus',
 '09:24:00', '16:00:00', '11-0018', 'Sojib', 'teacher', 0, 'Teacher transport'),

-- late morning bus
('Temukhi, Madina Market, Subidbazar, Ambarkhana, Shahi Eidgah, Tilagarh, Campus',
 '11:00:00', '18:05:00', 'New-2', 'Forid', 'student', 0, NULL),

-- midday shuttle, only leaves campus so arrival_time is NULL
('Campus, Tilagarh, Shahi Eidgah, Kumarpara, Rikabibazar, Campus',
 NULL, '12:15:00', 'New-1', 'Monir', 'student', 1, 'Shuttle - temporary');
