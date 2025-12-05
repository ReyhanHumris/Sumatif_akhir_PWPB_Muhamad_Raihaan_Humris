<?php
require_once 'config/session.php';
require_once 'config/settings.php';

// Check if user is logged in
$user_logged_in = false;
$user_name = '';
$user_email = '';
if (isUserLoggedIn()) {
    $user_logged_in = true;
    $user_name = getCurrentUserName();
    $user_email = $_SESSION['user_email'] ?? '';
}
    
$theme_mode = getThemeMode();
?>
<!DOCTYPE html>
<html lang="id" data-theme="<?php echo htmlspecialchars($theme_mode); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Sikka • Maps & Trip Planner</title>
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
            --muted: #5f6b7c;
            --border: rgba(15, 23, 42, 0.08);
            --radius-xl: 32px;
            --radius-lg: 22px;
            --shadow: 0 20px 50px rgba(15, 23, 42, 0.1);
        }

        html {
            scroll-behavior: smooth;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Space Grotesk', 'Segoe UI', sans-serif;
            background: var(--bg);
            color: #0f172a;
            line-height: 1.6;
        }

        img {
            display: block;
            max-width: 100%;
            border-radius: inherit;
        }

        nav {
            position: sticky;
            top: 0;
            z-index: 20;
            width: 100%;
            background: rgba(247, 247, 248, 0.9);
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
            gap: 28px;
            font-weight: 500;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--muted);
            transition: 0.2s;
        }

        .nav-links a.active,
        .nav-links a:hover {
            color: var(--brand);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .ghost-btn,
        .primary-btn {
            padding: 10px 22px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: transparent;
            color: #0f172a;
            font-weight: 600;
            text-decoration: none;
        }

        .primary-btn {
            background: var(--brand);
            color: white;
            border: none;
            box-shadow: var(--shadow);
        }

        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 32px 120px;
            display: flex;
            flex-direction: column;
            gap: 48px;
        }

        section {
            background: var(--card);
            border-radius: var(--radius-xl);
            padding: 48px;
            border: 1px solid var(--border);
        }

        section.transparent {
            background: transparent;
            border: none;
            padding: 0;
        }

        h1, h2, h3 {
            line-height: 1.2;
        }

        .eyebrow {
            letter-spacing: 3px;
            text-transform: uppercase;
            font-size: 0.9rem;
            color: var(--brand);
        }

        /* Hero */
        .hero {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 32px;
            align-items: center;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 4vw, 4rem);
            margin: 18px 0;
        }

        .hero p {
            color: var(--muted);
            font-size: 1.1rem;
        }

        .hero-cta {
            margin-top: 30px;
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .hero-media {
            border-radius: var(--radius-xl);
            overflow: hidden;
            position: relative;
            min-height: 360px;
        }

        .hero-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-media .tag {
            position: absolute;
            bottom: 24px;
            left: 24px;
            background: rgba(0,0,0,0.65);
            color: white;
            padding: 10px 18px;
            border-radius: 999px;
            font-weight: 600;
        }

        /* Filter */
        .filter-panel {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-top: 32px;
        }

        .filter-panel label {
            font-size: 0.9rem;
            color: var(--muted);
        }

        .filter-panel select,
        .filter-panel input {
            margin-top: 8px;
            width: 100%;
            padding: 14px 16px;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            background: #fdfdfd;
            font-family: inherit;
            font-size: 0.95rem;
        }

        .filter-panel button {
            margin-top: 32px;
            grid-column: span 4;
            border: none;
            border-radius: var(--radius-lg);
            background: var(--brand);
            color: white;
            padding: 16px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
        }

        /* Layout */
        .map-layout {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 28px;
        }

        .list-panel {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .list-card {
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 18px;
            background: white;
        }

        .list-card small {
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--muted);
            font-size: 0.75rem;
        }

        .list-card h3 {
            margin: 6px 0;
        }

        .list-card p {
            color: var(--muted);
            font-size: 0.92rem;
        }

        .list-card .meta {
            margin-top: 12px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            font-size: 0.85rem;
            color: var(--brand);
            font-weight: 600;
        }

        .map-embed {
            border-radius: var(--radius-xl);
            overflow: hidden;
            border: 1px solid var(--border);
            min-height: 520px;
        }

        .map-embed iframe {
            border: none;
            width: 100%;
            height: 100%;
            filter: grayscale(0.1) saturate(1.2);
        }

        /* Detail section */
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
            margin-top: 32px;
        }

        .detail-card {
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            padding: 24px;
        }

        .detail-card strong {
            display: block;
            margin-bottom: 8px;
        }

        .detail-card p {
            color: var(--muted);
            font-size: 0.9rem;
        }

        /* Guide */
        .guide-layout {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 32px;
        }

        .guide-card {
            background: rgba(255, 255, 255, 0.8);
            border-radius: var(--radius-xl);
            padding: 32px;
            border: 1px solid var(--border);
        }

        .steps {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .step {
            display: flex;
            gap: 14px;
            padding: 16px;
            background: #f8fafc;
            border-radius: var(--radius-lg);
        }

        .step span {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--accent);
            color: #1a1a1a;
            font-weight: 700;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .step p {
            margin: 0;
        }

        .guide-card ul {
            margin: 18px 0 0 18px;
            color: var(--muted);
            line-height: 1.7;
        }

        footer {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 32px 60px;
            color: var(--muted);
        }

        footer .footer-inner {
            border-top: 1px solid var(--border);
            padding-top: 32px;
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            justify-content: space-between;
        }

        @media (max-width: 1024px) {
            .hero,
            .map-layout,
            .guide-layout {
                grid-template-columns: 1fr;
            }

            section {
                padding: 36px;
            }
        }

        @media (max-width: 720px) {
            nav .nav-links {
                display: none;
            }

            main {
                padding: 40px 20px 80px;
            }

            section {
                padding: 28px;
            }

            .filter-panel {
                grid-template-columns: 1fr;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .hero-media {
                min-height: 240px;
            }
        }

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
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
                <a href="trip-guides.php">Trip Guide</a>
                <a class="active" href="maps.php">Maps</a>
            </div>
            <div class="nav-actions">
                <?php if ($user_logged_in): ?>
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div style="text-align: right;">
                            <div style="font-weight: 600; color: var(--brand);"><?php echo htmlspecialchars($user_name); ?></div>
                            <div style="font-size: 0.85rem; color: var(--muted);"><?php echo htmlspecialchars($user_email); ?></div>
                        </div>
                        <a href="user-dashboard-full.php" class="ghost-btn">Dashboard</a>
                        <a href="auth/logout.php" class="ghost-btn">Keluar</a>
                    </div>
                <?php else: ?>
                    <a class="ghost-btn" href="trip-guides.php">Trip Guide</a>
                    <a class="primary-btn" href="login.html">Masuk</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main>
        <section class="hero">
            <div>
                <span class="eyebrow">Live explorer</span>
                <h1>Peta interaktif Kabupaten Sikka.</h1>
                <p>Temukan garis pantai Maumere, desa adat, hingga spot diving favorit dalam satu interface hasil konversi desain Explore Sikka dari Figma.</p>
                <div class="hero-cta">
                    <a class="primary-btn" href="#map">Lihat Peta</a>
                    <a class="ghost-btn" href="#list">Lihat Daftar</a>
                </div>
            </div>
            <div class="hero-media">
                <img src="asets/Maumere, nusa tenggara timur.jpeg" alt="Panorama Maumere">
                <span class="tag">Maumere Coastline</span>
            </div>
        </section>

        <section>
            <span class="eyebrow">Filter</span>
            <h2>Kurasi destinasi sesuai mood.</h2>
            <div class="filter-panel">
                <div>
                    <label for="type">Tipe lokasi</label>
                    <select id="type">
                        <option>Pantai</option>
                        <option>Desa Adat</option>
                        <option>Penginapan</option>
                        <option>Kuliner</option>
                    </select>
                </div>
                <div>
                    <label for="vibe">Mood / vibe</label>
                    <select id="vibe">
                        <option>Sunset</option>
                        <option>Diving</option>
                        <option>Cultural</option>
                        <option>Family trip</option>
                    </select>
                </div>
                <div>
                    <label for="distance">Radius dari pusat kota</label>
                    <select id="distance">
                        <option>< 10 km</option>
                        <option>10 - 25 km</option>
                        <option>25 - 50 km</option>
                        <option>50+ km</option>
                    </select>
                </div>
                <div>
                    <label for="time">Durasi ideal</label>
                    <select id="time">
                        <option>Half day</option>
                        <option>One day</option>
                        <option>Weekend</option>
                    </select>
                </div>
                <button type="button">Update results</button>
            </div>
        </section>

        <section class="map-layout" id="map">
            <div class="list-panel" id="list">
                <article class="list-card">
                    <small>01</small>
                    <h3>Pantai Koka</h3>
                    <p>Double beach dengan air sebening kristal, cocok untuk snorkeling ringan dan foto editorial.</p>
                    <div class="meta">
                        <span>30 km • selatan</span>
                        <span>Sunrise spot</span>
                    </div>
                </article>
                <article class="list-card">
                    <small>02</small>
                    <h3>Pulau Pangabatang</h3>
                    <p>Pulau pasir timbul dengan terumbu warna-warni. Liveaboard harian favorit di Figma prototype.</p>
                    <div class="meta">
                        <span>45 menit speedboat</span>
                        <span>Diving / snorkeling</span>
                    </div>
                </article>
                <article class="list-card">
                    <small>03</small>
                    <h3>Desa Adat Doka</h3>
                    <p>Rumah adat Sikka, workshop tenun ikat, serta kopi lokal di lereng bukit.</p>
                    <div class="meta">
                        <span>18 km • barat</span>
                        <span>Cultural walk</span>
                    </div>
                </article>
                <article class="list-card">
                    <small>04</small>
                    <h3>Capa Hotel Rooftop</h3>
                    <p>Hotel boutique dengan panorama Teluk Maumere untuk fine dining sunset.</p>
                    <div class="meta">
                        <span>4 km • pusat kota</span>
                        <span>Gastronomy</span>
                    </div>
                </article>
            </div>
            <div class="map-embed">
                <iframe title="Map Explore Sikka" loading="lazy" allowfullscreen src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126792.42914833645!2d122.1373421546738!3d-8.612687137405077!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2da50cf7b2dca3b9%3A0x98644e758c77648d!2sMaumere%2C%20Sikka%20Regency%2C%20East%20Nusa%20Tenggara!5e0!3m2!1sen!2sid!4v1700000000000"></iframe>
            </div>
        </section>

        <section>
            <span class="eyebrow">Detail Insight</span>
            <h2>Data cepat sebelum berangkat.</h2>
            <div class="detail-grid">
                <article class="detail-card">
                    <strong>Transport highlight</strong>
                    <p>Rental motor & mobil tersedia di bandara Frans Seda, akses mudah menuju spot kota.</p>
                </article>
                <article class="detail-card">
                    <strong>Cuaca & musim</strong>
                    <p>Musim kering Apr–Sep paling aman untuk island hopping; musim hujan cocok untuk wisata budaya.</p>
                </article>
                <article class="detail-card">
                    <strong>Tips lokal</strong>
                    <p>Selalu konfirmasi jadwal kapal & sewa guide warga setempat, sesuai insight dari Figma prototype.</p>
                </article>
            </div>
        </section>

        <section id="guide">
            <span class="eyebrow">Trip Guide</span>
            <h2>Langkah menyusun rute via Maps Explore.</h2>
            <div class="guide-layout">
                <div class="guide-card">
                    <h3>Workflow perjalanan</h3>
                    <div class="steps">
                        <div class="step">
                            <span>1</span>
                            <div>
                                <strong>Filter tujuan</strong>
                                <p>Gunakan panel filter di atas untuk sesuaikan mood & jarak.</p>
                            </div>
                        </div>
                        <div class="step">
                            <span>2</span>
                            <div>
                                <strong>Pilih highlight</strong>
                                <p>Klik daftar kiri untuk catat koordinat atau catatan penting.</p>
                            </div>
                        </div>
                        <div class="step">
                            <span>3</span>
                            <div>
                                <strong>Sinkron dengan itinerary</strong>
                                <p>Gabungkan dengan itinerary 3 hari di halaman utama.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="guide-card">
                    <h3>Checklist lapangan</h3>
                    <ul>
                        <li>Unduh peta offline untuk area Sikka.</li>
                        <li>Pastikan kontak operator lokal tersimpan.</li>
                        <li>Gunakan jam fleksibel untuk mengantisipasi cuaca.</li>
                        <li>Utamakan eco-travel: minim sampah plastik.</li>
                    </ul>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-inner">
            <span>© 2025 Explore Sikka. Map view inspired by Figma prototype.</span>
            <div>
                <a href="index.html">Beranda</a> •
                <a href="maps.php">Maps</a>
            </div>
        </div>
    </footer>
    <script>
        const mapRevealTargets = document.querySelectorAll('section, .list-card, .detail-card, .guide-card, .card, .filter-panel > div, .filter-panel button');
        const mapObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    mapObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 });

        mapRevealTargets.forEach(el => {
            el.classList.add('reveal');
            mapObserver.observe(el);
        });
    </script>
</body>
</html>


