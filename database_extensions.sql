-- Database extensions for Explore Sikka
-- Run this after main database setup

USE exploresikka_db;

-- Table for global site settings (theme mode, etc.)
CREATE TABLE IF NOT EXISTS site_settings (
    id TINYINT PRIMARY KEY,
    theme_mode ENUM('light', 'dark') NOT NULL DEFAULT 'light',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO site_settings (id, theme_mode)
VALUES (1, 'light')
ON DUPLICATE KEY UPDATE theme_mode = theme_mode;

-- Table for trip guides/itineraries
CREATE TABLE IF NOT EXISTS trip_guides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    description TEXT,
    duration VARCHAR(50) NOT NULL,
    difficulty VARCHAR(50) DEFAULT 'Medium',
    price DECIMAL(10, 2) DEFAULT 0,
    image VARCHAR(255),
    itinerary_json TEXT,
    highlights TEXT,
    included TEXT,
    not_included TEXT,
    status ENUM('draft', 'published') DEFAULT 'published',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table for user saved itineraries
CREATE TABLE IF NOT EXISTS user_itineraries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    trip_guide_id INT NOT NULL,
    saved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (trip_guide_id) REFERENCES trip_guides(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_trip (user_id, trip_guide_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table for user favorites (destinations)
CREATE TABLE IF NOT EXISTS user_favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    destination_name VARCHAR(200) NOT NULL,
    destination_type VARCHAR(100),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample trip guides
INSERT INTO trip_guides (title, slug, description, duration, difficulty, price, image, itinerary_json, highlights, included, not_included, status) VALUES
('Signature 3D2N Explore Sikka', 'signature-3d2n', 'Paket lengkap 3 hari 2 malam untuk mengeksplorasi keindahan Sikka dari pantai hingga budaya lokal.', '3 Hari 2 Malam', 'Easy', 2500000, 'asets/pantaikoka.jpeg', 
'[{"day":1,"title":"Maumere City Walk","activities":["Check-in hotel","Jelajah kuliner lokal","Sunset di Pelabuhan Lorens Say"]},{"day":2,"title":"Island Hopping","activities":["Pulau Pangabatang","Pantai Koka","Workshop tenun Watublapi"]},{"day":3,"title":"Cultural Immersion","activities":["Desa adat Sikka","Pasar lokal","Flight sore"]}]',
'Pantai Koka, Pulau Pangabatang, Desa Adat Sikka, Workshop Tenun',
'Transportasi, Guide lokal, Makan 3x sehari, Akomodasi hotel',
'Tiket pesawat, Personal expenses, Tips guide'),
('Dive & Culture Experience', 'dive-culture', 'Gabungan snorkeling spot terbaik dengan pengalaman budaya untuk fotografer dan penyelam.', '2 Hari 1 Malam', 'Medium', 1800000, 'asets/pangabatang.jpg',
'[{"day":1,"title":"Diving & Snorkeling","activities":["Snorkeling di spot terbaik","Fotografi bawah laut","Workshop budaya"]},{"day":2,"title":"Cultural Workshop","activities":["Tenun ikat","Kuliner lokal","Desa adat"]}]',
'Snorkeling premium, Fotografi bawah laut, Workshop budaya, Tenun ikat',
'Equipment diving, Guide, Makan, Akomodasi',
'Tiket pesawat, Personal expenses'),
('Family Weekend Getaway', 'family-weekend', 'Destinasi aman untuk keluarga dengan anak, kuliner, dan hotel bintang empat.', '2 Hari 1 Malam', 'Easy', 2200000, 'asets/view.jpg',
'[{"day":1,"title":"Family Activities","activities":["Pantai aman untuk anak","Kuliner keluarga","Hotel dengan fasilitas lengkap"]},{"day":2,"title":"Relax & Explore","activities":["Aktivitas ringan","Shopping lokal","Check-out"]}]',
'Aman untuk anak, Hotel bintang 4, Kuliner keluarga, Aktivitas ringan',
'Transportasi, Guide, Makan, Akomodasi hotel bintang 4',
'Tiket pesawat, Personal expenses, Aktivitas tambahan')
ON DUPLICATE KEY UPDATE title=VALUES(title);


