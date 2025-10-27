CREATE DATABASE flight_booking_db;
USE flight_booking_db;


CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','customer') DEFAULT 'customer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE airlines (
  airline_id INT AUTO_INCREMENT PRIMARY KEY,
  airline_name VARCHAR(100) NOT NULL,
  airline_code VARCHAR(10) NOT NULL UNIQUE,
  airline_img VARCHAR(255),
  contact_info VARCHAR(150),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE destinations (
  destination_id INT AUTO_INCREMENT PRIMARY KEY,
  city VARCHAR(100) NOT NULL,
  country VARCHAR(100) NOT NULL,
  airport_code VARCHAR(10),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE flights (
  flight_id INT AUTO_INCREMENT PRIMARY KEY,
  airline_id INT NOT NULL,
  flight_number VARCHAR(50) NOT NULL,
  departure_city_id INT,
  arrival_city_id INT,
  departure_time DATETIME NOT NULL,
  arrival_time DATETIME NOT NULL,
  price DECIMAL(10,2) NOT NULL CHECK (price > 0),
  total_seats INT NOT NULL CHECK (total_seats > 0),
  available_seats INT NOT NULL CHECK (available_seats >= 0),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (airline_id) REFERENCES airlines(airline_id) ON DELETE CASCADE,
  FOREIGN KEY (departure_city_id) REFERENCES destinations(destination_id) ON DELETE SET NULL,
  FOREIGN KEY (arrival_city_id) REFERENCES destinations(destination_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE bookings (
  booking_id INT AUTO_INCREMENT PRIMARY KEY,
  booking_reference VARCHAR(20) UNIQUE,
  user_id INT NOT NULL,
  flight_id INT NOT NULL,
  booking_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  seats_booked INT NOT NULL CHECK (seats_booked > 0),
  status ENUM('booked','cancelled') DEFAULT 'booked',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (flight_id) REFERENCES flights(flight_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE payments (
  payment_id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT NOT NULL,
  user_id INT NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  payment_method ENUM('credit_card','debit_card','cash') NOT NULL,
  payment_status ENUM('pending','completed','failed') DEFAULT 'pending',
  payment_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE reviews (
  review_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  flight_id INT NOT NULL,
  rating INT CHECK (rating BETWEEN 1 AND 5),
  comment TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (flight_id) REFERENCES flights(flight_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE notifications (
  notification_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  message TEXT NOT NULL,
  is_read BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO airlines (airline_name, airline_code,  airline_img, contact_info)
VALUES
('Pakistan International Airlines', 'PIA', 'PIA.jpeg', '021-111-786-786'),
('AirBlue', 'ABQ', 'AirBlue.jpeg', '021-123-4567');


INSERT INTO destinations (city, country, airport_code)
VALUES
('Karachi', 'Pakistan', 'KHI'),
('Lahore', 'Pakistan', 'LHE'),
('Islamabad', 'Pakistan', 'ISB');



INSERT INTO flights (
  airline_id, flight_number, departure_city_id, arrival_city_id,
  departure_time, arrival_time, price, total_seats, available_seats
)
VALUES
(1, 'PK301', 1, 2, '2025-10-30 08:00:00', '2025-10-30 09:30:00', 18000.00, 150, 140),
(2, 'AB102', 1, 3, '2025-10-30 10:00:00', '2025-10-30 11:45:00', 20000.00, 120, 115);


INSERT INTO bookings (
  booking_reference, user_id, flight_id, booking_date, seats_booked, status
)
VALUES
('BK20251027A01', 2, 1, NOW(), 2, 'booked');


INSERT INTO payments (
  booking_id, user_id, amount, payment_method, payment_status
)
VALUES
(1, 2, 36000.00, 'credit_card', 'completed');



INSERT INTO reviews (user_id, flight_id, rating, comment)
VALUES
(2, 1, 5, 'Smooth flight and friendly staff!'),
(2, 2, 4, 'On time and clean aircraft.');


INSERT INTO notifications (user_id, message)
VALUES
(2, 'Your booking BK20251027A01 from Karachi to Lahore is confirmed.'),
(2, 'Payment of PKR 36,000 received successfully.');
