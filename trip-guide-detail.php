<?php
require_once 'config/session.php';
require_once 'config/database.php';
require_once 'config/settings.php';

$trip_id = $_GET['id'] ?? 0;

$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM trip_guides WHERE id = ? AND status = 'published'");
$stmt->bind_param("i", $trip_id);
$stmt->execute();
$trip = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$trip) {
    header('Location: trip-guides.php');
    exit();
}

// Check if user is logged in and has saved this
$user_logged_in = isUserLoggedIn();
$is_saved = false;
$user_id = $user_logged_in ? $_SESSION['user_id'] : null;
if ($user_logged_in) {
    $stmt = $conn->prepare("SELECT id FROM user_itineraries WHERE user_id = ? AND trip_guide_id = ?");
    $stmt->bind_param("ii", $user_id, $trip_id);
    $stmt->execute();
    $is_saved = $stmt->get_result()->num_rows > 0;
    $stmt->close();
}

$itinerary = json_decode($trip['itinerary_json'], true);
$conn->close();
$theme_mode = getThemeMode();
?>
<!DOCTYPE html>
<html lang="id" data-theme="<?php echo htmlspecialchars($theme_mode); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($trip['title']); ?> • Explore Sikka</title>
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

        .primary-btn, .ghost-btn {
            padding: 12px 24px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--text);
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .primary-btn {
            background: var(--brand);
            color: white;
            border: none;
        }

        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 32px 120px;
        }

        .hero-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: var(--radius-xl);
            margin-bottom: 32px;
        }

        .trip-header {
            background: var(--card);
            border-radius: var(--radius-xl);
            padding: 40px;
            border: 1px solid var(--border);
            margin-bottom: 32px;
        }

        .trip-header h1 {
            font-size: 2.5rem;
            margin-bottom: 16px;
            color: var(--brand);
        }

        .trip-meta {
            display: flex;
            gap: 24px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .trip-meta span {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
        }

        .trip-price {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--brand);
            margin-bottom: 24px;
        }

        .trip-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .section {
            background: var(--card);
            border-radius: var(--radius-xl);
            padding: 40px;
            border: 1px solid var(--border);
            margin-bottom: 32px;
        }

        .section h2 {
            font-size: 1.8rem;
            margin-bottom: 24px;
            color: var(--brand);
        }

        .itinerary-timeline {
            display: grid;
            gap: 24px;
        }

        .timeline-item {
            border-left: 3px solid var(--brand);
            padding-left: 24px;
            position: relative;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 0;
            width: 13px;
            height: 13px;
            background: var(--brand);
            border-radius: 50%;
        }

        .timeline-item h3 {
            margin-bottom: 8px;
            color: var(--brand);
        }

        .timeline-item ul {
            margin-left: 20px;
            color: var(--muted);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .info-card {
            padding: 20px;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
        }

        .info-card strong {
            display: block;
            margin-bottom: 8px;
            color: var(--brand);
        }

        @media (max-width: 720px) {
            main {
                padding: 20px;
            }

            .trip-header {
                padding: 24px;
            }

            .section {
                padding: 24px;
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
            <div class="nav-links" style="display: flex; gap: 24px; align-items: center;">
                <a href="trip-guides.php" style="color: var(--brand);">Trip Guide</a>
                <a href="maps.php">Maps</a>
                <?php if ($user_logged_in): ?>
                    <a href="user-dashboard-full.php">Dashboard</a>
                <?php endif; ?>
            </div>
            <?php if ($user_logged_in): ?>
                <div style="display: flex; align-items: center; gap: 16px;">
                    <div style="text-align: right;">
                        <div style="font-weight: 600; color: var(--brand);"><?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
                        <div style="font-size: 0.85rem; color: var(--muted);"><?php echo htmlspecialchars($_SESSION['user_email']); ?></div>
                    </div>
                    <a href="trip-guides.php" class="ghost-btn"><i class="fas fa-arrow-left"></i> Kembali</a>
                </div>
            <?php else: ?>
                <a href="trip-guides.php" class="ghost-btn"><i class="fas fa-arrow-left"></i> Kembali</a>
            <?php endif; ?>
        </div>
    </nav>

    <main>
        <img src="<?php echo htmlspecialchars($trip['image'] ?? 'asets/pantaikoka.jpeg'); ?>" alt="<?php echo htmlspecialchars($trip['title']); ?>" class="hero-image">

        <div class="trip-header">
            <h1><?php echo htmlspecialchars($trip['title']); ?></h1>
            <div class="trip-meta">
                <span><i class="fas fa-clock"></i> <?php echo htmlspecialchars($trip['duration']); ?></span>
                <span><i class="fas fa-signal"></i> <?php echo htmlspecialchars($trip['difficulty']); ?></span>
            </div>
            <p style="color: var(--muted); margin-bottom: 24px; font-size: 1.1rem;"><?php echo htmlspecialchars($trip['description']); ?></p>
            <div class="trip-price">Rp <?php echo number_format($trip['price'], 0, ',', '.'); ?></div>
            <div class="trip-actions">
                <?php if ($user_logged_in): ?>
                    <button class="primary-btn" onclick="saveItinerary(<?php echo $trip['id']; ?>, this)" id="saveBtn">
                        <?php echo $is_saved ? '<i class="fas fa-bookmark"></i> Tersimpan' : '<i class="far fa-bookmark"></i> Simpan Itinerary'; ?>
                    </button>
                <?php else: ?>
                    <a href="login.html" class="primary-btn">Masuk untuk Menyimpan</a>
                <?php endif; ?>
                    <a href="maps.php" class="ghost-btn">Lihat di Maps</a>
            </div>
        </div>

        <?php if ($itinerary && count($itinerary) > 0): ?>
        <section class="section">
            <h2>Rencana Perjalanan</h2>
            <div class="itinerary-timeline">
                <?php foreach ($itinerary as $day): ?>
                    <div class="timeline-item">
                        <h3>Hari <?php echo $day['day']; ?>: <?php echo htmlspecialchars($day['title']); ?></h3>
                        <?php if (isset($day['activities'])): ?>
                            <ul>
                                <?php foreach ($day['activities'] as $activity): ?>
                                    <li><?php echo htmlspecialchars($activity); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <div class="info-grid">
            <?php if ($trip['highlights']): ?>
            <div class="section">
                <h2>Highlight</h2>
                <p><?php echo nl2br(htmlspecialchars($trip['highlights'])); ?></p>
            </div>
            <?php endif; ?>

            <?php if ($trip['included']): ?>
            <div class="section">
                <h2>Termasuk</h2>
                <p><?php echo nl2br(htmlspecialchars($trip['included'])); ?></p>
            </div>
            <?php endif; ?>

            <?php if ($trip['not_included']): ?>
            <div class="section">
                <h2>Tidak Termasuk</h2>
                <p><?php echo nl2br(htmlspecialchars($trip['not_included'])); ?></p>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <?php if ($user_logged_in): ?>
    <script>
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
                    btn.innerHTML = data.saved ? 
                        '<i class="fas fa-bookmark"></i> Tersimpan' : 
                        '<i class="far fa-bookmark"></i> Simpan Itinerary';
                    btn.style.background = data.saved ? 'var(--accent-soft)' : 'var(--brand)';
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                alert('Terjadi kesalahan. Silakan coba lagi.');
            }
        }
    </script>
    <?php endif; ?>
</body>
</html>

