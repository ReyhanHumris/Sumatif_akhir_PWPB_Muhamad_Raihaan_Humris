<?php
require_once 'config/session.php';
require_once 'config/database.php';
require_once 'config/settings.php';

// Get all published trip guides
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM trip_guides WHERE status = 'published' ORDER BY created_at DESC");
$stmt->execute();
$trip_guides = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

$user_logged_in = isUserLoggedIn();
$user_id = $user_logged_in ? $_SESSION['user_id'] : null;
$theme_mode = getThemeMode();
?>
<!DOCTYPE html>
<html lang="id" data-theme="<?php echo htmlspecialchars($theme_mode); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trip Guide • Explore Sikka</title>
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

        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 32px 120px;
        }

        .hero-section {
            background: linear-gradient(135deg, rgba(27, 67, 50, 0.95), rgba(12, 30, 22, 0.95));
            color: white;
            border-radius: var(--radius-xl);
            padding: 60px 48px;
            margin-bottom: 48px;
            text-align: center;
        }

        .hero-section h1 {
            font-size: clamp(2.5rem, 5vw, 4rem);
            margin-bottom: 16px;
        }

        .hero-section p {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        .filters {
            display: flex;
            gap: 12px;
            margin-bottom: 32px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 10px 20px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: var(--card);
            color: var(--text);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .filter-btn.active {
            background: var(--brand);
            color: white;
            border-color: var(--brand);
        }

        .trips-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 32px;
        }

        .trip-card {
            background: var(--card);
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
            height: 220px;
            object-fit: cover;
        }

        .trip-card-content {
            padding: 28px;
        }

        .trip-card h3 {
            font-size: 1.5rem;
            margin-bottom: 12px;
            color: var(--brand);
        }

        .trip-card .meta {
            display: flex;
            gap: 20px;
            font-size: 0.9rem;
            color: var(--muted);
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .trip-card .meta span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .trip-card p {
            color: var(--muted);
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .trip-card .highlights {
            background: var(--accent-soft);
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .trip-card .highlights strong {
            display: block;
            margin-bottom: 8px;
            color: var(--brand);
            font-size: 0.9rem;
        }

        .trip-card .highlights span {
            font-size: 0.85rem;
            color: var(--muted);
        }

        .trip-card .price {
            font-size: 2rem;
            font-weight: 700;
            color: var(--brand);
            margin-bottom: 20px;
        }

        .trip-card-actions {
            display: flex;
            gap: 12px;
        }

        .trip-card-actions .primary-btn {
            flex: 1;
            text-align: center;
        }

        .save-btn {
            padding: 10px 20px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--text);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .save-btn.saved {
            background: var(--accent-soft);
            color: var(--brand);
            border-color: var(--accent);
        }

        @media (max-width: 720px) {
            main {
                padding: 40px 20px 80px;
            }

            .hero-section {
                padding: 40px 24px;
            }

            .trips-grid {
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
                <?php if ($user_logged_in): ?>
                    <a href="user-dashboard-full.php">Dashboard</a>
                <?php else: ?>
                    <a href="login.html">Masuk</a>
                <?php endif; ?>
            </div>
            <?php if ($user_logged_in): ?>
                <div style="display: flex; align-items: center; gap: 16px;">
                    <div style="text-align: right;">
                        <div style="font-weight: 600; color: var(--brand);"><?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
                        <div style="font-size: 0.85rem; color: var(--muted);"><?php echo htmlspecialchars($_SESSION['user_email']); ?></div>
                    </div>
                    <a href="auth/logout.php" class="ghost-btn">Keluar</a>
                </div>
            <?php else: ?>
                <a href="login.html" class="primary-btn">Masuk</a>
            <?php endif; ?>
        </div>
    </nav>

    <main>
        <section class="hero-section">
            <h1>Panduan Perjalanan Explore Sikka</h1>
            <p>Pilih itinerary yang sesuai dengan preferensi Anda. Dari perjalanan singkat hingga petualangan lengkap 3 hari.</p>
        </section>

        <div class="filters">
            <button class="filter-btn active" onclick="filterTrips('all')">Semua</button>
            <button class="filter-btn" onclick="filterTrips('Easy')">Mudah</button>
            <button class="filter-btn" onclick="filterTrips('Medium')">Sedang</button>
            <button class="filter-btn" onclick="filterTrips('Hard')">Sulit</button>
        </div>

        <div class="trips-grid">
            <?php foreach ($trip_guides as $trip): ?>
                <div class="trip-card" data-difficulty="<?php echo htmlspecialchars($trip['difficulty']); ?>">
                    <img src="<?php echo htmlspecialchars($trip['image'] ?? 'asets/pantaikoka.jpeg'); ?>" alt="<?php echo htmlspecialchars($trip['title']); ?>">
                    <div class="trip-card-content">
                        <h3><?php echo htmlspecialchars($trip['title']); ?></h3>
                        <div class="meta">
                            <span><i class="fas fa-clock"></i> <?php echo htmlspecialchars($trip['duration']); ?></span>
                            <span><i class="fas fa-signal"></i> <?php echo htmlspecialchars($trip['difficulty']); ?></span>
                        </div>
                        <p><?php echo htmlspecialchars($trip['description']); ?></p>
                        
                        <?php if ($trip['highlights']): ?>
                            <div class="highlights">
                                <strong>Highlight:</strong>
                                <span><?php echo htmlspecialchars($trip['highlights']); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="price">Rp <?php echo number_format($trip['price'], 0, ',', '.'); ?></div>
                        
                        <div class="trip-card-actions">
                            <a href="trip-guide-detail.php?id=<?php echo $trip['id']; ?>" class="primary-btn">Lihat Detail</a>
                            <?php if ($user_logged_in): ?>
                                <button class="save-btn" onclick="saveItinerary(<?php echo $trip['id']; ?>, this)" data-trip-id="<?php echo $trip['id']; ?>">
                                    <i class="fas fa-bookmark"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <script>
        function filterTrips(difficulty) {
            const cards = document.querySelectorAll('.trip-card');
            const buttons = document.querySelectorAll('.filter-btn');
            
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            cards.forEach(card => {
                if (difficulty === 'all' || card.dataset.difficulty === difficulty) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        <?php if ($user_logged_in): ?>
        async function saveItinerary(tripId, btn) {
            try {
                const response = await fetch('api/save-itinerary.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ trip_id: tripId })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    btn.classList.toggle('saved');
                    btn.innerHTML = data.saved ? '<i class="fas fa-bookmark"></i>' : '<i class="far fa-bookmark"></i>';
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                alert('Terjadi kesalahan. Silakan coba lagi.');
            }
        }
        <?php endif; ?>
    </script>
</body>
</html>

