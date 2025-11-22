-- mysql -u root -p < databaseSetup.sql to run --
DROP DATABASE IF EXISTS usedCarDealer;
CREATE DATABASE usedCarDealer;
USE usedCarDealer;

-- roles TODO to be clarified--
CREATE TABLE roles (
    roleId INT PRIMARY KEY AUTO_INCREMENT,
    roleName VARCHAR(50) UNIQUE NOT NULL,
    status ENUM('active', 'suspended') DEFAULT 'active'
);


-- for users -- 
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(100) NOT NULL,
    status ENUM('active', 'suspended') DEFAULT 'active'
);

-- for user profiles --
CREATE TABLE userProfiles (
    userId INT PRIMARY KEY,
    firstName VARCHAR(100) NOT NULL,
    lastName VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phoneNumber VARCHAR(20),
    address VARCHAR(255),
    FOREIGN KEY (userId) REFERENCES users(id) ON DELETE CASCADE
);

-- for cars --
CREATE TABLE cars (
    id INT AUTO_INCREMENT PRIMARY KEY,    
    agentId INT NOT NULL,                
    sellerId INT NOT NULL,               
    title VARCHAR(255) NOT NULL,          
    description VARCHAR(2000),            
    make VARCHAR(100) NOT NULL,           
    model VARCHAR(100) NOT NULL,          
    year INT NOT NULL,                    
    price DECIMAL(10, 2) NOT NULL,        
    image VARCHAR(255),                   
    mileage INT,                          
    color VARCHAR(50),                    
    vehicleType VARCHAR(50) DEFAULT 'sedan',  
    sold BOOLEAN DEFAULT FALSE,           
    viewCount INT DEFAULT 0,             
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,  
    FOREIGN KEY (agentId) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (sellerId) REFERENCES users(id) ON DELETE CASCADE
);

-- Favorite car lists (shortlist)
CREATE TABLE favoriteCarLists (
    buyerId INT NOT NULL,
    carListingId INT NOT NULL,
    addedAt TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (buyerId, carListingId),
    FOREIGN KEY (buyerId) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (carListingId) REFERENCES cars(id) ON DELETE CASCADE
);

-- Reviews
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    authorId INT NOT NULL,
    agentId INT NOT NULL,
    score TINYINT NOT NULL CHECK (score BETWEEN 1 AND 5),
    content TEXT,
    timestamp TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (authorId) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (agentId) REFERENCES users(id) ON DELETE CASCADE
);