<?php
require_once 'config/session.php';
require_once 'config/database.php';
require_once 'config/settings.php';
requireAdminLogin();

$admin_name = getCurrentUserName();
$theme_mode = getThemeMode();

// Get all users
$conn = getDBConnection();
$search = $_GET['search'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;

if ($search) {
    $stmt = $conn->prepare("SELECT id, name, email, created_at FROM users WHERE name LIKE ? OR email LIKE ? ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $search_term = "%$search%";
    $stmt->bind_param("ssii", $search_term, $search_term, $per_page, $offset);
} else {
    $stmt = $conn->prepare("SELECT id, name, email, created_at FROM users ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $per_page, $offset);
}
$stmt->execute();
$users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Get total count
if ($search) {
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM users WHERE name LIKE ? OR email LIKE ?");
    $search_term = "%$search%";
    $stmt->bind_param("ss", $search_term, $search_term);
} else {
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM users");
}
$stmt->execute();
$total_users = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$total_pages = ceil($total_users / $per_page);
$conn->close();
?>
<!DOCTYPE html>
<html lang="id" data-theme="<?php echo htmlspecialchars($theme_mode); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User • Admin Explore Sikka</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="theme.css">
    <style>
        :root {
            --bg: #f7f7f8;
            --panel: #ffffff;
            --brand: #1b4332;
            --accent: #ffb703;
            --text: #0f172a;
            --muted: #5f6b7c;
            --border: rgba(15, 23, 42, 0.08);
            --radius-xl: 28px;
            --radius-lg: 22px;
            --shadow: 0 25px 35px rgba(15, 23, 42, 0.12);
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

        .nav-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .ghost-btn, .primary-btn {
            padding: 10px 22px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--text);
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        .primary-btn {
            background: var(--brand);
            color: white;
            border: none;
        }

        .container {
            max-width: 1280px;
            margin: 40px auto 80px;
            padding: 0 32px;
        }

        .page-header {
            background: var(--panel);
            border-radius: var(--radius-xl);
            border: 1px solid var(--border);
            padding: 32px;
            margin-bottom: 28px;
        }

        .page-header h1 {
            font-size: 2rem;
            margin-bottom: 8px;
        }

        .page-header p {
            color: var(--muted);
        }

        .search-bar {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
        }

        .search-bar input {
            flex: 1;
            padding: 14px 18px;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            font-family: inherit;
            font-size: 1rem;
        }

        .search-bar button {
            padding: 14px 28px;
            border-radius: var(--radius-lg);
            border: none;
            background: var(--brand);
            color: white;
            font-weight: 600;
            cursor: pointer;
        }

        .users-table {
            background: var(--panel);
            border-radius: var(--radius-xl);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 16px 20px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        th {
            background: var(--bg);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            color: var(--muted);
        }

        tr:hover {
            background: var(--bg);
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-edit, .btn-delete {
            padding: 6px 12px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: transparent;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.2s;
        }

        .btn-edit {
            color: var(--brand);
        }

        .btn-edit:hover {
            background: rgba(27, 67, 50, 0.1);
        }

        .btn-delete {
            color: #dc2626;
        }

        .btn-delete:hover {
            background: rgba(220, 38, 38, 0.1);
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 24px;
        }

        .pagination a, .pagination span {
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid var(--border);
            text-decoration: none;
            color: var(--text);
        }

        .pagination .active {
            background: var(--brand);
            color: white;
            border-color: var(--brand);
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: var(--panel);
            border-radius: var(--radius-xl);
            padding: 32px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-content h2 {
            margin-bottom: 20px;
        }

        .modal-content form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .modal-content input {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid var(--border);
            font-family: inherit;
        }

        .modal-actions {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }

        @media (max-width: 720px) {
            .container {
                padding: 0 20px;
            }

            table {
                font-size: 0.9rem;
            }

            th, td {
                padding: 12px;
            }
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
            <div class="nav-actions">
                <span style="color: var(--muted);"><?php echo htmlspecialchars($admin_name); ?></span>
                <a href="admin-dashboard.php" class="ghost-btn">Dashboard</a>
                <a href="auth/logout.php" class="ghost-btn">Keluar</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>Kelola User</h1>
            <p>Total <?php echo $total_users; ?> user terdaftar</p>
        </div>

        <form method="GET" class="search-bar">
            <input type="text" name="search" placeholder="Cari nama atau email..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit"><i class="fas fa-search"></i> Cari</button>
        </form>

        <div class="users-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Tanggal Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($users) > 0): ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td>#<?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-edit" onclick="editUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['name'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($user['email'], ENT_QUOTES); ?>')">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button class="btn-delete" onclick="deleteUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['name'], ENT_QUOTES); ?>')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px; color: var(--muted);">
                                Tidak ada user ditemukan
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>">&laquo; Prev</a>
            <?php endif; ?>
            
            <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                <?php if ($i == $page): ?>
                    <span class="active"><?php echo $i; ?></span>
                <?php else: ?>
                    <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>">Next &raquo;</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <h2>Edit User</h2>
            <form id="editForm">
                <input type="hidden" id="editUserId" name="user_id">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Nama</label>
                    <input type="text" id="editUserName" name="name" required>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Email</label>
                    <input type="email" id="editUserEmail" name="email" required>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Password Baru (kosongkan jika tidak ingin mengubah)</label>
                    <input type="password" id="editUserPassword" name="password">
                </div>
                <div class="modal-actions">
                    <button type="submit" class="primary-btn">Simpan</button>
                    <button type="button" class="ghost-btn" onclick="closeModal()">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editUser(id, name, email) {
            document.getElementById('editUserId').value = id;
            document.getElementById('editUserName').value = name;
            document.getElementById('editUserEmail').value = email;
            document.getElementById('editUserPassword').value = '';
            document.getElementById('editModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('editModal').classList.remove('active');
        }

        function deleteUser(id, name) {
            if (confirm('Apakah Anda yakin ingin menghapus user "' + name + '"? Tindakan ini tidak dapat dibatalkan.')) {
                fetch('api/delete-user.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ user_id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }

        document.getElementById('editForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            try {
                const response = await fetch('api/update-user.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    closeModal();
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                alert('Terjadi kesalahan. Silakan coba lagi.');
            }
        });

        // Close modal on outside click
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>


