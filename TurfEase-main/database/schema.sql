-- TurfEase Database Schema
-- Run this in phpMyAdmin or MySQL CLI

CREATE DATABASE IF NOT EXISTS turfease;
USE turfease;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15),
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    membership_tier ENUM('standard', 'gold') DEFAULT 'standard',
    membership_expiry DATE DEFAULT NULL,
    loyalty_points INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Turfs table
CREATE TABLE turfs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(255) NOT NULL,
    sport_type VARCHAR(50) NOT NULL,
    price_per_hour DECIMAL(10, 2) NOT NULL,
    description TEXT,
    image_url VARCHAR(255),
    rating DECIMAL(2, 1) DEFAULT 0,
    total_reviews INT DEFAULT 0,
    amenities JSON,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Time slots table
CREATE TABLE time_slots (
    id INT PRIMARY KEY AUTO_INCREMENT,
    turf_id INT NOT NULL,
    slot_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    is_booked BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (turf_id) REFERENCES turfs(id) ON DELETE CASCADE,
    UNIQUE KEY unique_slot (turf_id, slot_date, start_time)
);

-- Bookings table
CREATE TABLE bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    turf_id INT NOT NULL,
    slot_id INT NOT NULL,
    booking_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    payment_status ENUM('pending', 'paid', 'refunded') DEFAULT 'pending',
    payment_method VARCHAR(50),
    transaction_id VARCHAR(100),
    cancellation_reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (turf_id) REFERENCES turfs(id) ON DELETE CASCADE,
    FOREIGN KEY (slot_id) REFERENCES time_slots(id) ON DELETE CASCADE
);

-- Tournaments table
CREATE TABLE tournaments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    sport_type VARCHAR(50) NOT NULL,
    location VARCHAR(255) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    entry_fee DECIMAL(10, 2) NOT NULL,
    prize_pool DECIMAL(10, 2) NOT NULL,
    max_teams INT NOT NULL,
    registered_teams INT DEFAULT 0,
    description TEXT,
    rules TEXT,
    status ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tournament registrations table
CREATE TABLE tournament_registrations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tournament_id INT NOT NULL,
    user_id INT NOT NULL,
    team_name VARCHAR(100) NOT NULL,
    team_members JSON,
    payment_status ENUM('pending', 'approved', 'paid', 'refunded') DEFAULT 'pending',
    status ENUM('registered', 'cancelled') DEFAULT 'registered',
    cancellation_reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tournament_id) REFERENCES tournaments(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Equipment table
CREATE TABLE equipment (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    buy_price DECIMAL(10, 2),
    rent_price_per_day DECIMAL(10, 2),
    is_rentable BOOLEAN DEFAULT TRUE,
    is_buyable BOOLEAN DEFAULT TRUE,
    stock_quantity INT DEFAULT 0,
    description TEXT,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Equipment orders table
CREATE TABLE equipment_orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    equipment_id INT NOT NULL,
    order_type ENUM('buy', 'rent') NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    rent_start_date DATE,
    rent_end_date DATE,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'shipped', 'delivered', 'returned', 'cancelled') DEFAULT 'pending',
    payment_status ENUM('pending', 'paid', 'refunded') DEFAULT 'pending',
    cancellation_reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (equipment_id) REFERENCES equipment(id) ON DELETE CASCADE
);

-- Reviews table
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    turf_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    booking_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (turf_id) REFERENCES turfs(id) ON DELETE CASCADE
);

-- Insert sample data

