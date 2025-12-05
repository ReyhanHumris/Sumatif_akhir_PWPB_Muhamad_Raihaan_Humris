<?php
require_once 'config/session.php';
require_once 'config/database.php';
require_once 'config/settings.php';
requireUserLogin();

$user_id = $_SESSION['user_id'];
$user_name = getCurrentUserName();
$user_email = $_SESSION['user_email'] ?? '';
$theme_mode = getThemeMode();

// Get user stats
$conn = getDBConnection();
$saved_itineraries = 0;
$favorites = 0;

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM user_itineraries WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $saved_itineraries = $row['count'];
}
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM user_favorites WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $favorites = $row['count'];
}
$stmt->close();

// Get saved itineraries
$stmt = $conn->prepare("SELECT tg.*, ui.saved_at FROM trip_guides tg INNER JOIN user_itineraries ui ON tg.id = ui.trip_guide_id WHERE ui.user_id = ? ORDER BY ui.saved_at DESC LIMIT 3");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$saved_trips = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Get recent favorites
$stmt = $conn->prepare("SELECT * FROM user_favorites WHERE user_id = ? ORDER BY created_at DESC LIMIT 4");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_favs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$conn->close();
?>
<!DOCTYPE html>
<html lang="id" data-theme="<?php echo htmlspecialchars($theme_mode); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard • Explore Sikka</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="theme.css">
    <style>
        :root {
            --bg: #f7f7f8;
            --card: #ffffff;
            --brand: #1b4332;
            --accent: #ffb703;
            --accent-soft: rgba(255, 183, 3, 0.13);
            --text: #0f172a;
            --muted: #5f6b7c;
            --border: rgba(15, 23, 42, 0.08);
            --radius-xl: 32px;
            --radius-lg: 24px;
            --shadow-soft: 0 20px 50px rgba(15, 23, 42, 0.12);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Space Grotesk', 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }

        nav {
            position: sticky;
            top: 0;
            z-index: 20;
            width: 100%;
            background: rgba(247, 247, 248, 0.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
        }

        .nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            font-weight: 700;
            color: var(--brand);
            letter-spacing: 1px;
            text-decoration: none;
        }

        .brand img {
            width: 48px;
            height: 48px;
        }

        .nav-links {
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--muted);
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: var(--brand);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .user-greeting {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }

        .user-name {
            font-weight: 600;
            color: var(--brand);
        }

        .user-email {
            font-size: 0.85rem;
            color: var(--muted);
        }

        .primary-btn, .ghost-btn {
            padding: 10px 24px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--text);
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
        }

        .primary-btn {
            background: var(--brand);
            color: white;
            border: none;
            box-shadow: var(--shadow-soft);
        }

        .primary-btn:hover {
            filter: brightness(1.05);
        }

        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 32px 120px;
        }

        .welcome-section {
            background: var(--card);
            border-radius: var(--radius-xl);
            padding: 48px;
            border: 1px solid var(--border);
            margin-bottom: 32px;
        }

        .welcome-section h1 {
            font-size: clamp(2rem, 4vw, 3rem);
            margin-bottom: 12px;
        }

        .welcome-section p {
            color: var(--muted);
            font-size: 1.1rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 24px;
        }

        .stat-card {
            background: var(--accent-soft);
            border-radius: var(--radius-lg);
            padding: 24px;
            text-align: center;
        }

        .stat-card strong {
            font-size: 2.5rem;
            display: block;
            color: var(--brand);
            margin-bottom: 8px;
        }

        .stat-card span {
            color: var(--muted);
            font-size: 0.9rem;
        }

        .section {
            background: var(--card);
            border-radius: var(--radius-xl);
            padding: 40px;
            border: 1px solid var(--border);
            margin-bottom: 32px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .section-header h2 {
            font-size: 1.8rem;
        }

        .tabs {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
            border-bottom: 2px solid var(--border);
        }

        .tab {
            padding: 12px 24px;
            background: transparent;
            border: none;
            border-bottom: 3px solid transparent;
            font-weight: 600;
            color: var(--muted);
            cursor: pointer;
            transition: all 0.2s;
        }

        .tab.active {
            color: var(--brand);
            border-bottom-color: var(--brand);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .trips-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
        }

        .trip-card {
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .trip-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-soft);
        }

        .trip-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .trip-card-content {
            padding: 24px;
        }

        .trip-card h3 {
            margin-bottom: 8px;
            color: var(--brand);
        }

        .trip-card .meta {
            display: flex;
            gap: 16px;
            font-size: 0.85rem;
            color: var(--muted);
            margin-bottom: 12px;
        }

        .trip-card p {
            color: var(--muted);
            margin-bottom: 16px;
        }

        .trip-card .price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--brand);
            margin-bottom: 16px;
        }

        .favorites-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .favorite-card {
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 20px;
            background: var(--accent-soft);
        }

        .favorite-card h4 {
            color: var(--brand);
            margin-bottom: 8px;
        }

        .favorite-card .type {
            font-size: 0.85rem;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--muted);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 16px;
            opacity: 0.3;
        }

        @media (max-width: 720px) {
            .nav-inner {
                flex-direction: column;
                align-items: flex-start;
            }

            main {
                padding: 40px 20px 80px;
            }

            .section {
                padding: 24px;
            }

            .trips-grid, .favorites-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <script src="theme.js" defer></script>
</head>
<body>
    <nav>
        <div class="nav-inner">
            <a class="brand" href="index.html">
                <img src="asets/Logo.png" alt="Explore Sikka">
                Explore Sikka
            </a>
            <div class="nav-links">
                <a href="index.html">Beranda</a>
                <a href="trip-guides.php" style="color: var(--brand);">Trip Guide</a>
                <a href="maps.php">Maps</a>
            </div>
            <div class="user-info">
                <div class="user-greeting">
                    <div class="user-name">Halo, <?php echo htmlspecialchars($user_name); ?>!</div>
                    <div class="user-email"><?php echo htmlspecialchars($user_email); ?></div>
                </div>
                <a href="auth/logout.php" class="ghost-btn">Keluar</a>
            </div>
        </div>
    </nav>

    <main>
        <section class="welcome-section">
            <h1>Selamat datang, <?php echo htmlspecialchars($user_name); ?>!</h1>
            <p>Kelola itinerary favorit Anda, akses maps interaktif, dan rencanakan perjalanan Explore Sikka berikutnya.</p>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <strong><?php echo $saved_itineraries; ?></strong>
                    <span>Itinerary Tersimpan</span>
                </div>
                <div class="stat-card">
                    <strong><?php echo $favorites; ?></strong>
                    <span>Destinasi Favorit</span>
                </div>
                <div class="stat-card">
                    <strong>0</strong>
                    <span>Trip Direncanakan</span>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="tabs">
                <button class="tab active" onclick="switchTab('saved')">Itinerary Tersimpan</button>
                <button class="tab" onclick="switchTab('favorites')">Destinasi Favorit</button>
                <button class="tab" onclick="switchTab('profile')">Profil Saya</button>
            </div>

            <div id="saved" class="tab-content active">
                <div class="section-header">
                    <h2>Itinerary yang Tersimpan</h2>
                    <a href="trip-guides.php" class="primary-btn">Lihat Semua Trip Guide</a>
                </div>
                
                <?php if (count($saved_trips) > 0): ?>
                    <div class="trips-grid">
                        <?php foreach ($saved_trips as $trip): ?>
                            <div class="trip-card">
                                <img src="<?php echo htmlspecialchars($trip['image'] ?? 'asets/pantaikoka.jpeg'); ?>" alt="<?php echo htmlspecialchars($trip['title']); ?>">
                                <div class="trip-card-content">
                                    <h3><?php echo htmlspecialchars($trip['title']); ?></h3>
                                    <div class="meta">
                                        <span><i class="fas fa-clock"></i> <?php echo htmlspecialchars($trip['duration']); ?></span>
                                        <span><i class="fas fa-signal"></i> <?php echo htmlspecialchars($trip['difficulty']); ?></span>
                                    </div>
                                    <p><?php echo htmlspecialchars(substr($trip['description'], 0, 100)) . '...'; ?></p>
                                    <div class="price">Rp <?php echo number_format($trip['price'], 0, ',', '.'); ?></div>
                                    <a href="trip-guide-detail.php?id=<?php echo $trip['id']; ?>" class="primary-btn" style="width: 100%; text-align: center; display: block;">Lihat Detail</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-route"></i>
                        <h3>Belum ada itinerary tersimpan</h3>
                        <p>Mulai jelajahi trip guide dan simpan itinerary favorit Anda!</p>
                        <a href="trip-guides.php" class="primary-btn" style="margin-top: 20px;">Jelajahi Trip Guide</a>
                    </div>
                <?php endif; ?>
            </div>

            <div id="favorites" class="tab-content">
                <div class="section-header">
                    <h2>Destinasi Favorit</h2>
                    <a href="index.html#destinations" class="primary-btn">Tambah Favorit</a>
                </div>
                
                <?php if (count($user_favs) > 0): ?>
                    <div class="favorites-grid">
                        <?php foreach ($user_favs as $fav): ?>
                            <div class="favorite-card">
                                <h4><?php echo htmlspecialchars($fav['destination_name']); ?></h4>
                                <div class="type"><?php echo htmlspecialchars($fav['destination_type'] ?? 'Destinasi'); ?></div>
                                <?php if ($fav['notes']): ?>
                                    <p style="font-size: 0.9rem; margin-top: 8px;"><?php echo htmlspecialchars($fav['notes']); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-heart"></i>
                        <h3>Belum ada destinasi favorit</h3>
                        <p>Mulai jelajahi destinasi dan tambahkan ke favorit!</p>
                        <a href="index.html#destinations" class="primary-btn" style="margin-top: 20px;">Jelajahi Destinasi</a>
                    </div>
                <?php endif; ?>
            </div>

            <div id="profile" class="tab-content">
                <div class="section-header">
                    <h2>Profil Saya</h2>
                </div>
                
                <div id="profileMessage" style="display:none; padding:16px; border-radius:12px; margin-bottom:20px;"></div>
                
                <form id="profileForm" style="max-width: 500px;">
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--muted);">Nama Lengkap</label>
                        <input type="text" name="name" id="profileName" value="<?php echo htmlspecialchars($user_name); ?>" style="width: 100%; padding: 14px; border-radius: 12px; border: 1px solid var(--border); font-size: 1rem;" required>
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--muted);">Email</label>
                        <input type="email" name="email" id="profileEmail" value="<?php echo htmlspecialchars($user_email); ?>" style="width: 100%; padding: 14px; border-radius: 12px; border: 1px solid var(--border); font-size: 1rem;" required>
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-weight: 600; margin-bottom: 8px; color: var(--muted);">Password Baru (kosongkan jika tidak ingin mengubah)</label>
                        <input type="password" name="password" id="profilePassword" style="width: 100%; padding: 14px; border-radius: 12px; border: 1px solid var(--border); font-size: 1rem;" placeholder="Masukkan password baru (minimal 6 karakter)">
                    </div>
                    <button type="submit" id="profileSubmitBtn" class="primary-btn">Simpan Perubahan</button>
                </form>
            </div>
        </section>
    </main>

    <script>
        function switchTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to clicked tab
            event.target.classList.add('active');
        }

        // Profile form submission
        const profileForm = document.getElementById('profileForm');
        const profileMessage = document.getElementById('profileMessage');
        const profileSubmitBtn = document.getElementById('profileSubmitBtn');
        
        if (profileForm) {
            profileForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                // Hide previous messages
                profileMessage.style.display = 'none';
                
                // Disable button and show loading
                const originalText = profileSubmitBtn.textContent;
                profileSubmitBtn.disabled = true;
                profileSubmitBtn.textContent = 'Menyimpan...';
                
                const formData = new FormData(this);
                
                try {
                    const response = await fetch('api/update-profile.php', {
                        method: 'POST',
                        body: formData
                    });
                    
                    // Check if response is JSON
                    const contentType = response.headers.get('content-type');
                    if (!contentType || !contentType.includes('application/json')) {
                        const text = await response.text();
                        throw new Error('Response bukan JSON: ' + text.substring(0, 100));
                    }
                    
                    const data = await response.json();
                    
                    // Show message
                    profileMessage.style.display = 'block';
                    
                    if (data.success) {
                        profileMessage.style.background = 'rgba(43, 201, 151, 0.15)';
                        profileMessage.style.color = '#178f66';
                        profileMessage.style.border = '1px solid rgba(43, 201, 151, 0.3)';
                        profileMessage.textContent = '✅ ' + (data.message || 'Profil berhasil diperbarui!');
                        
                        // Reload after 1.5 seconds
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        profileMessage.style.background = 'rgba(239, 68, 68, 0.15)';
                        profileMessage.style.color = '#dc2626';
                        profileMessage.style.border = '1px solid rgba(239, 68, 68, 0.3)';
                        profileMessage.textContent = '❌ Error: ' + (data.message || 'Terjadi kesalahan');
                        
                        // Re-enable button
                        profileSubmitBtn.disabled = false;
                        profileSubmitBtn.textContent = originalText;
                    }
                } catch (error) {
                    console.error('Error:', error);
                    
                    // Show error message
                    profileMessage.style.display = 'block';
                    profileMessage.style.background = 'rgba(239, 68, 68, 0.15)';
                    profileMessage.style.color = '#dc2626';
                    profileMessage.style.border = '1px solid rgba(239, 68, 68, 0.3)';
                    profileMessage.textContent = '❌ Terjadi kesalahan: ' + error.message + '. Silakan coba lagi atau refresh halaman.';
                    
                    // Re-enable button
                    profileSubmitBtn.disabled = false;
                    profileSubmitBtn.textContent = originalText;
                }
            });
        }
    </script>
</body>
</html>
