-- =====================================================
-- KataTicket: sample data
-- Run schema.sql first. This file only adds rows.
--
-- Demo accounts (change these passwords for any real use):
--   admin      / admin@2026        (administrator)
--   supervisor / supervisor@2026   (administrator)
--   alice      / passenger@2026    (passenger)
--   bosco      / passenger@2026    (passenger)
--   chantal    / passenger@2026    (passenger)
--
-- DATA NOTES
--   * Fares for Huye, Musanze, Rubavu, Karongi, Gicumbi, Rusizi (via Huye),
--     Muhanga and Kayonza are the official RURA figures from Nyabugogo
--     (April 2026 tariff). distance_km is the tariff distance (fare / 41.58).
--   * Rwamagana and Bugesera are switched off (is_active = 0) until their
--     official fares are checked in the RURA document.
--   * Agencies, buses, plates and the timetable are SAMPLE data, not real
--     timetables. Return trips leave 6 hours after the outward trip.
-- =====================================================

USE kataticket;

-- ---------- users ----------

INSERT INTO users (user_id, username, email, password_hash, role) VALUES
(1, 'admin', 'prince@kataticket.com',
 '$2y$10$yDI4v.IKS3ee/DJB2pEJPu8O7fpFAKZKulNejuC6alh3AjMAsJscK', 'admin'),
(2, 'supervisor', 'supervisor@kataticket.test',
 '$2y$10$c83hemnyvURvUqfM76guUeXr/QF6Jl6B5wNaF1MxIy9CI69JrGwu6', 'admin'),
(3, 'alice', 'alice@kataticket.test',
 '$2y$10$UUszXXCi.SCYK96gU6HTGOySkJbdkDUeuZOevA4x/T9K7SlxY5tSO', 'passenger'),
(4, 'bosco', 'bosco@kataticket.test',
 '$2y$10$c0q7M.A0phYk32rGX1Pb3.0xTf2PybQ4WX.GGIg5SySzi03..n9gi', 'passenger'),
(5, 'chantal', 'chantal@kataticket.test',
 '$2y$10$ceSQD0QZIwnNyYCZq/Kfj.91lwH4qpaLIwpmUjBlRIwpDeoj/99bW', 'passenger');

-- ---------- routes (one row per direction) ----------

INSERT INTO routes (route_id, origin, destination, distance_km, fare, is_active) VALUES
(1, 'Nyabugogo (Kigali)', 'Huye', 122, 5068, 1),
(2, 'Nyabugogo (Kigali)', 'Musanze', 92, 3821, 1),
(3, 'Nyabugogo (Kigali)', 'Rubavu', 158, 6554, 1),
(4, 'Nyabugogo (Kigali)', 'Karongi', 132, 5504, 1),
(5, 'Nyabugogo (Kigali)', 'Gicumbi', 55, 2297, 1),
(6, 'Nyabugogo (Kigali)', 'Rusizi', 275, 11445, 1),
(7, 'Nyabugogo (Kigali)', 'Muhanga', 49, 2040, 1),
(8, 'Nyabugogo (Kigali)', 'Rwamagana', 75, 3000, 0),
(9, 'Nyabugogo (Kigali)', 'Bugesera', 50, 2000, 0),
(10, 'Nyabugogo (Kigali)', 'Kayonza', 75, 3129, 1),
(11, 'Huye', 'Nyabugogo (Kigali)', 122, 5068, 1),
(12, 'Musanze', 'Nyabugogo (Kigali)', 92, 3821, 1),
(13, 'Rubavu', 'Nyabugogo (Kigali)', 158, 6554, 1),
(14, 'Karongi', 'Nyabugogo (Kigali)', 132, 5504, 1),
(15, 'Gicumbi', 'Nyabugogo (Kigali)', 55, 2297, 1),
(16, 'Rusizi', 'Nyabugogo (Kigali)', 275, 11445, 1),
(17, 'Muhanga', 'Nyabugogo (Kigali)', 49, 2040, 1),
(18, 'Rwamagana', 'Nyabugogo (Kigali)', 75, 3000, 0),
(19, 'Bugesera', 'Nyabugogo (Kigali)', 50, 2000, 0),
(20, 'Kayonza', 'Nyabugogo (Kigali)', 75, 3129, 1);

-- ---------- buses (sample: 4 per agency) ----------

INSERT INTO buses (bus_id, plate_no, capacity, operator_name) VALUES
(1, 'RAB 214 C', 45, 'RITCO'),
(2, 'RAC 118 K', 45, 'RITCO'),
(3, 'RAD 305 B', 30, 'RITCO'),
(4, 'RAE 442 H', 52, 'RITCO'),
(5, 'RAB 507 M', 45, 'Volcano Express'),
(6, 'RAC 623 P', 30, 'Volcano Express'),
(7, 'RAD 731 T', 45, 'Volcano Express'),
(8, 'RAE 846 W', 65, 'Volcano Express'),
(9, 'RAB 912 N', 52, 'Horizon Express'),
(10, 'RAC 258 R', 45, 'Horizon Express'),
(11, 'RAD 377 S', 30, 'Horizon Express'),
(12, 'RAE 481 V', 45, 'Horizon Express'),
(13, 'RAB 665 D', 30, 'Kivu Belt'),
(14, 'RAC 790 F', 45, 'Kivu Belt'),
(15, 'RAD 123 G', 52, 'Kivu Belt'),
(16, 'RAE 334 J', 30, 'Kivu Belt'),
(17, 'RAB 458 L', 45, 'East African Bus'),
(18, 'RAC 571 M', 45, 'East African Bus'),
(19, 'RAD 689 P', 30, 'East African Bus'),
(20, 'RAE 702 R', 52, 'East African Bus'),
(21, 'RAB 815 S', 45, 'Star Express'),
(22, 'RAC 926 T', 30, 'Star Express'),
(23, 'RAD 047 V', 45, 'Star Express'),
(24, 'RAE 158 W', 52, 'Star Express');

