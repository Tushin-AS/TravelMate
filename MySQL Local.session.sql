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