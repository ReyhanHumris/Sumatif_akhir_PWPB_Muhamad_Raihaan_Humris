-- Database table for Trip Guide accounts
-- Run this after main database setup

USE exploresikka_db;

-- Table for trip guide accounts
CREATE TABLE IF NOT EXISTS guides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    specialization VARCHAR(200),
    experience_years INT DEFAULT 0,
    bio TEXT,
    status ENUM('active', 'inactive', 'pending') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Link guides to trip_guides (many-to-many relationship)
CREATE TABLE IF NOT EXISTS guide_trips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    guide_id INT NOT NULL,
    trip_guide_id INT NOT NULL,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (guide_id) REFERENCES guides(id) ON DELETE CASCADE,
    FOREIGN KEY (trip_guide_id) REFERENCES trip_guides(id) ON DELETE CASCADE,
    UNIQUE KEY unique_guide_trip (guide_id, trip_guide_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample trip guide account (password: guide123)
INSERT INTO guides (name, email, password, phone, specialization, experience_years, bio, status) VALUES 
('Nia - Guide Budaya', 'guide@exploresikka.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+6281234567890', 'Budaya & Tenun Ikat', 5, 'Guide berpengalaman dengan fokus pada budaya lokal Sikka dan workshop tenun ikat.', 'active'),
('Andre - Guide Diving', 'andre@exploresikka.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+6281234567891', 'Diving & Snorkeling', 8, 'Pemandu diving profesional dengan sertifikasi PADI, spesialisasi di spot diving Flores.', 'active')
ON DUPLICATE KEY UPDATE email=email;

-- Note: Password hash di atas adalah untuk 'guide123'
-- Untuk generate password baru, gunakan: password_hash('password', PASSWORD_DEFAULT)





