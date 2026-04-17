CREATE DATABASE jobportal;

USE jobportal;

CREATE TABLE users (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
email VARCHAR(100),
password VARCHAR(100),
role VARCHAR(20)
);

CREATE TABLE jobs (
id INT AUTO_INCREMENT PRIMARY KEY,
company VARCHAR(100),
title VARCHAR(100),
location VARCHAR(100),
salary VARCHAR(50),
description TEXT
);

CREATE TABLE applications (
id INT AUTO_INCREMENT PRIMARY KEY,
user_email VARCHAR(100),
job_id INT,
resume VARCHAR(255)
);