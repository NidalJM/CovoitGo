USE covoitgo;

SELECT trips.id , trips.driver_id , trips.departure_city , trips.arrival_city , trips.trip_hour , trips.trip_date , trips.price, users.full_name
FROM trips
INNER JOIN users
 ON trips.driver_id = users.id
ORDER BY trips.trip_date ASC, trips.trip_hour ASC;

SELECT users.id, users.full_name, COUNT(trips.id) AS total_trips
FROM users
LEFT JOIN trips ON users.id =  trips.driver_id
GROUP BY users.id, users.full_name
ORDER BY total_trips ASC;

SELECT t.id, t.departure_city, t.arrival_city, t.available_seats,
       COALESCE(SUM(CASE WHEN r.status != 'cancelled' THEN r.seats_reserved ELSE 0 END), 0) AS booked_seats
FROM trips t
LEFT JOIN reservations r ON t.id = r.trip_id
GROUP BY t.id, t.departure_city, t.arrival_city, t.available_seats;

SELECT r.id, u.full_name AS passenger_name, t.departure_city, t.arrival_city, r.seats_reserved, r.status
FROM reservations r
INNER JOIN users u ON r.passenger_id = u.id
INNER JOIN trips t ON r.trip_id = t.id
ORDER BY r.id DESC;

SELECT rv.id, u.full_name AS author_name, t.departure_city, t.arrival_city, rv.comment
FROM reviews rv
INNER JOIN users u ON rv.author_id = u.id
INNER JOIN trips t ON rv.trip_id = t.id;

SELECT * FROM trips
WHERE departure_city LIKE '%Safi%' AND arrival_city LIKE '%Casablanca%'
ORDER BY price ASC;

UPDATE trips
SET price = 90.00
WHERE id = 1;


DELETE FROM reviews
WHERE id = 3;