CREATE DATABASE IF NOT EXISTS campuslab;
USE campuslab;

CREATE TABLE IF NOT EXISTS users (
	id INT AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(100) NOT NULL,
	student_id VARCHAR(20) NOT NULL,
	email VARCHAR(100) NOT NULL,
	phone VARCHAR(20),
	department VARCHAR(100) NOT NULL,
	role VARCHAR(50) NOT NULL,
	password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS equipment (
	id INT AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(100) NOT NULL,
	lab VARCHAR(100) NOT NULL,
	category VARCHAR(100) NOT NULL,
	status VARCHAR(50) NOT NULL,
	image VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS reservations (
	id INT AUTO_INCREMENT PRIMARY KEY,
	user_email VARCHAR(100) NOT NULL,
	equipment_id INT NOT NULL,
	booking_date DATE NOT NULL,
	start_time TIME NOT NULL,
	end_time TIME NOT NULL,
	purpose VARCHAR(250) NOT NULL,
	status VARCHAR(50) NOT NULL DEFAULT 'Pending'
);

CREATE TABLE IF NOT EXISTS fault_reports (
	id INT AUTO_INCREMENT PRIMARY KEY,
	user_email VARCHAR(100) NOT NULL,
	reservation_id INT NOT NULL,
	fault_type VARCHAR(100) NOT NULL,
	severity VARCHAR(20) NOT NULL,
	description TEXT NOT NULL,
	still_usable VARCHAR(10) NOT NULL,
	status VARCHAR(50) NOT NULL DEFAULT 'Open'
);

CREATE TABLE IF NOT EXISTS feedback (
	id INT AUTO_INCREMENT PRIMARY KEY,
	user_email VARCHAR(100) NOT NULL,
	reservation_id INT NOT NULL,
	rating INT NOT NULL,
	equipment_condition VARCHAR(50) NOT NULL,
	technician_helpful VARCHAR(10) NOT NULL,
	comments TEXT
);

INSERT INTO equipment (name, lab, category, status, image) VALUES
('Digital Multimeter', 'IEC Lab', 'Measuring Instrument', 'Available', 'Digital Multimeter.jpeg'),
('DC Power Supply', 'IEC Lab', 'Power Supply', 'Available', 'DC Power Supply.jpeg'),
('Oscilloscope', 'Electronic Device Lab', 'Measuring Instrument', 'Available', 'oscilloscope.jpeg'),
('Function Generator', 'Electronic Device Lab', 'Signal Generator', 'Booked', 'Function Generator.jpeg'),
('Digital Logic Trainer Kit', 'Digital Logic and Circuits Lab', 'Trainer Kit', 'Available', 'Digital Logic Trainer Kit.jpeg'),
('8086 Microprocessor Trainer Kit', 'Microprocessor Lab', 'Trainer Kit', 'Booked', '8086 Microprocessor Trainer Kit.jpeg');
