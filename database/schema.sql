-- =====================================================
-- KataTicket: database schema
-- Import this file first, then seed.sql.
-- Works with MySQL 8 and MariaDB 10.4+ (XAMPP).
-- =====================================================

CREATE DATABASE IF NOT EXISTS kataticket
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE kataticket;

-- Remove old tables first (children before parents), so the file can be run again

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS schedules;
DROP TABLE IF EXISTS buses;
DROP TABLE IF EXISTS routes;
DROP TABLE IF EXISTS users;

-- -----------------------------------------------------
-- users: people who can log in (passengers and admins)
-- -----------------------------------------------------

CREATE TABLE users (
    user_id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username      VARCHAR(50)  NOT NULL,
    email         VARCHAR(120) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('passenger', 'admin') NOT NULL DEFAULT 'passenger',
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- routes: one official fare for each pair of towns
-- -----------------------------------------------------

CREATE TABLE routes (
    route_id    INT UNSIGNED      NOT NULL AUTO_INCREMENT,
    origin      VARCHAR(80)       NOT NULL,
    destination VARCHAR(80)       NOT NULL,
    distance_km SMALLINT UNSIGNED NOT NULL,
    fare        INT UNSIGNED      NOT NULL COMMENT 'Official RURA fare in RWF, edited by the admin',
    is_active   TINYINT(1)        NOT NULL DEFAULT 1,
    PRIMARY KEY (route_id),
    UNIQUE KEY uq_routes_pair (origin, destination),
    CONSTRAINT chk_routes_towns CHECK (origin <> destination),
    CONSTRAINT chk_routes_fare  CHECK (fare > 0),
    CONSTRAINT chk_routes_km    CHECK (distance_km > 0)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- buses: each bus belongs to one agency (operator_name)
-- -----------------------------------------------------

CREATE TABLE buses (
    bus_id        INT UNSIGNED      NOT NULL AUTO_INCREMENT,
    plate_no      VARCHAR(15)       NOT NULL,
    capacity      SMALLINT UNSIGNED NOT NULL,
    operator_name VARCHAR(80)       NOT NULL,
    is_active     TINYINT(1)        NOT NULL DEFAULT 1,
    PRIMARY KEY (bus_id),
    UNIQUE KEY uq_buses_plate (plate_no),
    KEY idx_buses_operator (operator_name),
    CONSTRAINT chk_buses_capacity CHECK (capacity BETWEEN 10 AND 80)
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- schedules: which bus runs which route, and when
-- (this is what limits each route to certain agencies)
-- -----------------------------------------------------

CREATE TABLE schedules (
    schedule_id    INT UNSIGNED NOT NULL AUTO_INCREMENT,
    route_id       INT UNSIGNED NOT NULL,
    bus_id         INT UNSIGNED NOT NULL,
    departure_time TIME         NOT NULL,
    is_active      TINYINT(1)   NOT NULL DEFAULT 1,
    PRIMARY KEY (schedule_id),
    UNIQUE KEY uq_schedules_departure (route_id, bus_id, departure_time),
    CONSTRAINT fk_schedules_route FOREIGN KEY (route_id) REFERENCES routes (route_id) ON DELETE RESTRICT,
    CONSTRAINT fk_schedules_bus   FOREIGN KEY (bus_id)   REFERENCES buses (bus_id)   ON DELETE RESTRICT
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- bookings: a seat on one departure, on one date
-- -----------------------------------------------------

CREATE TABLE bookings (
    booking_id     INT UNSIGNED      NOT NULL AUTO_INCREMENT,
    route_id       INT UNSIGNED      NOT NULL,
    bus_id         INT UNSIGNED      NOT NULL,
    user_id        INT UNSIGNED      NOT NULL,
    passenger_name VARCHAR(100)      NOT NULL,
    seat_no        SMALLINT UNSIGNED NULL COMMENT 'NULL once the booking is cancelled, which frees the seat',
    travel_date    DATE              NOT NULL,
    departure_time TIME              NOT NULL,
    status         ENUM('pending', 'paid', 'cancelled') NOT NULL DEFAULT 'pending',
    amount         INT UNSIGNED      NOT NULL COMMENT 'Fare paid in RWF, kept because fares can change',
    ticket_code    VARCHAR(12)       NOT NULL,
    created_at     TIMESTAMP         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (booking_id),
    UNIQUE KEY uq_bookings_ticket (ticket_code),

    -- The same seat cannot be sold twice on the same departure
    -- (many NULL seats are allowed, so cancelled bookings never clash)

    UNIQUE KEY uq_bookings_seat (bus_id, route_id, travel_date, departure_time, seat_no),
    KEY idx_bookings_user (user_id),
    KEY idx_bookings_date (travel_date),
    CONSTRAINT fk_bookings_route FOREIGN KEY (route_id) REFERENCES routes (route_id) ON DELETE RESTRICT,
    CONSTRAINT fk_bookings_bus   FOREIGN KEY (bus_id)   REFERENCES buses (bus_id)   ON DELETE RESTRICT,
    CONSTRAINT fk_bookings_user  FOREIGN KEY (user_id)  REFERENCES users (user_id)  ON DELETE RESTRICT,

    -- A booking can only exist for a real scheduled departure

    CONSTRAINT fk_bookings_schedule FOREIGN KEY (route_id, bus_id, departure_time)
        REFERENCES schedules (route_id, bus_id, departure_time) ON DELETE RESTRICT,

    -- Active bookings have a seat, cancelled ones do not
    
    CONSTRAINT chk_bookings_seat CHECK (
        (status = 'cancelled' AND seat_no IS NULL) OR (status <> 'cancelled' AND seat_no >= 1)
    ),
    CONSTRAINT chk_bookings_amount CHECK (amount > 0)
) ENGINE=InnoDB;