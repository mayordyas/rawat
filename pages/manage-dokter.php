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

// Create handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_dokter') {
    $nama_dokter = trim($_POST['nama_dokter'] ?? '');
    $spesialisasi = trim($_POST['spesialisasi'] ?? '');
    $no_str = trim($_POST['no_str'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $no_telp = trim($_POST['no_telp'] ?? '');
    $jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
    $jadwal_praktek = trim($_POST['jadwal_praktek'] ?? '');
    
    // Handle photo upload
    $foto = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['foto']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $newname = 'dokter_' . time() . '_' . uniqid() . '.' . $ext;
            $upload_dir = __DIR__ . '/../uploads/dokter/';
            
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $newname)) {
                $foto = $newname;
            }
        }
    }

    if ($nama_dokter !== '' && $no_str !== '' && in_array($jenis_kelamin, ['Laki-laki','Perempuan'], true)) {
        $stmt = $pdo->prepare('INSERT INTO dokter (nama_dokter, spesialisasi, no_str, alamat, no_telp, jenis_kelamin, jadwal_praktek, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$nama_dokter, $spesialisasi ?: null, $no_str, $alamat ?: null, $no_telp ?: null, $jenis_kelamin, $jadwal_praktek ?: null, $foto]);
        header('Location: manage-dokter.php?message=saved');
        exit;
    }
}

// Update handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_dokter') {
    $id_dokter = (int) ($_POST['id_dokter'] ?? 0);
    $nama_dokter = trim($_POST['nama_dokter'] ?? '');
    $spesialisasi = trim($_POST['spesialisasi'] ?? '');
    $no_str = trim($_POST['no_str'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $no_telp = trim($_POST['no_telp'] ?? '');
    $jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
    $jadwal_praktek = trim($_POST['jadwal_praktek'] ?? '');
    
    // Handle photo upload
    $foto = $_POST['foto_lama'] ?? null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['foto']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $newname = 'dokter_' . time() . '_' . uniqid() . '.' . $ext;
            $upload_dir = __DIR__ . '/../uploads/dokter/';
            
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $newname)) {
                // Delete old photo
                if ($foto && file_exists($upload_dir . $foto)) {
                    unlink($upload_dir . $foto);
                }
                $foto = $newname;
            }
        }
    }

    if ($id_dokter > 0 && $nama_dokter !== '' && $no_str !== '' && in_array($jenis_kelamin, ['Laki-laki','Perempuan'], true)) {
        $stmt = $pdo->prepare('UPDATE dokter SET nama_dokter = ?, spesialisasi = ?, no_str = ?, alamat = ?, no_telp = ?, jenis_kelamin = ?, jadwal_praktek = ?, foto = ? WHERE id_dokter = ?');
        $stmt->execute([$nama_dokter, $spesialisasi ?: null, $no_str, $alamat ?: null, $no_telp ?: null, $jenis_kelamin, $jadwal_praktek ?: null, $foto, $id_dokter]);
        header('Location: manage-dokter.php?message=updated');
        exit;
    }
}

// Delete handler
if (isset($_GET['delete_id'])) {
    $id = (int) $_GET['delete_id'];
    if ($id > 0) {
        $pdo->prepare('DELETE FROM dokter WHERE id_dokter = ?')->execute([$id]);
        header('Location: manage-dokter.php?message=deleted');
        exit;
    }
}

// Fetch dokter for edit
$editDokter = null;
if (isset($_GET['edit_id'])) {
    $id = (int) $_GET['edit_id'];
    $stmt = $pdo->prepare('SELECT * FROM dokter WHERE id_dokter = ?');
    $stmt->execute([$id]);
    $editDokter = $stmt->fetch();
}

