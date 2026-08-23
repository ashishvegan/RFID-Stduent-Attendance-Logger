-- Create database
CREATE DATABASE rfid_project;
USE rfid_project;

-- Table: admin
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hashid VARCHAR(32) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(100) NOT NULL
);

-- Insert default admin record
INSERT INTO admin (hashid, name, email, password) VALUES
(MD5(RAND()), 'Ashish Vegan', 'ashishveganwork@gmail.com', SHA1('12345'));

-- Table: students
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hashid VARCHAR(32) UNIQUE NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    roll_no VARCHAR(50) UNIQUE NOT NULL,
    rfid_tag VARCHAR(50) UNIQUE NOT NULL
);

-- Table: attendance
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hashid VARCHAR(32) UNIQUE NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    roll_no VARCHAR(50) NOT NULL,
    in_time VARCHAR(20),
    out_time VARCHAR(20),
    date VARCHAR(20)
);
