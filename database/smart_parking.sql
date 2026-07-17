-- =====================================================
-- Smart Parking Slot Management System
-- Database Schema
-- =====================================================

CREATE DATABASE IF NOT EXISTS smart_parking;
USE smart_parking;

DROP TABLE IF EXISTS parking_slots;

CREATE TABLE parking_slots (
    slot_id        INT AUTO_INCREMENT PRIMARY KEY,
    slot_number     VARCHAR(10)  NOT NULL UNIQUE,
    slot_type       ENUM('Car','Bike','Truck') NOT NULL DEFAULT 'Car',
    status          ENUM('Available','Occupied') NOT NULL DEFAULT 'Available',
    vehicle_number  VARCHAR(20)  DEFAULT NULL,
    owner_name      VARCHAR(100) DEFAULT NULL,
    contact_number  VARCHAR(15)  DEFAULT NULL,
    entry_time      DATETIME     DEFAULT NULL,
    created_at      TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data
INSERT INTO parking_slots (slot_number, slot_type, status, vehicle_number, owner_name, contact_number, entry_time) VALUES
('A1', 'Car',  'Occupied',  'MH12AB1234', 'Rahul Sharma',  '9876543210', NOW()),
('A2', 'Car',  'Available', NULL, NULL, NULL, NULL),
('A3', 'Bike', 'Occupied',  'MH14CD5678', 'Priya Patil',   '9823456789', NOW()),
('A4', 'Bike', 'Available', NULL, NULL, NULL, NULL),
('A5', 'Truck','Available', NULL, NULL, NULL, NULL),
('A6', 'Car',  'Available', NULL, NULL, NULL, NULL);