// Fetch dokter list
$dokterList = [];
try {
    $dokterList = $pdo->query('SELECT * FROM dokter ORDER BY nama_dokter ASC')->fetchAll();
} catch (Throwable $e) {
    $dokterList = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Dokter - Admin Panel</title>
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

        .tabs {
            display: flex;
            gap: 12px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 12px 24px;
            background: #ffffff;
            color: #64748b;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            letter-spacing: -0.1px;
        }

        .tab-btn:hover {
            background: #f8fafc;
            color: #1a202c;
            border-color: #cbd5e1;
        }

        .tab-btn.active {
            background: #1a202c;
            color: #ffffff;
            border-color: #1a202c;
            box-shadow: 0 2px 8px rgba(26, 32, 44, 0.15);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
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

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #1a202c;
            margin-bottom: 10px;
            letter-spacing: -0.1px;
        }

        .form-group label span {
            color: #dc2626;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.2s ease;
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            color: #1a202c;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #94a3b8;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #1a202c;
            box-shadow: 0 0 0 3px rgba(26, 32, 44, 0.08);
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            letter-spacing: -0.1px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%);
            color: #fff;
            box-shadow: 0 2px 8px rgba(26, 32, 44, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(26, 32, 44, 0.3);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-secondary {
            background: #ffffff;
            color: #475569;
            border: 1.5px solid #e2e8f0;
        }

        .btn-secondary:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #1a202c;
        }

        .btn-sm {
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 500;
        }

        .btn-warning {
            background: #f59e0b;
            color: #fff;
            border: 1px solid #f59e0b;
        }

        .btn-warning:hover {
            background: #d97706;
            border-color: #d97706;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }

        .btn-warning:active {
            transform: translateY(0);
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
            padding: 4px 12px;
            border-radius: 16px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: -0.05px;
        }

        .badge-male {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-female {
            background: #fce7f3;
            color: #be185d;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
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

            .form-grid {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 24px 20px;
            }

            .table-container {
                font-size: 13px;
            }

            thead th,
            tbody td {
                padding: 10px 8px;
                font-size: 11px;
            }

            .action-buttons {
                flex-direction: column;
                gap: 6px;
            }

            .btn-sm {
                width: 100%;
                justify-content: center;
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
            <h1>Manage Dokter</h1>
            <p>Kelola data dokter - Tambah, Edit, dan Hapus</p>
        </div>

        <?php if (isset($_GET['message'])): ?>
        <div class="alert alert-success">
            <?php 
            if ($_GET['message'] === 'saved') {
                echo 'Data dokter berhasil ditambahkan';
            } elseif ($_GET['message'] === 'updated') {
                echo 'Data dokter berhasil diupdate';
            } elseif ($_GET['message'] === 'deleted') {
                echo 'Data dokter berhasil dihapus';
            }
            ?>
        </div>
        <?php endif; ?>

        <div class="tabs">
            <button class="tab-btn <?php echo !$editDokter ? 'active' : ''; ?>" onclick="switchTab('daftar')">Daftar Dokter</button>
            <button class="tab-btn <?php echo $editDokter ? 'active' : ''; ?>" onclick="switchTab('form')" id="formTabBtn"><?php echo $editDokter ? 'Edit Dokter' : 'Tambah Dokter'; ?></button>
        </div>

        <!-- Tab: Daftar Dokter -->
        <div id="tab-daftar" class="tab-content <?php echo !$editDokter ? 'active' : ''; ?>">
            <div class="card">
                <h2>
                    Daftar Semua Dokter
                    <span class="stats-badge"><?php echo count($dokterList); ?> Dokter</span>
                </h2>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Dokter</th>
                                <th>Spesialisasi</th>
                                <th>No. STR</th>
                                <th>Jenis Kelamin</th>
                                <th>No. Telepon</th>
                                <th>Jadwal Praktek</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($dokterList)): ?>
                            <tr>
                                <td colspan="8" class="empty-state">
                                    <p>Belum ada data dokter</p>
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($dokterList as $d): ?>
                            <tr>
                                <td><?php echo $d['id_dokter']; ?></td>
                                <td><strong><?php echo htmlspecialchars($d['nama_dokter']); ?></strong></td>
                                <td><?php echo htmlspecialchars($d['spesialisasi'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($d['no_str']); ?></td>
                                <td>
                                    <span class="badge <?php echo ($d['jenis_kelamin'] === 'Laki-laki') ? 'badge-male' : 'badge-female'; ?>">
                                        <?php echo htmlspecialchars($d['jenis_kelamin']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($d['no_telp'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($d['jadwal_praktek'] ?? '-'); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a class="btn btn-warning btn-sm" href="?edit_id=<?php echo $d['id_dokter']; ?>">Edit</a>
                                        <a class="btn btn-danger btn-sm" href="?delete_id=<?php echo $d['id_dokter']; ?>" onclick="return confirm('Hapus data dokter ini?')">Hapus</a>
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

        <!-- Tab: Form Dokter -->
        <div id="tab-form" class="tab-content <?php echo $editDokter ? 'active' : ''; ?>">
            <div class="card">
                <h2><?php echo $editDokter ? 'Edit Data Dokter' : 'Tambah Dokter Baru'; ?></h2>
                
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?php echo $editDokter ? 'update_dokter' : 'add_dokter'; ?>">
                    <?php if ($editDokter): ?>
                    <input type="hidden" name="id_dokter" value="<?php echo $editDokter['id_dokter']; ?>">
                    <input type="hidden" name="foto_lama" value="<?php echo htmlspecialchars($editDokter['foto'] ?? ''); ?>">
                    <?php endif; ?>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="nama_dokter">Nama Dokter <span>*</span></label>
                            <input type="text" id="nama_dokter" name="nama_dokter" placeholder="Dr. Nama Lengkap" value="<?php echo htmlspecialchars($editDokter['nama_dokter'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="spesialisasi">Spesialisasi</label>
                            <select id="spesialisasi" name="spesialisasi">
                                <option value="">Pilih Spesialisasi</option>
                                <option value="Dokter spesialis penyakit dalam" <?php echo (($editDokter['spesialisasi'] ?? '') === 'Dokter spesialis penyakit dalam') ? 'selected' : ''; ?>>Dokter spesialis penyakit dalam</option>
                                <option value="Dokter spesialis jantung dan pembuluh darah" <?php echo (($editDokter['spesialisasi'] ?? '') === 'Dokter spesialis jantung dan pembuluh darah') ? 'selected' : ''; ?>>Dokter spesialis jantung dan pembuluh darah</option>
                                <option value="Dokter spesialis THT (telinga, hidung, dan tenggorokan)" <?php echo (($editDokter['spesialisasi'] ?? '') === 'Dokter spesialis THT (telinga, hidung, dan tenggorokan)') ? 'selected' : ''; ?>>Dokter spesialis THT (telinga, hidung, dan tenggorokan)</option>
                                <option value="Dokter spesialis mata" <?php echo (($editDokter['spesialisasi'] ?? '') === 'Dokter spesialis mata') ? 'selected' : ''; ?>>Dokter spesialis mata</option>
                                <option value="Dokter spesialis paru" <?php echo (($editDokter['spesialisasi'] ?? '') === 'Dokter spesialis paru') ? 'selected' : ''; ?>>Dokter spesialis paru</option>
                                <option value="Dokter spesialis kulit dan kelamin" <?php echo (($editDokter['spesialisasi'] ?? '') === 'Dokter spesialis kulit dan kelamin') ? 'selected' : ''; ?>>Dokter spesialis kulit dan kelamin</option>
                                <option value="Dokter spesialis anak" <?php echo (($editDokter['spesialisasi'] ?? '') === 'Dokter spesialis anak') ? 'selected' : ''; ?>>Dokter spesialis anak</option>
                                <option value="Dokter spesialis saraf (neurolog)" <?php echo (($editDokter['spesialisasi'] ?? '') === 'Dokter spesialis saraf (neurolog)') ? 'selected' : ''; ?>>Dokter spesialis saraf (neurolog)</option>
                                <option value="Dokter spesialis bedah" <?php echo (($editDokter['spesialisasi'] ?? '') === 'Dokter spesialis bedah') ? 'selected' : ''; ?>>Dokter spesialis bedah</option>
                                <option value="Dokter spesialis ortopedi" <?php echo (($editDokter['spesialisasi'] ?? '') === 'Dokter spesialis ortopedi') ? 'selected' : ''; ?>>Dokter spesialis ortopedi</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="no_str">No. STR <span>*</span></label>
                            <input type="text" id="no_str" name="no_str" placeholder="Nomor Surat Tanda Registrasi" value="<?php echo htmlspecialchars($editDokter['no_str'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="jenis_kelamin">Jenis Kelamin <span>*</span></label>
                            <select id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">Pilih jenis kelamin</option>
                                <option value="Laki-laki" <?php echo (isset($editDokter) && $editDokter['jenis_kelamin'] === 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                                <option value="Perempuan" <?php echo (isset($editDokter) && $editDokter['jenis_kelamin'] === 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="no_telp">No. Telepon</label>
                            <input type="tel" id="no_telp" name="no_telp" placeholder="08xxxxxxxxxx" value="<?php echo htmlspecialchars($editDokter['no_telp'] ?? ''); ?>">
                        </div>

                        <div class="form-group">
                            <label for="jadwal_praktek">Jadwal Praktek</label>
                            <input type="text" id="jadwal_praktek" name="jadwal_praktek" placeholder="Senin-Jumat 08.00-15.00" value="<?php echo htmlspecialchars($editDokter['jadwal_praktek'] ?? ''); ?>">
                        </div>

                        <div class="form-group full-width">
                            <label for="alamat">Alamat</label>
                            <textarea id="alamat" name="alamat" placeholder="Alamat lengkap dokter"><?php echo htmlspecialchars($editDokter['alamat'] ?? ''); ?></textarea>
                        </div>

                        <div class="form-group full-width">
                            <label for="foto">Foto Dokter</label>
                            <?php if ($editDokter && isset($editDokter['foto']) && $editDokter['foto']): ?>
                            <div style="margin-bottom: 12px;">
                                <img src="../uploads/dokter/<?php echo htmlspecialchars($editDokter['foto']); ?>" alt="Foto Dokter" style="max-width: 200px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                <p style="font-size: 12px; color: #64748b; margin-top: 8px;">Foto saat ini</p>
                            </div>
                            <?php endif; ?>
                            <input type="file" id="foto" name="foto" accept="image/*">
                            <small style="color: #64748b; font-size: 12px; display: block; margin-top: 8px;">Format: JPG, JPEG, PNG, GIF. Maksimal 2MB</small>
                        </div>
                    </div>

                    <div style="margin-top: 32px; display: flex; gap: 12px;">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $editDokter ? 'Update Data Dokter' : 'Simpan Data Dokter'; ?>
                        </button>
                        <?php if ($editDokter): ?>
                        <a href="manage-dokter.php" class="btn btn-secondary">
                            Batal Edit
                        </a>
                        <?php else: ?>
                        <button type="reset" class="btn btn-secondary">
                            Reset Form
                        </button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            document.getElementById('tab-' + tabName).classList.add('active');
            event.target.classList.add('active');
        }
    </script>
</body>
</html>