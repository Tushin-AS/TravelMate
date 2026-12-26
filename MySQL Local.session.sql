CREATE DATABASE travelmate;

USE travelmate;

-- Create Table

CREATE TABLE UsersInfo (
    UserID INT AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(50) NOT NULL,
    lastName VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    _password VARCHAR(255) NOT NULL,
    _role ENUM('admin', 'manager', 'guide', 'tourist') NOT NULL DEFAULT 'tourist',
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) AUTO_INCREMENT = 101;

CREATE TABLE CategoryInfo (
    CategoryID INT AUTO_INCREMENT PRIMARY KEY,
    categoryName VARCHAR(50) NOT NULL UNIQUE
) AUTO_INCREMENT = 401;

CREATE TABLE DestinationInfo (
    DestinationID INT AUTO_INCREMENT PRIMARY KEY,
    destinationName VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL
) AUTO_INCREMENT = 501;

CREATE TABLE TourInfo (
    TourID INT AUTO_INCREMENT PRIMARY KEY,
    CategoryID INT NOT NULL,
    DestinationID INT NOT NULL,
    ManagerID INT NULL,
    packageName VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    duration INT NOT NULL,
    availableSeats INT NOT NULL DEFAULT 0,
    itinerary TEXT,
    FOREIGN KEY (CategoryID) REFERENCES CategoryInfo(CategoryID),
    FOREIGN KEY (DestinationID) REFERENCES DestinationInfo(DestinationID),
    FOREIGN KEY (ManagerID) REFERENCES UsersInfo(UserID) ON DELETE SET NULL
) AUTO_INCREMENT = 1101;

CREATE TABLE ScheduleInfo (
    ScheduleID INT AUTO_INCREMENT PRIMARY KEY,
    TourID INT NOT NULL,
    GuideID INT NULL,
    travelDate DATE NOT NULL,
    tripStatus ENUM('scheduled', 'ongoing', 'completed', 'cancelled') NOT NULL DEFAULT 'scheduled',
    FOREIGN KEY (TourID) REFERENCES TourInfo(TourID),
    FOREIGN KEY (GuideID) REFERENCES UsersInfo(UserID) ON DELETE SET NULL
);

CREATE TABLE BookingInfo (
    BookingID INT AUTO_INCREMENT PRIMARY KEY,
    ScheduleID INT NOT NULL,
    TouristID INT NOT NULL,
    touristCount INT NOT NULL DEFAULT 1,
    totalAmount DECIMAL(10,2) NOT NULL,
    bookingStatus ENUM('pending', 'confirmed', 'cancelled', 'completed') NOT NULL DEFAULT 'pending',
    bookedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ScheduleID) REFERENCES ScheduleInfo(ScheduleID),
    FOREIGN KEY (TouristID) REFERENCES UsersInfo(UserID)
);

CREATE TABLE ReviewInfo (
    ReviewID INT AUTO_INCREMENT PRIMARY KEY,
    BookingID INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    FOREIGN KEY (BookingID) REFERENCES BookingInfo(BookingID)
);

CREATE TABLE GuideNoteInfo (
    NoteID INT AUTO_INCREMENT PRIMARY KEY,
    GuideID INT NOT NULL,
    noteText TEXT NOT NULL,
    noteDate DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (GuideID) REFERENCES UsersInfo(UserID)
);

SHOW TABLES;

-- Insert Dummy Values
-- User Info

INSERT INTO UsersInfo (firstName, lastName, email, _password, _role, phone)
VALUES
('Admin', 'admin', 'admin@email.com', 'Admin1234', 'admin', 01234567891),
('Akbar', 'Rashid', 'akbar.r@mail.com', 'Temp1234', 'manager', 01234567892),
('Noman','Sheikh','noman.s@mail.com','Noman3guide','guide', 01234567893),
('Ali','Ahmed','ali.a@mail.com','Ali4guide','guide', 01234567894);

SELECT * FROM UsersInfo;

