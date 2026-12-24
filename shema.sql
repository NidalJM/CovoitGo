CREATE DATABASE IF NOT EXISTS covoitgo;
USE covoitgo;

DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS trips;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS reviews;

CREATE TABLE users(
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone_number VARCHAR(20) NOT NULL,
    password VARCHAR(100) NOT NULL
);

CREATE TABLE trips(
    id INT PRIMARY KEY AUTO_INCREMENT,
    driver_id INT NOT NULL,
    departure_city VARCHAR(50) NOT NULL,
    arrival_city VARCHAR(50) NOT NULL,
    trip_hour TIME NOT NULL,
    trip_date DATE NOT NULL,
    price DECIMAL(8,2) NOT NULL CHECK ( price>0 ),
    available_seats INT NOT NULL CHECK ( available_seats>0 ),
    FOREIGN KEY (driver_id) REFERENCES users(id)
);

CREATE TABLE reservations(
    id INT PRIMARY KEY AUTO_INCREMENT,
    trip_id INT NOT NULL ,
    passenger_id INT NOT NULL ,
    seats_reserved INT NOT NULL CHECK ( seats_reserved>0 ),
    status ENUM('pending','finished','completed','cancelled',) DEFAULT 'pending',
    FOREIGN KEY (trip_id) REFERENCES trips(id),
    FOREIGN KEY (passenger_id) REFERENCES users(id)
);

CREATE TABLE reviews(
    id INT PRIMARY KEY AUTO_INCREMENT,
    trip_id INT NOT NULL,
    author_id INT NOT NULL ,
    comment TEXT,
    FOREIGN KEY (trip_id) REFERENCES trips(id),
    FOREIGN KEY (author_id) REFERENCES users(id)
);