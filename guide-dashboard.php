<?php
require_once 'config/session.php';
require_once 'config/database.php';
require_once 'config/settings.php';
requireGuideLogin();

$guide_id = $_SESSION['user_id'];
$guide_name = getCurrentUserName();
$guide_email = $_SESSION['user_email'] ?? '';
$theme_mode = getThemeMode();

// Get guide info
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM guides WHERE id = ?");
$stmt->bind_param("i", $guide_id);
$stmt->execute();
$guide = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Get assigned trips
$stmt = $conn->prepare("SELECT tg.*, gt.assigned_at FROM trip_guides tg INNER JOIN guide_trips gt ON tg.id = gt.trip_guide_id WHERE gt.guide_id = ? ORDER BY gt.assigned_at DESC");
$stmt->bind_param("i", $guide_id);
$stmt->execute();
$assigned_trips = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Get all available trips
$stmt = $conn->prepare("SELECT * FROM trip_guides WHERE status = 'published' ORDER BY created_at DESC");
$stmt->execute();
$all_trips = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$conn->close();
?>
<!DOCTYPE html>
<html lang="id" data-theme="<?php echo htmlspecialchars($theme_mode); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Trip Guide • Explore Sikka</title>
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

        .guide-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 24px;
        }

        .info-card {
            background: var(--accent-soft);
            border-radius: var(--radius-lg);
            padding: 20px;
        }

        .info-card strong {
            display: block;
            color: var(--brand);
            font-size: 1.2rem;
            margin-bottom: 8px;
        }

        .info-card span {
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

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .badge-assigned {
            background: rgba(43, 201, 151, 0.15);
            color: #178f66;
        }

        .badge-available {
            background: var(--accent-soft);
            color: var(--brand);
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
            main {
                padding: 40px 20px 80px;
            }

            .section {
                padding: 24px;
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
                Explore Sikka Guide
            </a>
            <div class="nav-links">
                <a href="trip-guides.php">Trip Guide</a>
                <a href="maps.php">Maps</a>
            </div>
            <div class="user-info">
                <div class="user-greeting">
                    <div class="user-name">Halo, <?php echo htmlspecialchars($guide_name); ?>!</div>
                    <div class="user-email"><?php echo htmlspecialchars($guide_email); ?></div>
                </div>
                <a href="auth/logout.php" class="ghost-btn">Keluar</a>
            </div>
        </div>
    </nav>

    <main>
        <section class="welcome-section">
            <h1>Selamat datang, <?php echo htmlspecialchars($guide_name); ?>!</h1>
            <p>Kelola trip yang ditugaskan kepada Anda dan lihat itinerary yang tersedia.</p>
            
            <div class="guide-info">
                <div class="info-card">
                    <strong><?php echo htmlspecialchars($guide['specialization'] ?? 'Trip Guide'); ?></strong>
                    <span>Spesialisasi</span>
                </div>
                <div class="info-card">
                    <strong><?php echo $guide['experience_years'] ?? 0; ?> Tahun</strong>
                    <span>Pengalaman</span>
                </div>
                <div class="info-card">
                    <strong><?php echo count($assigned_trips); ?></strong>
                    <span>Trip Ditugaskan</span>
                </div>
                <div class="info-card">
                    <strong><?php echo htmlspecialchars($guide['phone'] ?? '-'); ?></strong>
                    <span>Kontak</span>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="section-header">
                <h2>Trip yang Ditugaskan</h2>
            </div>
            
            <?php if (count($assigned_trips) > 0): ?>
                <div class="trips-grid">
                    <?php foreach ($assigned_trips as $trip): ?>
                        <div class="trip-card">
                            <img src="<?php echo htmlspecialchars($trip['image'] ?? 'asets/pantaikoka.jpeg'); ?>" alt="<?php echo htmlspecialchars($trip['title']); ?>">
                            <div class="trip-card-content">
                                <h3><?php echo htmlspecialchars($trip['title']); ?></h3>
                                <div class="meta">
                                    <span><i class="fas fa-clock"></i> <?php echo htmlspecialchars($trip['duration']); ?></span>
                                    <span><i class="fas fa-signal"></i> <?php echo htmlspecialchars($trip['difficulty']); ?></span>
                                </div>
                                <p><?php echo htmlspecialchars(substr($trip['description'], 0, 100)) . '...'; ?></p>
                                <span class="badge badge-assigned">Ditugaskan</span>
                                <div style="margin-top: 16px;">
                                    <a href="trip-guide-detail.php?id=<?php echo $trip['id']; ?>" class="primary-btn" style="width: 100%; text-align: center; display: block;">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-route"></i>
                    <h3>Belum ada trip yang ditugaskan</h3>
                    <p>Admin akan menugaskan trip kepada Anda. Silakan hubungi admin jika ingin ditugaskan ke trip tertentu.</p>
                </div>
            <?php endif; ?>
        </section>

        <section class="section">
            <div class="section-header">
                <h2>Semua Trip Guide Tersedia</h2>
            </div>
            
            <div class="trips-grid">
                <?php foreach ($all_trips as $trip): ?>
                    <?php 
                    $is_assigned = false;
                    foreach ($assigned_trips as $assigned) {
                        if ($assigned['id'] == $trip['id']) {
                            $is_assigned = true;
                            break;
                        }
                    }
                    ?>
                    <div class="trip-card">
                        <img src="<?php echo htmlspecialchars($trip['image'] ?? 'asets/pantaikoka.jpeg'); ?>" alt="<?php echo htmlspecialchars($trip['title']); ?>">
                        <div class="trip-card-content">
                            <h3><?php echo htmlspecialchars($trip['title']); ?></h3>
                            <div class="meta">
                                <span><i class="fas fa-clock"></i> <?php echo htmlspecialchars($trip['duration']); ?></span>
                                <span><i class="fas fa-signal"></i> <?php echo htmlspecialchars($trip['difficulty']); ?></span>
                            </div>
                            <p><?php echo htmlspecialchars(substr($trip['description'], 0, 100)) . '...'; ?></p>
                            <?php if ($is_assigned): ?>
                                <span class="badge badge-assigned">Sudah Ditugaskan</span>
                            <?php else: ?>
                                <span class="badge badge-available">Tersedia</span>
                            <?php endif; ?>
                            <div style="margin-top: 16px;">
                                <a href="trip-guide-detail.php?id=<?php echo $trip['id']; ?>" class="primary-btn" style="width: 100%; text-align: center; display: block;">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
</body>
</html>