-- Insert Categories
INSERT INTO CategoryInfo (categoryName)
VALUES
('Beach'),
('Adventure'),
('Hill Station'),
('Cultural');

-- Insert Destinations
INSERT INTO DestinationInfo (destinationName, country)
VALUES
('Cox''s Bazar', 'Bangladesh'),
('Sundarbans, Khulna', 'Bangladesh'),
('Darjeeling, West Bengal', 'India'),
('Bali', 'Indonesia'),
('Kyoto', 'Japan');

-- Insert Tours
INSERT INTO TourInfo (CategoryID, DestinationID, ManagerID, packageName, price, duration, availableSeats, itinerary)
VALUES
((SELECT CategoryID FROM CategoryInfo WHERE categoryName = 'Beach'),
 (SELECT DestinationID FROM DestinationInfo WHERE destinationName = 'Cox''s Bazar'),
 (SELECT UserID FROM UsersInfo WHERE email = 'akbar.r@mail.com'),
 'Cox''s Bazar Beach Escape', 120.00, 3, 30,
 'Day 1: Arrival and sunset at Laboni Beach. Day 2: Inani Beach and Himchari. Day 3: Local market and return.'),

((SELECT CategoryID FROM CategoryInfo WHERE categoryName = 'Adventure'),
 (SELECT DestinationID FROM DestinationInfo WHERE destinationName = 'Sundarbans, Khulna'),
 (SELECT UserID FROM UsersInfo WHERE email = 'akbar.r@mail.com'),
 'Sundarbans Wildlife Adventure', 180.00, 4, 20,
 'Day 1: Boat departure from Khulna. Day 2: Karamjal and mangrove creeks. Day 3: Kotka and Hiron Point. Day 4: Return.'),

((SELECT CategoryID FROM CategoryInfo WHERE categoryName = 'Hill Station'),
 (SELECT DestinationID FROM DestinationInfo WHERE destinationName = 'Darjeeling, West Bengal'),
 (SELECT UserID FROM UsersInfo WHERE email = 'akbar.r@mail.com'),
 'Darjeeling Tea Hills Retreat', 450.00, 5, 15,
 'Day 1: Arrival. Day 2: Tiger Hill sunrise. Day 3: Tea estate visit and toy train. Day 4: Peace Pagoda and Mall Road. Day 5: Departure.'),

((SELECT CategoryID FROM CategoryInfo WHERE categoryName = 'Beach'),
 (SELECT DestinationID FROM DestinationInfo WHERE destinationName = 'Bali'),
 (SELECT UserID FROM UsersInfo WHERE email = 'akbar.r@mail.com'),
 'Bali Island Getaway', 900.00, 6, 12,
 'Day 1: Arrival in Seminyak. Day 2: Ubud temples and rice terraces. Day 3: Nusa Penida day trip. Day 4: Uluwatu temple at sunset. Day 5: Free day. Day 6: Departure.'),

((SELECT CategoryID FROM CategoryInfo WHERE categoryName = 'Cultural'),
 (SELECT DestinationID FROM DestinationInfo WHERE destinationName = 'Kyoto'),
 (SELECT UserID FROM UsersInfo WHERE email = 'akbar.r@mail.com'),
 'Kyoto Cultural Journey', 1400.00, 7, 10,
 'Day 1: Arrival. Day 2: Fushimi Inari and Gion. Day 3: Kinkaku-ji and Arashiyama bamboo grove. Day 4: Nara day trip. Day 5: Tea ceremony. Day 6: Free day. Day 7: Departure.');

-- Check with readable names
SELECT t.TourID, t.packageName, c.categoryName, d.destinationName, d.country, t.price, u.firstName AS manager
FROM TourInfo t
JOIN CategoryInfo c ON t.CategoryID = c.CategoryID
JOIN DestinationInfo d ON t.DestinationID = d.DestinationID
LEFT JOIN UsersInfo u ON t.ManagerID = u.UserID;