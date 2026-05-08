-- =========================================================
-- Real Estate Agency Portal Starter SQL
-- Spring 2026
-- =========================================================

CREATE DATABASE IF NOT EXISTS real_estate_portal_db;
USE real_estate_portal_db;

DROP TABLE IF EXISTS Users;

CREATE TABLE Users (
    userId INT NOT NULL UNIQUE AUTO_INCREMENT,
    userName VARCHAR(50) NOT NULL UNIQUE,
    contactInfo VARCHAR(200),
    passwordHash VARCHAR(255) NOT NULL,
    userType ENUM('agent', 'buyer', 'renter') NOT NULL,
    PRIMARY KEY (userId)
);
CREATE TABLE Properties (
    propertyId INT NOT NULL UNIQUE AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    propertyType VARCHAR(50) NOT NULL,
    address VARCHAR(200) NOT NULL,
    city VARCHAR(100) NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    status ENUM('available', 'sold', 'rented') NOT NULL DEFAULT 'available',
    agentId INT NOT NULL,
    PRIMARY KEY (propertyId),
    FOREIGN KEY (agentId) REFERENCES Users(userId)
);
CREATE TABLE Inquiries (
    inquiryId INT NOT NULL UNIQUE AUTO_INCREMENT,
    userId INT NOT NULL,
    propertyId INT NOT NULL,
    message VARCHAR(255) NOT NULL,
    inquiryDate DATETIME NOT NULL,
    PRIMARY KEY (inquiryId),
    FOREIGN KEY (userId) REFERENCES Users(userId),
    FOREIGN KEY (propertyId) REFERENCES Properties(propertyId)
);  
CREATE TABLE Transactions(
    transactionId INT NOT NULL UNIQUE AUTO_INCREMENT,
    propertyId INT NOT NULL,
    userId INT NOT NULL,
    transactionType ENUM('sale','rental') NOT NULL,
    transactionDate DATETIME NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    PRIMARY KEY (transactionId),
    FOREIGN KEY (propertyId) REFERENCES Properties(propertyId),
    FOREIGN KEY (userId) REFERENCES Users(userId)
);
CREATE TABLE Favorites (
    favoriteId INT NOT NULL UNIQUE AUTO_INCREMENT,
    userId INT NOT NULL,
    propertyId INT NOT NULL,
    savedDate DATETIME NOT NULL,
    PRIMARY KEY (favoriteId),
    FOREIGN KEY (userId) REFERENCES Users(userId),
    FOREIGN KEY (propertyId) REFERENCES Properties(propertyId)
);  


-- ---------------------------------------------------------
-- Sample Data
-- NOTE: Password hashes below are placeholders.
-- ---------------------------------------------------------


INSERT INTO Users (userName, contactInfo, passwordHash, userType) VALUES
('The_Ghoul', 'Hollywood Cemetery', '$2y$10$examplehash0000000000000000000000000000000000000', 'buyer'),
('Lucy_MacLean', 'Vault 33', '$2y$10$examplehash0000000000000000000000000000000000001', 'renter'),
('Dogmeat', 'Red Rocket Truck Stop', '$2y$10$examplehash0000000000000000000000000000000000002', 'buyer');

INSERT INTO Properties (title, propertyType, address, city, price, status, agentId) VALUES
('Luxury Vault Suite', 'Bunker', 'Sector 1, Vault 88', 'Quincy Querry', 50000.00, 'available', 1),
('Red Rocket Station', 'Commercial/Residential', 'Route 111', 'Concord', 12500.00, 'available', 2),
('Tenpenny Tower Penthouse', 'Apartment', 'Top Floor', 'Capital Wasteland', 150000.00, 'available', 1);

INSERT INTO Inquiries (userId, propertyId, message, inquiryDate) VALUES
(2, 1, 'Does the water chip work? Asking for a friend.', '2026-05-01 10:00:00'),
(1, 3, 'Does this place allow ghouls, or am I going to have to shoot my way in?', '2026-05-02 14:30:00'),
(2, 2, 'Is there enough space for a Power Armor station?', '2026-05-02 16:15:00');

INSERT INTO Transactions (propertyId, userId, transactionType, transactionDate, amount) VALUES
(3, 3, 'sale', '2025-03-20 09:00:00', 500.00),
(1, 2, 'rental', '2026-05-02 18:00:00', 2500.00),
(2, 1, 'rental', '2026-10-03 18:00:00', 2500.00);


INSERT INTO Favorites (userId, propertyId, savedDate) VALUES
(2, 3, '2026-05-01 11:00:00'),
(3, 1, '2026-05-02 08:00:00'),
(1, 2, '2026-05-02 12:00:00');