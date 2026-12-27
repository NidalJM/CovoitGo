USE covoitgo;
SET NAMES utf8mb4;

INSERT INTO users (full_name, email, phone_number, password) VALUES
('Youssef Alami', 'youssef@covoitgo.ma', '0611223344', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Salma Benali', 'salma@covoitgo.ma', '0622334455', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Amine Tazi', 'amine@covoitgo.ma', '0633445566', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Kenza Idrissi', 'kenza@covoitgo.ma', '0644556677', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Omar Chraibi', 'omar@covoitgo.ma', '0655667788', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO trips (driver_id, departure_city, arrival_city, trip_date, trip_hour, price, available_seats) VALUES
(1, 'Safi', 'Marrakech', '2026-12-20', '08:00:00', 80.00, 3),
(2, 'Casablanca', 'Rabat', '2026-12-22', '09:30:00', 50.00, 4),
(1, 'Safi', 'Casablanca', '2026-12-28', '07:00:00', 120.00, 3),
(3, 'Marrakech', 'Agadir', '2026-12-29', '14:00:00', 100.00, 2),
(2, 'Rabat', 'Tanger', '2026-12-30', '10:00:00', 110.00, 3),
(4, 'Fes', 'Meknes', '2027-01-05', '16:30:00', 40.00, 4);

INSERT INTO reservations (trip_id, passenger_id, seats_reserved, status) VALUES
(1, 2, 1, 'completed'),
(1, 3, 2, 'completed'),
(2, 4, 1, 'completed'),
(3, 5, 1, 'confirmed'),
(3, 4, 1, 'pending'),
(4, 1, 1, 'confirmed'),
(5, 3, 1, 'cancelled'),
(6, 5, 2, 'pending');

INSERT INTO reviews (trip_id, author_id, comment) VALUES
(1, 2,  'Trajet très agréable et conducteur ponctuel !'),
(1, 3,  'Bonne conduite, voiture confortable.'),
(2, 4,  'Super expérience, je recommande Salma sans hésiter.');