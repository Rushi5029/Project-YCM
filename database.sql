-- Login and Register
CREATE DATABASE user_auth;
use user_auth;
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    -- encrypted password
    plain_password VARCHAR(255) NOT NULL -- plain password
);
select *
from users;
ALTER TABLE users
ADD COLUMN plain_password VARCHAR(255)
AFTER password;
ALTER TABLE users AUTO_INCREMENT = 1;
DELETE FROM users
where username = 'Rushikesh Honmane';
drop table users;






--Generate Your Bus Pass
-- Create database
CREATE DATABASE bus_transport;
-- Use the database
USE bus_transport;
-- Create table for bus passes
CREATE TABLE bus_passes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    student_id VARCHAR(50) NOT NULL UNIQUE,
    route VARCHAR(100) NOT NULL,
    bus_number VARCHAR(50) NOT NULL,
    stop VARCHAR(100) NOT NULL,
    valid_till DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO bus_passes (
        student_name,
        student_id,
        route,
        bus_number,
        stop,
        valid_till
    )
VALUES (
        'Rushikesh Honmane',
        'YTC001',
        'Route A',
        'BUS-12',
        'College Gate',
        '2025-12-31'
    );
SELECT *
FROM bus_passes;