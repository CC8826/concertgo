-- =============================================
-- ConcertGo Database Script
-- IMS560 Group Project
-- =============================================

CREATE DATABASE IF NOT EXISTS concertgo_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE concertgo_db;

-- -----------------------------------------------
-- TABLE: users
-- -----------------------------------------------
CREATE TABLE users (
  user_id    INT AUTO_INCREMENT PRIMARY KEY,
  full_name  VARCHAR(100)  NOT NULL,
  email      VARCHAR(150)  NOT NULL UNIQUE,
  password   VARCHAR(255)  NOT NULL,
  role       ENUM('admin','customer') NOT NULL DEFAULT 'customer',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------
-- TABLE: concerts
-- -----------------------------------------------
CREATE TABLE concerts (
  concert_id  INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(200) NOT NULL,
  artist      VARCHAR(150) NOT NULL,
  venue_name  VARCHAR(150) NOT NULL,
  venue_city  VARCHAR(100) NOT NULL,
  event_date  DATE         NOT NULL,
  event_time  TIME         NOT NULL,
  poster_img  VARCHAR(255) DEFAULT NULL,
  status      ENUM('upcoming','completed','cancelled') DEFAULT 'upcoming',
  created_by  INT NOT NULL,
  FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE RESTRICT,
  INDEX idx_concerts_status     (status),
  INDEX idx_concerts_event_date (event_date),
  INDEX idx_concerts_artist     (artist)
) ENGINE=InnoDB;

-- -----------------------------------------------
-- TABLE: ticket_categories
-- -----------------------------------------------
CREATE TABLE ticket_categories (
  category_id     INT AUTO_INCREMENT PRIMARY KEY,
  concert_id      INT           NOT NULL,
  category_name   VARCHAR(50)   NOT NULL,
  price           DECIMAL(10,2) NOT NULL,
  total_seats     INT           NOT NULL,
  available_seats INT           NOT NULL,
  FOREIGN KEY (concert_id) REFERENCES concerts(concert_id) ON DELETE CASCADE,
  INDEX idx_tc_concert_id (concert_id)
) ENGINE=InnoDB;

-- -----------------------------------------------
-- TABLE: bookings
-- -----------------------------------------------
CREATE TABLE bookings (
  booking_id     INT AUTO_INCREMENT PRIMARY KEY,
  user_id        INT           NOT NULL,
  category_id    INT           NOT NULL,
  quantity       INT           NOT NULL,
  total_price    DECIMAL(10,2) NOT NULL,
  payment_method VARCHAR(50)   NOT NULL,
  booking_status ENUM('confirmed','cancelled') DEFAULT 'confirmed',
  booked_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id)     REFERENCES users(user_id)            ON DELETE RESTRICT,
  FOREIGN KEY (category_id) REFERENCES ticket_categories(category_id) ON DELETE RESTRICT,
  INDEX idx_bookings_user_id     (user_id),
  INDEX idx_bookings_category_id (category_id)
) ENGINE=InnoDB;

-- =============================================
-- SAMPLE DATA
-- =============================================

-- Demo password for every account: password (stored as a bcrypt hash)
INSERT INTO users (full_name, email, password, role) VALUES
('Admin ConcertGo',   'admin@concertgo.my',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Ahmad Raiyan Iman', 'raiyan@example.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer'),
('Mei Ling Tan',      'meiling@example.com',      '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer'),
('Arjun Kumar',       'arjun@example.com',      '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer');

-- Concert dates are set from the day you import, so the samples never look out of date
INSERT INTO concerts (title, artist, venue_name, venue_city, event_date, event_time, status, created_by) VALUES
('The Eras Tour Malaysia',      'Taylor Swift',      'Stadium Nasional Bukit Jalil', 'Kuala Lumpur', CURDATE() + INTERVAL 75 DAY, '20:00:00', 'upcoming',   1),
('Music of the Spheres',        'Coldplay',          'Stadium Shah Alam',            'Shah Alam',    CURDATE() + INTERVAL 96 DAY, '19:30:00', 'upcoming',   1),
('World Tour',             'Bruno Mars',        'Axiata Arena',                 'Kuala Lumpur', CURDATE() + INTERVAL 144 DAY, '21:00:00', 'upcoming',   1),
('One Night Only',              'Yuna',              'Dewan Filharmonik Petronas',   'Kuala Lumpur', CURDATE() + INTERVAL 40 DAY, '20:00:00', 'upcoming',   1),
('Neon Future Live',            'Steve Aoki',        'TREC KL',                      'Kuala Lumpur', CURDATE() - INTERVAL 18 DAY, '22:00:00', 'completed',  1),
('MTV World Stage',             'Various Artists',   'Surf Beach Sunway Lagoon',     'Petaling Jaya', CURDATE() + INTERVAL 183 DAY, '18:00:00', 'upcoming',  1);

INSERT INTO ticket_categories (concert_id, category_name, price, total_seats, available_seats) VALUES
-- Taylor Swift
(1, 'VVIP', 1500.00, 200,  185),
(1, 'VIP',  800.00,  500,  467),
(1, 'CAT1', 550.00,  1000, 821),
(1, 'CAT2', 350.00,  2000, 1654),
(1, 'GA',   199.00,  3000, 2200),
-- Coldplay
(2, 'VVIP', 1200.00, 150,  150),
(2, 'VIP',  650.00,  400,  372),
(2, 'CAT1', 450.00,  800,  643),
(2, 'GA',   180.00,  2500, 1900),
-- Bruno Mars
(3, 'VVIP', 1300.00, 200,  200),
(3, 'VIP',  700.00,  500,  500),
(3, 'CAT1', 480.00,  1000, 1000),
(3, 'GA',   220.00,  3000, 3000),
-- Yuna
(4, 'VIP',  350.00,  100,  82),
(4, 'CAT1', 200.00,  300,  251),
(4, 'GA',   120.00,  500,  388),
-- Steve Aoki (completed)
(5, 'VIP',  400.00,  300,  0),
(5, 'GA',   150.00,  1000, 0),
-- MTV World Stage
(6, 'VVIP', 900.00,  250,  250),
(6, 'VIP',  500.00,  600,  600),
(6, 'GA',   160.00,  4000, 4000);

INSERT INTO bookings (user_id, category_id, quantity, total_price, payment_method, booking_status) VALUES
(2, 2,  2, 1600.00, 'Online Banking', 'confirmed'),
(2, 5,  3,  597.00, 'Credit Card',    'confirmed'),
(3, 7,  1,  650.00, 'Online Banking', 'confirmed'),
(3, 9,  2,  360.00, 'Debit Card',     'cancelled'),
(4, 14, 2,  700.00, 'Online Banking', 'confirmed'),
(2, 17, 2,  800.00, 'Credit Card',    'confirmed');
