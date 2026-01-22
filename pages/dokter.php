<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

// Delete handler
if (isset($_GET['delete_id'])) {
    $id = (int) $_GET['delete_id'];
    if ($id > 0) {
        try {
            $pdo->prepare('DELETE FROM dokter WHERE id_dokter = ?')->execute([$id]);
            header('Location: dokter.php?message=deleted');
            exit;
        } catch (Throwable $e) {
            header('Location: dokter.php?message=error');
            exit;
        }
    }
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
    <title>Data Dokter - Sistem Manajemen Klinik</title>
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
            padding: 18px 20px;
            text-align: left;
            color: #ffffff;
            font-weight: 600;
            font-size: 13px;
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
            padding: 18px 20px;
            color: #475569;
            font-size: 14px;
            font-weight: 400;
        }

        tbody td strong {
            color: #1a202c;
            font-weight: 600;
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

        /* Dokter Grid Layout */
        .dokter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .dokter-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .dokter-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .dokter-photo {
            width: 100%;
            height: 320px;
            background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 80px;
            color: white;
        }

        .dokter-info {
            padding: 20px;
        }

        .dokter-info h3 {
            font-size: 18px;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 8px;
        }

        .spesialisasi {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 16px;
        }

        .btn-detail {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 8px;
        }

        .btn-detail:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(74, 85, 104, 0.3);
        }

        .btn-delete {
            width: 100%;
            padding: 12px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-delete:hover {
            background: #b91c1c;
            transform: translateY(-2px);
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            animation: fadeIn 0.3s ease;
        }

        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 16px;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            animation: slideUp 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .modal-close {
            position: absolute;
            right: 20px;
            top: 20px;
            font-size: 32px;
            font-weight: bold;
            color: #94a3b8;
            cursor: pointer;
            z-index: 1;
        }

        .modal-close:hover {
            color: #1a202c;
        }

        .modal-header {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 32px;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-bottom: 1px solid #e2e8f0;
        }

        .modal-photo {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: white;
            flex-shrink: 0;
        }

        .modal-header h2 {
            font-size: 24px;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 4px;
        }

        .modal-spesialisasi {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
        }

        .modal-body {
            padding: 32px;
        }

        .detail-item {
            display: flex;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-item i {
            font-size: 24px;
            color: #4a5568;
            width: 32px;
            flex-shrink: 0;
        }

        .detail-item strong {
            display: block;
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .detail-item p {
            font-size: 16px;
            color: #1a202c;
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
            <h1>Data Dokter</h1>
            <p>Kelola data dokter dan jadwal praktek</p>
        </div>

        <?php if (isset($_GET['message']) && $_GET['message'] === 'deleted'): ?>
        <div class="alert alert-success">
            Data dokter berhasil dihapus
        </div>
        <?php endif; ?>

        <div>
            <div style="margin-bottom: 32px;">
                <h2 style="font-size: 28px; color: #1a202c; margin-bottom: 16px;">
                    Daftar Dokter Terdaftar
                    <span class="stats-badge"><?php echo count($dokterList); ?> Dokter</span>
                </h2>
                
                <div class="search-box">
                    <input type="text" id="searchDokter" placeholder="Cari nama dokter atau spesialisasi">
                </div>
            </div>

            <div class="dokter-grid" id="dokterGrid">
                <?php if (empty($dokterList)): ?>
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <p>Belum ada data dokter</p>
                </div>
                <?php else: ?>
                <?php foreach ($dokterList as $idx => $d): ?>
                <div class="dokter-card" data-search="<?php echo strtolower(htmlspecialchars($d['nama_dokter'] . ' ' . ($d['spesialisasi'] ?? ''))); ?>">
                    <div class="dokter-photo" style="<?php echo ($d['foto'] ?? '') ? 'background-image: url(../uploads/dokter/' . htmlspecialchars($d['foto']) . '); background-size: cover; background-position: center;' : ''; ?>">
                        <?php if (!($d['foto'] ?? '')): ?>
                        <i class="fas fa-user-md"></i>
                        <?php endif; ?>
                    </div>
                    <div class="dokter-info">
                        <h3><?php echo htmlspecialchars($d['nama_dokter']); ?></h3>
                        <p class="spesialisasi"><?php echo htmlspecialchars($d['spesialisasi'] ?? 'Dokter Umum'); ?></p>
                        <button class="btn-detail" onclick="showDokterDetail(<?php echo $idx; ?>)">
                            <i class="fas fa-info-circle"></i> Lihat Deskripsi
                        </button>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <a href="?delete_id=<?php echo (int)$d['id_dokter']; ?>" class="btn-delete" onclick="return confirm('Hapus data dokter ini?')">
                            <i class="fas fa-trash"></i> Hapus
                        </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Modal Detail -->
                <div class="modal" id="modal-<?php echo $idx; ?>">
                    <div class="modal-content">
                        <span class="modal-close" onclick="closeModal(<?php echo $idx; ?>)">&times;</span>
                        <div class="modal-header">
                            <div class="modal-photo" style="<?php echo ($d['foto'] ?? '') ? 'background-image: url(../uploads/dokter/' . htmlspecialchars($d['foto']) . '); background-size: cover; background-position: center;' : ''; ?>">
                                <?php if (!($d['foto'] ?? '')): ?>
                                <i class="fas fa-user-md"></i>
                                <?php endif; ?>
                            </div>
                            <div>
                                <h2><?php echo htmlspecialchars($d['nama_dokter']); ?></h2>
                                <p class="modal-spesialisasi"><?php echo htmlspecialchars($d['spesialisasi'] ?? 'Dokter Umum'); ?></p>
                            </div>
                        </div>
                        <div class="modal-body">
                            <div class="detail-item">
                                <i class="fas fa-id-card"></i>
                                <div>
                                    <strong>No. STR</strong>
                                    <p><?php echo htmlspecialchars($d['no_str']); ?></p>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-phone"></i>
                                <div>
                                    <strong>No. Telepon</strong>
                                    <p><?php echo htmlspecialchars($d['no_telp'] ?? '-'); ?></p>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-venus-mars"></i>
                                <div>
                                    <strong>Jenis Kelamin</strong>
                                    <p><?php echo htmlspecialchars($d['jenis_kelamin']); ?></p>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-calendar-alt"></i>
                                <div>
                                    <strong>Jadwal Praktek</strong>
                                    <p><?php echo htmlspecialchars($d['jadwal_praktek'] ?? '-'); ?></p>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <strong>Alamat</strong>
                                    <p><?php echo htmlspecialchars($d['alamat'] ?? '-'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <script>
        // Search functionality
        document.getElementById('searchDokter').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const cards = document.querySelectorAll('.dokter-card');
            
            cards.forEach(card => {
                const searchData = card.getAttribute('data-search');
                card.style.display = searchData.includes(searchTerm) ? '' : 'none';
            });
        });

        // Show modal detail
        function showDokterDetail(index) {
            const modal = document.getElementById('modal-' + index);
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        // Close modal
        function closeModal(index) {
            const modal = document.getElementById('modal-' + index);
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
            });
        });
    </script>
</body>
</html>