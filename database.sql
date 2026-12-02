CREATE DATABASE IF NOT EXISTS hotel_booking_db;
USE hotel_booking_db;

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    guest_name VARCHAR(100) NOT NULL,
    room_number VARCHAR(20) NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL
);

INSERT INTO bookings (guest_name, room_number, check_in, check_out) VALUES
('Ria Santos', '201', '2026-12-01', '2026-12-04'),
('Marco Dizon', '305', '2026-12-05', '2026-12-06'),
('Elena Cruz', 'B2', '2026-12-10', '2026-12-15');
