CREATE DATABASE IF NOT EXISTS Madmin;
USE Madmin;

CREATE TABLE admins(
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50),
 password VARCHAR(50),
 area VARCHAR(50)
);

INSERT INTO admins(username,password,area) VALUES('MainAdmin','admin123','Colombo');
