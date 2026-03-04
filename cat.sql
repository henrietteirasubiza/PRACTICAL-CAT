-- NAME:iradukunda pauline | REG NO:25/32996 | ROLE: 

CREATE DATABASE IF NOT EXISTS cat;

USE cat;

CREATE TABLE IF NOT EXISTS requests (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    client     VARCHAR(100),
    service    VARCHAR(100),
    quantity   INT,
    price      DECIMAL(10,2),
    total      DECIMAL(10,2),
    
);
