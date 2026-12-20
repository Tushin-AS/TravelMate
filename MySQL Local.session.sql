CREATE DATABASE travelmate;

USE travelmate;

CREATE TABLE UsersInfo (
    UserID INT AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(50) NOT NULL,
    lastName VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    _password VARCHAR(255) NOT NULL,
    _role ENUM('admin', 'manager', 'guide', 'tourist') NOT NULL DEFAULT 'tourist',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO UsersInfo (firstName, lastName, email, _password, _role) 
VALUES
('Admin', 'admin', 'admin@email.com', 'Admin1234', 'admin'),
('Akbar', 'Rashid', 'akbar.r@mail.com', 'Temp1234', 'manager'),
('Noman','Sheikh','noman.s@mail.com','Noman3guide','guide'),
('Ali','Ahmed','ali.a@mail.com','Ali4guide','guide');

SELECT * FROM UsersInfo;

CREATE TABLE TourInfo (
    TourID INT AUTO_INCREMENT PRIMARY KEY,
    packageName VARCHAR(100) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    duration INT NOT NULL,
    availableSeats INT NOT NULL DEFAULT 0,
    itinerary TEXT
) AUTO_INCREMENT = 1101;

INSERT INTO TourInfo (packageName, destination, category, price, duration, availableSeats, itinerary)
VALUES
('Cox''s Bazar Beach Escape', 'Cox''s Bazar, Bangladesh', 'Beach', 120.00, 3, 30,
 'Day 1: Arrival and sunset at Laboni Beach. Day 2: Inani Beach and Himchari. Day 3: Local market and return.'),

('Sundarbans Wildlife Adventure', 'Khulna, Bangladesh', 'Adventure', 180.00, 4, 20,
 'Day 1: Boat departure from Khulna. Day 2: Karamjal and mangrove creeks. Day 3: Kotka and Hiron Point. Day 4: Return.'),

('Darjeeling Tea Hills Retreat', 'Darjeeling, West Bengal', 'Hill Station', 450.00, 5, 15,
 'Day 1: Arrival. Day 2: Tiger Hill sunrise. Day 3: Tea estate visit and toy train. Day 4: Peace Pagoda and Mall Road. Day 5: Departure.'),

('Bali Island Getaway', 'Bali, Indonesia', 'Beach', 900.00, 6, 12,
 'Day 1: Arrival in Seminyak. Day 2: Ubud temples and rice terraces. Day 3: Nusa Penida day trip. Day 4: Uluwatu temple at sunset. Day 5: Free day. Day 6: Departure.'),

('Kyoto Cultural Journey', 'Kyoto, Japan', 'Cultural', 1400.00, 7, 10,
 'Day 1: Arrival. Day 2: Fushimi Inari and Gion. Day 3: Kinkaku-ji and Arashiyama bamboo grove. Day 4: Nara day trip. Day 5: Tea ceremony. Day 6: Free day. Day 7: Departure.');
 
 SELECT * FROM TourInfo;