<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php?error=unauthorized');
    exit;
}

require_once __DIR__ . '/../config/database.php';

// Handle delete user
if (isset($_GET['delete_id'])) {
    $id = (int) $_GET['delete_id'];
    if ($id > 0 && $id != $_SESSION['user_id']) { // Prevent deleting own account
        $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$id]);
        header('Location: manage-account.php?message=deleted');
        exit;
    }
}

// Handle update user status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_status') {
    $id = (int) ($_POST['user_id'] ?? 0);
    $status = $_POST['status'] ?? 'active';
    
    if ($id > 0 && in_array($status, ['active', 'inactive'])) {
        $stmt = $pdo->prepare('UPDATE users SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
        header('Location: manage-account.php?message=status_updated');
        exit;
    }
}

// Handle update user role
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_role') {
    $id = (int) ($_POST['user_id'] ?? 0);
    $role = $_POST['role'] ?? 'user';
    
    if ($id > 0 && in_array($role, ['admin', 'user'])) {
        $stmt = $pdo->prepare('UPDATE users SET role = ? WHERE id = ?');
        $stmt->execute([$role, $id]);
        header('Location: manage-account.php?message=role_updated');
        exit;
    }
}

// Fetch all users
$usersList = $pdo->query('SELECT * FROM users ORDER BY created_at DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Account - Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f7fa 0%, #e8edf2 100%);
            color: #1a202c;
            line-height: 1.6;
        }

        .container {
            flex: 1;
            max-width: 1400px;
            margin: 0 auto;
            padding: 48px 32px;
            width: 100%;
        }

        .page-header {
            margin-bottom: 48px;
            padding-bottom: 24px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }

        .page-header h1 {
            font-size: 42px;
            color: #1a202c;
            margin-bottom: 12px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .page-header p {
            color: #64748b;
            font-size: 17px;
            font-weight: 400;
            letter-spacing: -0.2px;
        }

        .card {
            background: #ffffff;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08), 0 8px 32px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(0, 0, 0, 0.04);
            margin-bottom: 32px;
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 12px 40px rgba(0, 0, 0, 0.06);
        }

        .card h2 {
            font-size: 22px;
            color: #1a202c;
            margin-bottom: 32px;
            font-weight: 600;
            letter-spacing: -0.3px;
        }

        .alert {
            padding: 16px 22px;
            border-radius: 10px;
            margin-bottom: 32px;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: -0.1px;
            border: 1px solid;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-color: #6ee7b7;
        }

        .table-container {
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }

        thead {
            background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%);
        }

        thead th {
            padding: 12px 16px;
            text-align: left;
            color: #ffffff;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        tbody tr {
            border-bottom: 1px solid #e2e8f0;
            transition: all 0.15s ease;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody td {
            padding: 12px 16px;
            color: #475569;
            font-size: 13px;
            font-weight: 400;
        }

        tbody td strong {
            color: #1a202c;
            font-weight: 600;
        }

        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: -0.05px;
            margin-top: 6px;
        }

        .badge-admin {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-user {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-active {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn {
            padding: 8px 18px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
            letter-spacing: -0.1px;
        }

        .btn-sm {
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 500;
        }

        .btn-danger {
            background: #dc2626;
            color: #fff;
            border: 1px solid #dc2626;
        }

        .btn-danger:hover {
            background: #b91c1c;
            border-color: #b91c1c;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        .btn-danger:active {
            transform: translateY(0);
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        select {
            padding: 8px 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            color: #1a202c;
            transition: all 0.2s ease;
        }

        select:hover {
            border-color: #cbd5e1;
        }

        select:focus {
            outline: none;
            border-color: #1a202c;
            box-shadow: 0 0 0 3px rgba(26, 32, 44, 0.08);
        }

        select:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .select-wrapper {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: #94a3b8;
        }

        .empty-state p {
            font-size: 16px;
            font-weight: 500;
        }

        .stats-badge {
            display: inline-block;
            padding: 6px 14px;
            background: #f1f5f9;
            color: #475569;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-left: 12px;
            letter-spacing: -0.1px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 24px 16px;
            }

            .page-header h1 {
                font-size: 32px;
            }

            .page-header p {
                font-size: 15px;
            }

            .card {
                padding: 24px 20px;
            }

            .table-container {
                font-size: 13px;
            }

            thead th,
            tbody td {
                padding: 14px 12px;
                font-size: 12px;
            }

            .action-buttons {
                flex-direction: column;
                gap: 6px;
            }

            .btn-sm {
                width: 100%;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .page-header h1 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <div class="container">
        <div class="page-header">
            <h1>Manage Account</h1>
            <p>Kelola semua akun pengguna sistem</p>
        </div>

        <?php if (isset($_GET['message'])): ?>
        <div class="alert alert-success">
            <?php 
            if ($_GET['message'] === 'deleted') {
                echo 'Akun berhasil dihapus';
            } elseif ($_GET['message'] === 'status_updated') {
                echo 'Status akun berhasil diupdate';
            } elseif ($_GET['message'] === 'role_updated') {
                echo 'Role akun berhasil diupdate';
            }
            ?>
        </div>
        <?php endif; ?>

        <div class="card">
            <h2>
                Daftar Semua Akun
                <span class="stats-badge"><?php echo count($usersList); ?> Users</span>
            </h2>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Nama Lengkap</th>
                            <th>No. Telepon</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Terdaftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($usersList)): ?>
                        <tr>
                            <td colspan="9" class="empty-state">
                                <p>Belum ada data pengguna</p>
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($usersList as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone'] ?? '-'); ?></td>
                            <td>
                                <div class="select-wrapper">
                                    <form method="post" style="display: inline;">
                                        <input type="hidden" name="action" value="update_role">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        <select name="role" onchange="this.form.submit()" <?php echo ($user['id'] == $_SESSION['user_id']) ? 'disabled' : ''; ?>>
                                            <option value="admin" <?php echo ($user['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                                            <option value="user" <?php echo ($user['role'] === 'user') ? 'selected' : ''; ?>>User</option>
                                        </select>
                                    </form>
                                    <span class="badge <?php echo ($user['role'] === 'admin') ? 'badge-admin' : 'badge-user'; ?>">
                                        <?php echo strtoupper($user['role']); ?>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="select-wrapper">
                                    <form method="post" style="display: inline;">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        <select name="status" onchange="this.form.submit()" <?php echo ($user['id'] == $_SESSION['user_id']) ? 'disabled' : ''; ?>>
                                            <option value="active" <?php echo ($user['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                                            <option value="inactive" <?php echo ($user['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                        </select>
                                    </form>
                                    <span class="badge <?php echo ($user['status'] === 'active') ? 'badge-active' : 'badge-inactive'; ?>">
                                        <?php echo strtoupper($user['status']); ?>
                                    </span>
                                </div>
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($user['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                    <a class="btn btn-danger btn-sm" href="?delete_id=<?php echo $user['id']; ?>" onclick="return confirm('Hapus akun ini?')">Hapus</a>
                                    <?php else: ?>
                                    <span style="font-size: 12px; color: #94a3b8; font-weight: 500;">Akun Anda</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>