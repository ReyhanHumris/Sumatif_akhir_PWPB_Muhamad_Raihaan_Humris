<?php
require_once 'config/session.php';
require_once 'config/settings.php';
requireAdminLogin();
$admin_name = getCurrentUserName();
$theme_mode = getThemeMode();
?>
<!DOCTYPE html>
<html lang="id" data-theme="<?php echo htmlspecialchars($theme_mode); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard • Explore Sikka</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="theme.css">
    <style>
        :root {
            --bg: #f7f7f8;
            --panel: #ffffff;
            --panel-muted: #f2f4f7;
            --border: rgba(15, 23, 42, 0.08);
            --text: #0f172a;
            --muted: #5f6b7c;
            --brand: #1b4332;
            --accent: #ffb703;
            --radius-xl: 28px;
            --radius-lg: 22px;
            --shadow: 0 25px 35px rgba(15, 23, 42, 0.12);
        }

        html {
            scroll-behavior: smooth;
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
            min-height: 100vh;
        }

        img {
            display: block;
            max-width: 100%;
        }

        nav {
            position: sticky;
            top: 0;
            z-index: 20;
            background: rgba(247, 247, 248, 0.9);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
        }

        .nav-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 36px;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--brand);
        }

        .brand img {
            width: 46px;
        }

        .nav-links {
            display: flex;
            gap: 26px;
            color: var(--muted);
            font-weight: 500;
        }

        .nav-links a {
            color: inherit;
            text-decoration: none;
        }

        .nav-actions {
            display: flex;
            gap: 12px;
        }

        .ghost-btn,
        .primary-btn {
            padding: 10px 22px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--text);
            font-weight: 600;
            cursor: pointer;
        }

        .primary-btn {
            background: var(--brand);
            color: white;
            border: none;
            box-shadow: var(--shadow);
        }

        .dashboard {
            max-width: 1280px;
            margin: 40px auto 80px;
            display: grid;
            grid-template-columns: 240px 1fr;
            gap: 28px;
            padding: 0 32px;
        }

        .side-nav {
            background: var(--panel);
            border-radius: var(--radius-xl);
            border: 1px solid var(--border);
            padding: 28px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .side-nav button {
            border: none;
            background: var(--panel-muted);
            color: var(--muted);
            padding: 12px 16px;
            border-radius: var(--radius-lg);
            font-weight: 600;
            text-align: left;
            cursor: pointer;
            transition: 0.2s;
        }

        .side-nav button.active,
        .side-nav button:hover {
            background: rgba(27, 67, 50, 0.12);
            color: var(--brand);
        }

        .content {
            display: flex;
            flex-direction: column;
            gap: 28px;
        }

        section.view {
            background: var(--panel);
            border-radius: var(--radius-xl);
            border: 1px solid var(--border);
            padding: 32px;
            display: none;
        }

        section.view.active {
            display: block;
        }

        .view-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
        }

        .view-header h2 {
            font-size: 1.8rem;
        }

        .stat-grid {
            margin-top: 28px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 18px;
        }

        .stat-card {
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 20px;
        }

        .stat-card span {
            display: block;
            color: var(--muted);
            font-size: 0.9rem;
        }

        .stat-card strong {
            font-size: 2rem;
            display: block;
            margin-top: 10px;
        }

        .grid-two {
            margin-top: 32px;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 340px);
            gap: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
        }

        th, td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
            text-align: left;
        }

        th {
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
            color: var(--muted);
        }

        .pill {
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .pill-live { background: rgba(43, 201, 151, 0.15); color: #178f66; }
        .pill-review { background: rgba(255, 183, 3, 0.18); color: var(--accent); }
        .pill-draft { background: rgba(15, 23, 42, 0.08); color: var(--muted); }

        .activity {
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .activity-item span {
            color: var(--muted);
            font-size: 0.85rem;
        }

        .destinations-grid,
        .itinerary-grid,
        .users-grid {
            margin-top: 28px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .card {
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 20px;
            background: var(--panel-muted);
        }

        .card h3 {
            margin-bottom: 10px;
        }

        form.settings {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 24px;
        }

        label {
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 6px;
            display: block;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 14px 16px;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            font-family: inherit;
            font-size: 1rem;
            background: #fff;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        footer {
            max-width: 1280px;
            margin: 0 auto 60px;
            padding: 0 32px;
            color: var(--muted);
            font-size: 0.9rem;
            text-align: center;
        }

        @media (max-width: 960px) {
            .dashboard {
                grid-template-columns: 1fr;
            }

            .side-nav {
                flex-direction: row;
                flex-wrap: wrap;
            }
        }

        @media (max-width: 720px) {
            nav .nav-links {
                display: none;
            }

            .nav-inner {
                padding: 18px 20px;
            }

            .dashboard {
                padding: 0 20px;
            }

            section.view {
                padding: 24px;
            }

            .grid-two {
                grid-template-columns: 1fr;
            }
        }

        .reveal {
            opacity: 0;
            transform: translateY(25px);
            transition: opacity 0.7s ease, transform 0.7s ease;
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
            <div class="brand">
                <img src="asets/Logo.png" alt="Explore Sikka">
                Explore Sikka Admin
            </div>
            <div class="nav-links">
                <a href="index.html">Beranda</a>
                <a href="maps.html">Maps</a>
                <a href="login.html">User Login</a>
            </div>
            <div class="nav-actions">
                <span style="color: var(--muted); font-weight: 600;"><?php echo htmlspecialchars($admin_name); ?></span>
                <button class="ghost-btn" onclick="location.href='auth/logout.php'">Keluar</button>
                <button class="primary-btn">Tambah Data</button>
            </div>
        </div>
    </nav>

    <div class="dashboard">
        <aside class="side-nav">
            <button class="active" data-view="overview">Dashboard</button>
            <button data-view="destinations">Destinasi</button>
            <button data-view="itinerary">Itinerary</button>
            <a href="admin-users.php" style="border: none; background: var(--panel-muted); color: var(--muted); padding: 12px 16px; border-radius: var(--radius-lg); font-weight: 600; text-align: left; cursor: pointer; text-decoration: none; display: block;">Kelola User</a>
            <button data-view="settings">Pengaturan</button>
        </aside>

        <div class="content">
            <section class="view active" id="overview">
                <div class="view-header">
                    <div>
                        <p class="muted">Selamat datang kembali</p>
                        <h2>Ringkasan Operasional</h2>
                    </div>
                    <button class="ghost-btn">Ekspor laporan</button>
                </div>
                <div class="stat-grid">
                    <div class="stat-card">
                        <span>Destinasi live</span>
                        <strong>48</strong>
                        <small style="color: var(--brand);">+3 minggu ini</small>
                    </div>
                    <div class="stat-card">
                        <span>Itinerary kurasi</span>
                        <strong>17</strong>
                        <small style="color: var(--accent);">2 menunggu review</small>
                    </div>
                    <div class="stat-card">
                        <span>Permintaan privat</span>
                        <strong>12</strong>
                        <small style="color: var(--muted);">4 diproses</small>
                    </div>
                    <div class="stat-card">
                        <span>Aktivitas pengguna</span>
                        <strong>1.2K</strong>
                        <small style="color: var(--muted);">+18% bulan ini</small>
                    </div>
                </div>
                <div class="grid-two">
                    <div class="table-wrapper">
                        <div class="view-header" style="margin-bottom: 12px;">
                            <h3>Destinasi terbaru</h3>
                            <button class="ghost-btn">Kelola</button>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Update</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Pantai Koka</td>
                                    <td>Pantai</td>
                                    <td><span class="pill pill-live">Live</span></td>
                                    <td>18 Nov 2025</td>
                                </tr>
                                <tr>
                                    <td>Desa Adat Doka</td>
                                    <td>Budaya</td>
                                    <td><span class="pill pill-review">Review</span></td>
                                    <td>17 Nov 2025</td>
                                </tr>
                                <tr>
                                    <td>Pulau Pangabatang</td>
                                    <td>Bahari</td>
                                    <td><span class="pill pill-live">Live</span></td>
                                    <td>16 Nov 2025</td>
                                </tr>
                                <tr>
                                    <td>Capa Hotel</td>
                                    <td>Akomodasi</td>
                                    <td><span class="pill pill-draft">Draft</span></td>
                                    <td>15 Nov 2025</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="activity">
                        <h3>Aktivitas terbaru</h3>
                        <div class="activity-item">
                            <strong>Itinerary Sunrise diterbitkan</strong>
                            <span>10 menit lalu • oleh Nia</span>
                        </div>
                        <div class="activity-item">
                            <strong>Permintaan privat #124 disetujui</strong>
                            <span>32 menit lalu • oleh Andre</span>
                        </div>
                        <div class="activity-item">
                            <strong>Update foto Pantai Koka</strong>
                            <span>1 jam lalu • oleh Admin</span>
                        </div>
                        <div class="activity-item">
                            <strong>Buat destinasi Bukit Tanjung</strong>
                            <span>2 jam lalu • menunggu review</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="view" id="destinations">
                <div class="view-header">
                    <h2>Manajemen Destinasi</h2>
                    <button class="primary-btn">Destinasi Baru</button>
                </div>
                <p class="muted">Sinkron dengan data dari Figma: highlight pantai, desa adat, dan hotel favorit.</p>
                <div class="destinations-grid">
                    <article class="card">
                        <h3>Pantai Koka</h3>
                        <p>Double beach dengan pasir putih. Pastikan stok foto sunrise diperbarui.</p>
                        <small>Status: <span class="pill pill-live">Live</span></small>
                    </article>
                    <article class="card">
                        <h3>Pulau Pangabatang</h3>
                        <p>Trip liveaboard favorit. Update kuota kapal & operator.</p>
                        <small>Status: <span class="pill pill-live">Live</span></small>
                    </article>
                    <article class="card">
                        <h3>Desa Doka</h3>
                        <p>Workshop tenun ikat. Tambah jadwal pertunjukan mingguan.</p>
                        <small>Status: <span class="pill pill-review">Review</span></small>
                    </article>
                    <article class="card">
                        <h3>Capa Hotel</h3>
                        <p>Partner akomodasi. Konfirmasi promo akhir tahun.</p>
                        <small>Status: <span class="pill pill-draft">Draft</span></small>
                    </article>
                </div>
                <table style="margin-top: 32px;">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Kurator</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Pantai Koka</td>
                            <td>Pantai</td>
                            <td>Andre</td>
                            <td><span class="pill pill-live">Live</span></td>
                            <td><button class="ghost-btn">Edit</button></td>
                        </tr>
                        <tr>
                            <td>Watublapi</td>
                            <td>Budaya</td>
                            <td>Nia</td>
                            <td><span class="pill pill-review">Review</span></td>
                            <td><button class="ghost-btn">Review</button></td>
                        </tr>
                        <tr>
                            <td>Bukit Tanjung</td>
                            <td>Sunset</td>
                            <td>Reno</td>
                            <td><span class="pill pill-draft">Draft</span></td>
                            <td><button class="ghost-btn">Publikasikan</button></td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <section class="view" id="itinerary">
                <div class="view-header">
                    <h2>Studio Itinerary</h2>
                    <button class="primary-btn">Tambah Paket</button>
                </div>
                <p class="muted">Struktur 3 hari hasil adaptasi dari desain Explore Sikka.</p>
                <div class="itinerary-grid">
                    <article class="card">
                        <h3>Signature 3D2N</h3>
                        <ul style="color: var(--muted); line-height: 1.7;">
                            <li>Day 1: City walk Maumere</li>
                            <li>Day 2: Pangabatang & Koka</li>
                            <li>Day 3: Desa Adat + Flight</li>
                        </ul>
                    </article>
                    <article class="card">
                        <h3>Dive & Culture</h3>
                        <p>Gabungan snorkeling spot & workshop tenun untuk fotografer.</p>
                        <span class="pill pill-review">Review</span>
                    </article>
                    <article class="card">
                        <h3>Family Weekend</h3>
                        <p>Destinasi aman anak, kuliner, dan hotel bintang empat.</p>
                        <span class="pill pill-live">Live</span>
                    </article>
                </div>
                <table style="margin-top: 32px;">
                    <thead>
                        <tr>
                            <th>Nama Paket</th>
                            <th>Durasi</th>
                            <th>Kurator</th>
                            <th>Status</th>
                            <th>Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>3D2N Signature</td>
                            <td>3 hari</td>
                            <td>Admin</td>
                            <td><span class="pill pill-live">Live</span></td>
                            <td>18 Nov</td>
                        </tr>
                        <tr>
                            <td>Sunrise & Sunset</td>
                            <td>2 hari</td>
                            <td>Nadia</td>
                            <td><span class="pill pill-review">Review</span></td>
                            <td>17 Nov</td>
                        </tr>
                        <tr>
                            <td>Eco Camping</td>
                            <td>3 hari</td>
                            <td>Reno</td>
                            <td><span class="pill pill-draft">Draft</span></td>
                            <td>16 Nov</td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <section class="view" id="users">
                <div class="view-header">
                    <h2>Pengguna & Kurator</h2>
                    <button class="ghost-btn">Undang Kurator</button>
                </div>
                <p class="muted">Pantau kurator lokal dan traveler aktif.</p>
                <div class="users-grid">
                    <article class="card">
                        <h3>Nia • Kurator</h3>
                        <p>Fokus budaya & tenun. 12 itinerary aktif.</p>
                        <span class="pill pill-live">Aktif</span>
                    </article>
                    <article class="card">
                        <h3>Andre • Ops</h3>
                        <p>Handle itinerary dan liveaboard. 6 review pending.</p>
                        <span class="pill pill-review">On duty</span>
                    </article>
                    <article class="card">
                        <h3>Reno • Fotografer</h3>
                        <p>Menjaga quality asset destinasi baru.</p>
                        <span class="pill pill-live">Aktif</span>
                    </article>
                </div>
                <table style="margin-top: 30px;">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Peran</th>
                            <th>Destinasi diurus</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Nia</td>
                            <td>Kurator Budaya</td>
                            <td>8</td>
                            <td><span class="pill pill-live">Aktif</span></td>
                        </tr>
                        <tr>
                            <td>Andre</td>
                            <td>Ops Lapangan</td>
                            <td>5</td>
                            <td><span class="pill pill-live">Aktif</span></td>
                        </tr>
                        <tr>
                            <td>Marina</td>
                            <td>Partnership</td>
                            <td>3</td>
                            <td><span class="pill pill-review">Onboarding</span></td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <section class="view" id="settings">
                <div class="view-header">
                    <h2>Pengaturan Panel</h2>
                    <button class="primary-btn">Simpan</button>
                </div>
                <p class="muted">Atur info umum, jam operasional, dan preferensi email sesuai tema Explore Sikka.</p>
                <form class="settings">
                    <div>
                        <label for="brand-name">Nama Brand</label>
                        <input id="brand-name" type="text" value="Explore Sikka Admin">
                    </div>
                    <div>
                        <label for="timezone">Zona waktu</label>
                        <select id="timezone">
                            <option>WITA (UTC+8)</option>
                            <option>WIB (UTC+7)</option>
                            <option>WIT (UTC+9)</option>
                        </select>
                    </div>
                    <div>
                        <label for="support-email">Email support</label>
                        <input id="support-email" type="email" value="support@exploresikka.id">
                    </div>
                    <div>
                        <label for="themeSelect">Tema</label>
                        <select id="themeSelect">
                            <option value="light">Mode Terang</option>
                            <option value="dark">Mode Gelap</option>
                        </select>
                        <small id="themeStatus" style="display:block;margin-top:8px;color:var(--muted);"></small>
                    </div>
                    <div style="grid-column: span 2;">
                        <label for="announcement">Pengumuman</label>
                        <textarea id="announcement" placeholder="Pesan singkat untuk tim kurator"></textarea>
                    </div>
                </form>
            </section>
        </div>
    </div>

    <footer>© 2025 Explore Sikka Admin. UI ini mengikuti tema halaman utama.</footer>

    <script>
        const buttons = document.querySelectorAll('.side-nav button');
        const views = document.querySelectorAll('.view');

        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                buttons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const target = btn.dataset.view;
                views.forEach(view => {
                    view.classList.toggle('active', view.id === target);
                });
            });
        });

        const adminRevealTargets = document.querySelectorAll('section.view, .stat-card, .card, .side-nav button, nav, footer');
        const adminObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    adminObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 });

        adminRevealTargets.forEach(el => {
            el.classList.add('reveal');
            adminObserver.observe(el);
        });

        const themeSelect = document.getElementById('themeSelect');
        const themeStatus = document.getElementById('themeStatus');
        if (themeSelect) {
            themeSelect.value = document.documentElement.dataset.theme || 'light';
            themeSelect.addEventListener('change', async () => {
                const selected = themeSelect.value;
                themeStatus.textContent = 'Menyimpan preferensi tema...';
                themeSelect.disabled = true;

                try {
                    const formData = new FormData();
                    formData.append('theme', selected);
                    const response = await fetch('api/update-theme.php', {
                        method: 'POST',
                        body: formData
                    });

                    const data = await response.json();
                    if (!data.success) {
                        throw new Error(data.message || 'Gagal memperbarui tema');
                    }

                    document.documentElement.setAttribute('data-theme', selected);
                    themeStatus.textContent = 'Tema diperbarui untuk seluruh situs.';
                } catch (error) {
                    themeStatus.textContent = `Error: ${error.message}`;
                    themeSelect.value = document.documentElement.dataset.theme || 'light';
                } finally {
                    themeSelect.disabled = false;
                }
            });
        }
    </script>
</body>
</html>

