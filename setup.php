<?php
/**
 * Setup Script untuk Explore Sikka
 * Jalankan script ini sekali untuk setup database dan akun default
 * Akses via browser: http://localhost/ExploreSikka/setup.php
 */

// Konfigurasi database
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'exploresikka_db';

$errors = [];
$success = [];

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Connect tanpa database dulu
        $conn = new mysqli($db_host, $db_user, $db_pass);
        
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        
        // Create database
        $sql = "CREATE DATABASE IF NOT EXISTS $db_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
        if ($conn->query($sql)) {
            $success[] = "Database '$db_name' berhasil dibuat";
        }
        
        // Select database
        $conn->select_db($db_name);
        
        // Create users table
        $sql = "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        if ($conn->query($sql)) {
            $success[] = "Tabel 'users' berhasil dibuat";
        }
        
        // Create admins table
        $sql = "CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        if ($conn->query($sql)) {
            $success[] = "Tabel 'admins' berhasil dibuat";
        }
        
        // Insert default admin (password: admin123)
        $admin_name = 'Admin Explore Sikka';
        $admin_email = 'admin@exploresikka.id';
        $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO admins (name, email, password) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE name=VALUES(name), password=VALUES(password)");
        $stmt->bind_param("sss", $admin_name, $admin_email, $admin_password);
        
        if ($stmt->execute()) {
            $success[] = "Akun admin default berhasil dibuat (Email: $admin_email, Password: admin123)";
        }
        $stmt->close();
        
        // Insert default user (password: user123)
        $user_name = 'User Test';
        $user_email = 'user@test.com';
        $user_password = password_hash('user123', PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE name=VALUES(name), password=VALUES(password)");
        $stmt->bind_param("sss", $user_name, $user_email, $user_password);
        
        if ($stmt->execute()) {
            $success[] = "Akun user default berhasil dibuat (Email: $user_email, Password: user123)";
        }
        $stmt->close();
        
        // Create trip_guides table
        $sql = "CREATE TABLE IF NOT EXISTS trip_guides (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        if ($conn->query($sql)) {
            $success[] = "Tabel 'trip_guides' berhasil dibuat";
        }
        
        // Create user_itineraries table
        $sql = "CREATE TABLE IF NOT EXISTS user_itineraries (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            trip_guide_id INT NOT NULL,
            saved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (trip_guide_id) REFERENCES trip_guides(id) ON DELETE CASCADE,
            UNIQUE KEY unique_user_trip (user_id, trip_guide_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        if ($conn->query($sql)) {
            $success[] = "Tabel 'user_itineraries' berhasil dibuat";
        }
        
        // Create user_favorites table
        $sql = "CREATE TABLE IF NOT EXISTS user_favorites (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            destination_name VARCHAR(200) NOT NULL,
            destination_type VARCHAR(100),
            notes TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        if ($conn->query($sql)) {
            $success[] = "Tabel 'user_favorites' berhasil dibuat";
        }
        
        // Create guides table
        $sql = "CREATE TABLE IF NOT EXISTS guides (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        if ($conn->query($sql)) {
            $success[] = "Tabel 'guides' berhasil dibuat";
        }
        
        // Create guide_trips table
        $sql = "CREATE TABLE IF NOT EXISTS guide_trips (
            id INT AUTO_INCREMENT PRIMARY KEY,
            guide_id INT NOT NULL,
            trip_guide_id INT NOT NULL,
            assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (guide_id) REFERENCES guides(id) ON DELETE CASCADE,
            FOREIGN KEY (trip_guide_id) REFERENCES trip_guides(id) ON DELETE CASCADE,
            UNIQUE KEY unique_guide_trip (guide_id, trip_guide_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        if ($conn->query($sql)) {
            $success[] = "Tabel 'guide_trips' berhasil dibuat";
        }
        
        // Insert sample guide accounts
        $guide1_name = 'Nia - Guide Budaya';
        $guide1_email = 'guide@exploresikka.id';
        $guide1_password = password_hash('guide123', PASSWORD_DEFAULT);
        $guide1_phone = '+6281234567890';
        $guide1_spec = 'Budaya & Tenun Ikat';
        $guide1_exp = 5;
        $guide1_bio = 'Guide berpengalaman dengan fokus pada budaya lokal Sikka dan workshop tenun ikat.';
        
        $stmt = $conn->prepare("INSERT INTO guides (name, email, password, phone, specialization, experience_years, bio, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'active') ON DUPLICATE KEY UPDATE name=VALUES(name)");
        $stmt->bind_param("sssssis", $guide1_name, $guide1_email, $guide1_password, $guide1_phone, $guide1_spec, $guide1_exp, $guide1_bio);
        $stmt->execute();
        $stmt->close();
        
        $guide2_name = 'Andre - Guide Diving';
        $guide2_email = 'andre@exploresikka.id';
        $guide2_password = password_hash('guide123', PASSWORD_DEFAULT);
        $guide2_phone = '+6281234567891';
        $guide2_spec = 'Diving & Snorkeling';
        $guide2_exp = 8;
        $guide2_bio = 'Pemandu diving profesional dengan sertifikasi PADI, spesialisasi di spot diving Flores.';
        
        $stmt = $conn->prepare("INSERT INTO guides (name, email, password, phone, specialization, experience_years, bio, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'active') ON DUPLICATE KEY UPDATE name=VALUES(name)");
        $stmt->bind_param("sssssis", $guide2_name, $guide2_email, $guide2_password, $guide2_phone, $guide2_spec, $guide2_exp, $guide2_bio);
        $stmt->execute();
        $stmt->close();
        
        $success[] = "Akun guide default berhasil dibuat (Email: guide@exploresikka.id, Password: guide123)";
        
        // Insert sample trip guides
        $trip1_title = 'Signature 3D2N Explore Sikka';
        $trip1_slug = 'signature-3d2n';
        $trip1_desc = 'Paket lengkap 3 hari 2 malam untuk mengeksplorasi keindahan Sikka dari pantai hingga budaya lokal.';
        $trip1_duration = '3 Hari 2 Malam';
        $trip1_difficulty = 'Easy';
        $trip1_price = 2500000;
        $trip1_image = 'asets/pantaikoka.jpeg';
        $trip1_itinerary = '[{"day":1,"title":"Maumere City Walk","activities":["Check-in hotel","Jelajah kuliner lokal","Sunset di Pelabuhan Lorens Say"]},{"day":2,"title":"Island Hopping","activities":["Pulau Pangabatang","Pantai Koka","Workshop tenun Watublapi"]},{"day":3,"title":"Cultural Immersion","activities":["Desa adat Sikka","Pasar lokal","Flight sore"]}]';
        $trip1_highlights = 'Pantai Koka, Pulau Pangabatang, Desa Adat Sikka, Workshop Tenun';
        $trip1_included = 'Transportasi, Guide lokal, Makan 3x sehari, Akomodasi hotel';
        $trip1_not_included = 'Tiket pesawat, Personal expenses, Tips guide';
        
        $stmt = $conn->prepare("INSERT INTO trip_guides (title, slug, description, duration, difficulty, price, image, itinerary_json, highlights, included, not_included, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'published') ON DUPLICATE KEY UPDATE title=VALUES(title)");
        $stmt->bind_param("sssssdsssss", $trip1_title, $trip1_slug, $trip1_desc, $trip1_duration, $trip1_difficulty, $trip1_price, $trip1_image, $trip1_itinerary, $trip1_highlights, $trip1_included, $trip1_not_included);
        $stmt->execute();
        $stmt->close();
        
        $conn->close();
        $success[] = "Setup selesai! Anda bisa menghapus file setup.php untuk keamanan.";
        
    } catch (Exception $e) {
        $errors[] = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Database • Explore Sikka</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f7f7f8;
            padding: 40px 20px;
            line-height: 1.6;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
        }
        h1 {
            color: #1b4332;
            margin-bottom: 20px;
        }
        .alert {
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: rgba(43, 201, 151, 0.15);
            color: #178f66;
            border: 1px solid rgba(43, 201, 151, 0.3);
        }
        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        .info {
            background: rgba(27, 67, 50, 0.1);
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .info h3 {
            color: #1b4332;
            margin-bottom: 10px;
        }
        .info ul {
            margin-left: 20px;
        }
        button {
            background: #1b4332;
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 999px;
            font-weight: 600;
            cursor: pointer;
            font-size: 1rem;
        }
        button:hover {
            background: #2d5a47;
        }
        .warning {
            background: rgba(255, 183, 3, 0.15);
            padding: 16px;
            border-radius: 12px;
            margin-top: 20px;
            color: #b8860b;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Setup Database Explore Sikka</h1>
        
        <?php if (!empty($errors)): ?>
            <?php foreach ($errors as $error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <?php foreach ($success as $msg): ?>
                <div class="alert alert-success">✅ <?php echo htmlspecialchars($msg); ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <?php if (empty($success)): ?>
            <div class="info">
                <h3>Informasi Setup</h3>
                <p>Script ini akan:</p>
                <ul>
                    <li>Membuat database <strong>exploresikka_db</strong></li>
                    <li>Membuat tabel <strong>users</strong> dan <strong>admins</strong></li>
                    <li>Membuat akun admin default</li>
                    <li>Membuat akun user default untuk testing</li>
                </ul>
            </div>
            
            <div class="info">
                <h3>Konfigurasi Database</h3>
                <p><strong>Host:</strong> <?php echo htmlspecialchars($db_host); ?></p>
                <p><strong>User:</strong> <?php echo htmlspecialchars($db_user); ?></p>
                <p><strong>Database:</strong> <?php echo htmlspecialchars($db_name); ?></p>
                <p style="margin-top: 10px; color: #666;">Jika konfigurasi berbeda, edit file <code>setup.php</code></p>
            </div>
            
            <form method="POST">
                <button type="submit">🚀 Jalankan Setup</button>
            </form>
        <?php else: ?>
            <div class="warning">
                <strong>⚠️ PENTING:</strong> Hapus file <code>setup.php</code> setelah setup selesai untuk keamanan!
            </div>
            <div style="margin-top: 20px;">
                <a href="login.html" style="color: #1b4332; font-weight: 600;">→ Lanjut ke Login</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