-- Admin user (password: admin123)
INSERT INTO users (name, email, phone, password, role) VALUES
('Admin', 'admin@turfease.com', '9876543210', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Sample turfs
INSERT INTO turfs (name, location, sport_type, price_per_hour, description, image_url, rating, total_reviews, amenities) VALUES
('Green Field Arena', 'Koregaon Park, Pune', 'football', 1200.00, 'Premium 5-a-side football turf with floodlights', 'images/turf-football.jpg', 4.8, 124, '["Floodlights", "Parking", "Changing Room", "Drinking Water"]'),
('Cricket Zone', 'Kothrud, Pune', 'cricket', 1500.00, 'Professional cricket nets with bowling machine', 'images/turf-cricket.jpg', 4.6, 89, '["Bowling Machine", "Practice Nets", "Coaching Available", "Equipment Rental"]'),
('Shuttle Court', 'Baner, Pune', 'badminton', 800.00, 'Indoor badminton courts with wooden flooring', 'images/turf-badminton.jpg', 4.9, 156, '["Indoor", "Wooden Floor", "AC", "Racket Rental"]'),
('Sports Hub', 'Viman Nagar, Pune', 'multi', 1000.00, 'Multi-sport arena for football and cricket', 'images/turf-multi.jpg', 4.7, 98, '["Multi-sport", "Floodlights", "Cafeteria", "First Aid"]'),
('Smash Arena', 'Wakad, Pune', 'badminton', 750.00, 'Professional synthetic badminton courts with excellent lighting.', 'images/turf-badminton-wakad.jpg', 4.5, 45, '["Synthetic Court", "Parking", "Water", "Changing Room"]'),
('Goal Kick Turf', 'Hinjewadi, Pune', 'football', 1100.00, 'FIFA quality artificial grass suitable for 6v6 matches.', 'images/turf-football-hinjewadi.jpg', 4.7, 210, '["Floodlights", "Cafeteria", "Parking", "Showers"]'),
('Legends Cricket Ground', 'Magarpatta City, Pune', 'cricket', 1800.00, 'Large cricket ground with natural grass and pavilion.', 'images/turf-cricket-magarpatta.jpg', 4.8, 150, '["Pavilion", "Natural Grass", "Canteen", "Umpire Available"]'),
('Champions Court', 'Aundh, Pune', 'multi', 950.00, 'Versatile court for Basketball, Tennis, and Futsal.', 'images/turf-multi-aundh.jpg', 4.6, 78, '["Multi-purpose", "Floodlights", "Equipment Rental", "Parking"]'),
('Eagle Golf Club', 'Kharadi, Pune', 'golf', 2000.00, 'Premium 18-hole mini golf course with scenic views.', 'images/turf-golf.jpg', 4.9, 32, '["Golf Carts", "Caddies", "Equipment Rental", "Club House"]');

-- Sample tournaments
INSERT INTO tournaments (name, sport_type, location, start_date, end_date, entry_fee, prize_pool, max_teams, registered_teams, description) VALUES
('Pune Premier League', 'football', 'Shivaji Park, Pune', '2026-03-15', '2026-03-20', 2500.00, 50000.00, 16, 12, '5-a-side football tournament'),
('Cricket Champions Cup', 'cricket', 'Deccan Gymkhana, Pune', '2026-03-22', '2026-03-28', 3500.00, 75000.00, 12, 8, 'T20 format cricket tournament'),
('Badminton Masters', 'badminton', 'Balewadi Stadium, Pune', '2026-04-05', '2026-04-07', 1500.00, 25000.00, 32, 24, 'Singles and doubles badminton tournament');

-- Sample equipment
INSERT INTO equipment (name, category, buy_price, rent_price_per_day, stock_quantity, description, image_url) VALUES
('Nike Football', 'football', 2499.00, 150.00, 20, 'Official match ball', 'images/equipment/football.jpg'),
('Cricket Bat - SS Ton', 'cricket', 8999.00, 300.00, 10, 'English willow bat', 'images/equipment/bat.jpg'),
('Yonex Badminton Racket', 'badminton', 3499.00, 100.00, 15, 'Professional grade racket', 'images/equipment/racket.jpg'),
('Football Shoes - Adidas', 'football', 5999.00, 200.00, 12, 'Turf football shoes', 'images/equipment/shoes.jpg'),
('Cricket Kit Bag', 'cricket', 2999.00, 150.00, 8, 'Large kit bag with wheels', 'images/equipment/kitbag.jpg'),
('Shuttlecock Pack (6)', 'badminton', 599.00, NULL, 50, 'Feather shuttlecocks', 'images/equipment/shuttle.jpg'),
('Pro Golf Set', 'golf', 15000.00, 500.00, 5, 'Complete set of golf clubs with bag.', 'images/equipment/golf-set.jpg');