-- ---------- schedules: outward trips from Nyabugogo (route, bus, time) ----------

INSERT INTO schedules (route_id, bus_id, departure_time) VALUES

-- Huye

(1, 1, '07:00'), (1, 2, '11:00'), (1, 3, '14:00'), (1, 5, '08:00'), (1, 6, '12:30'),
(1, 9, '06:30'), (1, 10, '10:00'), (1, 11, '15:00'), (1, 17, '09:00'), (1, 18, '13:00'),
(1, 21, '07:30'), (1, 22, '11:30'),

-- Musanze

(2, 7, '06:00'), (2, 8, '08:00'), (2, 5, '10:30'), (2, 6, '13:00'), (2, 12, '06:30'),
(2, 9, '09:00'), (2, 10, '12:00'), (2, 4, '07:00'), (2, 1, '10:00'), (2, 19, '08:30'),
(2, 20, '14:00'), (2, 23, '06:45'), (2, 24, '11:00'),

-- Rubavu

(3, 2, '06:00'), (3, 3, '09:00'), (3, 4, '13:00'), (3, 7, '07:00'), (3, 8, '12:00'),
(3, 11, '06:30'), (3, 12, '10:30'), (3, 13, '07:30'), (3, 14, '14:00'), (3, 21, '08:00'),

-- Karongi

(4, 15, '06:30'), (4, 16, '09:00'), (4, 13, '12:00'), (4, 14, '15:00'), (4, 9, '07:30'),
(4, 17, '10:00'),

-- Gicumbi

(5, 10, '07:00'), (5, 11, '10:00'), (5, 12, '13:00'), (5, 5, '08:00'), (5, 6, '12:00'),
(5, 22, '09:00'), (5, 23, '14:00'),

-- Rusizi

(6, 1, '06:00'), (6, 2, '12:00'), (6, 9, '07:00'), (6, 13, '08:00'), (6, 7, '09:00'),

-- Muhanga

(7, 3, '06:30'), (7, 4, '08:30'), (7, 1, '11:30'), (7, 2, '14:30'), (7, 6, '07:30'),
(7, 7, '10:30'), (7, 11, '08:00'), (7, 12, '12:00'), (7, 18, '09:30'), (7, 24, '07:00'),
(7, 21, '13:00'),

-- Kayonza

(10, 9, '07:00'), (10, 10, '11:00'), (10, 19, '08:00'), (10, 20, '12:00'), (10, 22, '09:00');

-- ---------- schedules: return trips, 6 hours after each outward trip ----------

INSERT INTO schedules (route_id, bus_id, departure_time)
SELECT s.route_id + 10, s.bus_id, ADDTIME(s.departure_time, '06:00:00')
FROM schedules s
WHERE s.route_id <= 10;

-- ---------- bookings (sample, dates are relative to today) ----------

INSERT INTO bookings (route_id, bus_id, user_id, passenger_name, seat_no, travel_date, departure_time, status, amount, ticket_code) VALUES
(1, 1, 3, 'Alice Uwase',      3,    CURDATE() + INTERVAL 1 DAY, '07:00', 'paid',      5068, 'KT-7H3Q9A'),
(1, 1, 4, 'Bosco Habimana',   4,    CURDATE() + INTERVAL 1 DAY, '07:00', 'paid',      5068, 'KT-2M8D4X'),
(1, 1, 5, 'Chantal Mukamana', 12,   CURDATE() + INTERVAL 1 DAY, '07:00', 'paid',      5068, 'KT-9K5B1R'),
(1, 5, 3, 'Alice Uwase',      1,    CURDATE() + INTERVAL 1 DAY, '08:00', 'paid',      5068, 'KT-4T6W2N'),
(1, 9, 4, 'Bosco Habimana',   7,    CURDATE() + INTERVAL 1 DAY, '06:30', 'paid',      5068, 'KT-8C1F7P'),
(1, 9, 4, 'Jean Claude N.',   8,    CURDATE() + INTERVAL 1 DAY, '06:30', 'paid',      5068, 'KT-3V9J5L'),
(2, 7, 5, 'Chantal Mukamana', 5,    CURDATE() + INTERVAL 2 DAY, '06:00', 'paid',      3821, 'KT-6Z2H8S'),
(3, 2, 3, 'Alice Uwase',      2,    CURDATE() + INTERVAL 2 DAY, '06:00', 'paid',      6554, 'KT-5Q7M3E'),
(4, 15, 3, 'Alice Uwase',     6,    CURDATE() + INTERVAL 3 DAY, '06:30', 'paid',      5504, 'KT-2R8N4B'),
(11, 1, 4, 'Bosco Habimana',  NULL, CURDATE() + INTERVAL 1 DAY, '13:00', 'cancelled', 5068, 'KT-1X4Y6G');
