<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

// Delete handler
if (isset($_GET['delete_id'])) {
    $id = (int) $_GET['delete_id'];
    if ($id > 0) {
        $pdo->prepare('DELETE FROM kunjungan WHERE id_kunjungan = ?')->execute([$id]);
        header('Location: kunjungan.php?message=deleted');
        exit;
    }
}

// Fetch data
$kunjunganList = [];
$pasienList = [];
$dokterList = [];

try {
    // Get kunjungan with JOIN
    $kunjunganList = $pdo->query('
        SELECT k.*, 
               p.nama_pasien, p.no_ktp, p.tanggal_lahir,
               d.nama_dokter, d.spesialisasi
        FROM kunjungan k
        LEFT JOIN pasien p ON k.id_pasien = p.id_pasien
        LEFT JOIN dokter d ON k.id_dokter = d.id_dokter
        ORDER BY k.tanggal_kunjungan DESC, k.id_kunjungan DESC
    ')->fetchAll();
    
    // Get pasien list for dropdown
    $pasienList = $pdo->query('SELECT id_pasien, nama_pasien, no_ktp FROM pasien ORDER BY nama_pasien ASC')->fetchAll();
    
    // Get dokter list for dropdown
    $dokterList = $pdo->query('SELECT id_dokter, nama_dokter, spesialisasi FROM dokter ORDER BY nama_dokter ASC')->fetchAll();
} catch (Throwable $e) {
    $kunjunganList = [];
    $pasienList = [];
    $dokterList = [];
}

// Helper function untuk menghitung umur
function hitungUmur($tanggal_lahir) {
    if (!$tanggal_lahir) return '-';
    $lahir = new DateTime($tanggal_lahir);
    $sekarang = new DateTime();
    $umur = $sekarang->diff($lahir);
    return $umur->y . ' tahun';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kunjungan Pasien - Sistem Manajemen Klinik</title>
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: #ffffff;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08), 0 8px 32px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(0, 0, 0, 0.04);
            transition: all 0.2s ease;
        }

        .stat-card:hover {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 12px 40px rgba(0, 0, 0, 0.06);
            transform: translateY(-2px);
        }

        .stat-card h3 {
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .stat-card p {
            font-size: 36px;
            font-weight: 700;
            color: #1a202c;
            letter-spacing: -1px;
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

        .info-box {
            background: #f0f9ff;
            border: 1.5px solid #bae6fd;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 32px;
            color: #0c4a6e;
            font-size: 14px;
            line-height: 1.6;
        }

        .info-box strong {
            display: block;
            margin-bottom: 4px;
            color: #075985;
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

        .form-group small {
            display: block;
            margin-top: 6px;
            font-size: 12px;
            color: #64748b;
        }

        .form-group small a {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
        }

        .form-group small a:hover {
            text-decoration: underline;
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
            min-height: 100px;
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

        .search-box {
            margin-bottom: 32px;
            position: relative;
        }

        .search-box::before {
            content: '';
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="%2394a3b8" stroke-width="2.5" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>') no-repeat center;
            pointer-events: none;
        }

        .search-box input {
            width: 100%;
            padding: 15px 20px 15px 48px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            background: #ffffff;
            transition: all 0.2s ease;
            font-family: 'Inter', sans-serif;
            color: #1a202c;
        }

        .search-box input::placeholder {
            color: #94a3b8;
        }

        .search-box input:focus {
            outline: none;
            border-color: #1a202c;
            box-shadow: 0 0 0 3px rgba(26, 32, 44, 0.08);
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
            padding: 12px 14px;
            text-align: left;
            color: #ffffff;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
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
            padding: 12px 14px;
            color: #475569;
        }

        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: -0.05px;
            margin-top: 4px;
        }

        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-info {
            background: #dbeafe;
            color: #1e40af;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-sm {
            padding: 8px 18px;
            font-size: 13px;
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

        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: #94a3b8;
        }

        .empty-state p {
            font-size: 16px;
            font-weight: 500;
            margin-top: 16px;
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

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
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
                padding: 14px 12px;
                font-size: 12px;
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

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-card p {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <div class="container">
        <div class="page-header">
            <h1>Kunjungan Pasien</h1>
            <p>Catat dan kelola riwayat kunjungan pasien</p>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Kunjungan</h3>
                <p><?php echo count($kunjunganList); ?></p>
            </div>
            <div class="stat-card">
                <h3>Kunjungan Hari Ini</h3>
                <p><?php echo count(array_filter($kunjunganList, fn($k) => $k['tanggal_kunjungan'] === date('Y-m-d'))); ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Pasien</h3>
                <p><?php echo count($pasienList); ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Dokter</h3>
                <p><?php echo count($dokterList); ?></p>
            </div>
        </div>

        <div class="tabs">
            <button class="tab-btn active">Riwayat Kunjungan</button>
        </div>

        <?php if (isset($_GET['message'])): ?>
        <div class="alert alert-success">
            <?php 
            if ($_GET['message'] === 'saved') {
                echo 'Data kunjungan berhasil disimpan';
            } elseif ($_GET['message'] === 'deleted') {
                echo 'Data kunjungan berhasil dihapus';
            }
            ?>
        </div>
        <?php endif; ?>

        <!-- Tab: Riwayat Kunjungan -->
        <div id="tab-riwayat" class="tab-content active">
            <div class="card">
                <h2>Riwayat Kunjungan Pasien</h2>
                
                <div class="search-box">
                    <input type="text" id="searchKunjungan" placeholder="Cari nama pasien, dokter, atau diagnosa">
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama Pasien</th>
                                <th>No. KTP</th>
                                <th>Umur</th>
                                <th>Dokter</th>
                                <th>Keluhan</th>
                                <th>Diagnosa</th>
                                <th>Biaya</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableKunjungan">
                            <?php if (empty($kunjunganList)): ?>
                            <tr>
                                <td colspan="10" class="empty-state">
                                    <p>Belum ada data kunjungan</p>
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($kunjunganList as $idx => $k): ?>
                            <tr>
                                <td><?php echo $idx + 1; ?></td>
                                <td>
                                    <strong><?php echo date('d/m/Y', strtotime($k['tanggal_kunjungan'])); ?></strong>
                                    <?php if ($k['tanggal_kunjungan'] === date('Y-m-d')): ?>
                                    <br><span class="badge badge-success">Hari Ini</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?php echo htmlspecialchars($k['nama_pasien'] ?? '-'); ?></strong></td>
                                <td><?php echo htmlspecialchars($k['no_ktp'] ?? '-'); ?></td>
                                <td><?php echo hitungUmur($k['tanggal_lahir']); ?></td>
                                <td>
                                    <?php echo htmlspecialchars($k['nama_dokter'] ?? '-'); ?>
                                    <?php if ($k['spesialisasi']): ?>
                                    <br><span class="badge badge-info"><?php echo htmlspecialchars($k['spesialisasi']); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($k['keluhan'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($k['diagnosa'] ?? '-'); ?></td>
                                <td>
                                    <?php if ($k['biaya']): ?>
                                    <strong>Rp <?php echo number_format($k['biaya'], 0, ',', '.'); ?></strong>
                                    <?php else: ?>
                                    -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a class="btn btn-primary btn-sm" href="cetak_surat_sakit.php?id=<?php echo (int)$k['id_kunjungan']; ?>" target="_blank">
                                            <i class="fas fa-print"></i> Cetak Surat Sakit
                                        </a>
                                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                        <a class="btn btn-danger btn-sm" href="?delete_id=<?php echo (int)$k['id_kunjungan']; ?>" onclick="return confirm('Hapus data kunjungan ini?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                </div>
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

        // Search functionality
        document.getElementById('searchKunjungan').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#tableKunjungan tr');
            
            rows.forEach(row => {
                if (row.querySelector('.empty-state')) return;
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    </script>
</body>
</html>