<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';

// Create pasien
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_pasien') {
    $nama_pasien = trim($_POST['nama_pasien'] ?? '');
    $no_ktp = trim($_POST['no_ktp'] ?? '');
    $jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
    $tanggal_lahir = trim($_POST['tanggal_lahir'] ?? '');
    $no_telp = trim($_POST['no_telp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if ($nama_pasien !== '' && $no_ktp !== '' && in_array($jenis_kelamin, ['Laki-laki','Perempuan'], true)) {
        $stmt = $pdo->prepare('INSERT INTO pasien (nama_pasien, no_ktp, jenis_kelamin, tanggal_lahir, no_telp, alamat) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$nama_pasien, $no_ktp, $jenis_kelamin, $tanggal_lahir ?: null, $no_telp ?: null, $alamat ?: null]);
        header('Location: pasien.php?message=pasien_saved');
        exit;
    }
}

// Delete pasien
if (isset($_GET['delete_pasien'])) {
    $id = (int) $_GET['delete_pasien'];
    if ($id > 0) {
        $pdo->prepare('DELETE FROM pasien WHERE id_pasien = ?')->execute([$id]);
        header('Location: pasien.php?message=pasien_deleted');
        exit;
    }
}

// Create kunjungan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_kunjungan') {
    $id_pasien = (int) ($_POST['pasien_id'] ?? 0);
    $id_dokter = (int) ($_POST['dokter_id'] ?? 0);
    $tanggal_kunjungan = trim($_POST['tanggal_kunjungan'] ?? '');
    $keluhan = trim($_POST['keluhan'] ?? '');
    $diagnosa = trim($_POST['diagnosa'] ?? '');
    $biaya = ($_POST['biaya'] === '' ? null : (float) $_POST['biaya']);

    if ($id_pasien > 0 && $id_dokter > 0 && $tanggal_kunjungan !== '') {
        $stmt = $pdo->prepare('INSERT INTO kunjungan (id_pasien, id_dokter, tanggal_kunjungan, keluhan, diagnosa, biaya) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$id_pasien, $id_dokter, $tanggal_kunjungan, $keluhan ?: null, $diagnosa ?: null, $biaya]);
        header('Location: pasien.php?message=kunjungan_saved');
        exit;
    }
}

// Fetch lists
$pasienList = $pdo->query('SELECT * FROM pasien ORDER BY nama_pasien ASC')->fetchAll();
$dokterList = $pdo->query('SELECT id_dokter, nama_dokter, spesialisasi FROM dokter ORDER BY nama_dokter ASC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien - Sistem Manajemen Klinik</title>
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

        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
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
            letter-spacing: -0.1px;
            border: 1px solid;
        }

        .alert-success {
            background: #d1f2eb;
            color: #0c5132;
            border-color: #6ee7b7;
            font-weight: 600;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #94a3b8;
        }

        .empty-state p {
            font-size: 16px;
            font-weight: 500;
            margin-top: 16px;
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
            <h1>Data Pasien</h1>
            <p>Kelola data pasien dan riwayat kunjungan</p>
        </div>

        <?php if (isset($_GET['message'])): ?>
            <div class="alert alert-success">
                <?php if ($_GET['message'] === 'pasien_saved'): ?>
                    Data pasien berhasil disimpan
                <?php elseif ($_GET['message'] === 'pasien_deleted'): ?>
                    Data pasien berhasil dihapus
                <?php elseif ($_GET['message'] === 'kunjungan_saved'): ?>
                    Data kunjungan berhasil disimpan
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="tabs">
            <button class="tab-btn active" onclick="switchTab('daftar')">Daftar Pasien</button>
            <button class="tab-btn" onclick="switchTab('tambah')">Pendaftaran Pasien</button>
            <button class="tab-btn" onclick="switchTab('kunjungan')">Form Kunjungan</button>
        </div>

        <!-- Tab: Daftar Pasien -->
        <div id="tab-daftar" class="tab-content active">
            <div class="card">
                <h2>
                    Daftar Pasien Terdaftar
                    <span class="stats-badge"><?php echo count($pasienList); ?> Pasien</span>
                </h2>
                
                <div class="search-box">
                    <input type="text" id="searchPasien" placeholder="Cari nama pasien atau No. KTP">
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pasien</th>
                                <th>No. KTP</th>
                                <th>Jenis Kelamin</th>
                                <th>Tanggal Lahir</th>
                                <th>No. Telepon</th>
                                <th>Alamat</th>
                                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <th>Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody id="tablePasien">
                            <?php if (empty($pasienList)): ?>
                            <tr>
                                <td colspan="8" class="empty-state">
                                    <p>Belum ada data pasien</p>
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($pasienList as $index => $p): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><strong><?php echo htmlspecialchars($p['nama_pasien']); ?></strong></td>
                                <td><?php echo htmlspecialchars($p['no_ktp']); ?></td>
                                <td><span class="badge <?php echo ($p['jenis_kelamin'] === 'Laki-laki') ? 'badge-male' : 'badge-female'; ?>"><?php echo htmlspecialchars($p['jenis_kelamin']); ?></span></td>
                                <td><?php echo $p['tanggal_lahir'] ? date('d/m/Y', strtotime($p['tanggal_lahir'])) : '-'; ?></td>
                                <td><?php echo htmlspecialchars($p['no_telp'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($p['alamat'] ?? '-'); ?></td>
                                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <td>
                                    <div class="action-buttons">
                                        <a class="btn btn-danger btn-sm" href="?delete_pasien=<?php echo (int)$p['id_pasien']; ?>" onclick="return confirm('Hapus data pasien ini?')">Hapus</a>
                                    </div>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tab: Tambah Pasien -->
        <div id="tab-tambah" class="tab-content">
            <div class="card">
                <h2>Pendaftaran Pasien Baru</h2>
                
                <form method="post">
                    <input type="hidden" name="action" value="add_pasien">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="nama_pasien">Nama Lengkap <span>*</span></label>
                            <input type="text" id="nama_pasien" name="nama_pasien" placeholder="Masukkan nama lengkap" required>
                        </div>

                        <div class="form-group">
                            <label for="no_ktp">No. KTP <span>*</span></label>
                            <input type="text" id="no_ktp" name="no_ktp" placeholder="16 digit nomor KTP" maxlength="16" required>
                        </div>

                        <div class="form-group">
                            <label for="jenis_kelamin">Jenis Kelamin <span>*</span></label>
                            <select id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">Pilih jenis kelamin</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="tanggal_lahir">Tanggal Lahir <span>*</span></label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir" required>
                        </div>

                        <div class="form-group">
                            <label for="no_telp">No. Telepon</label>
                            <input type="tel" id="no_telp" name="no_telp" placeholder="08xxxxxxxxxx">
                        </div>

                        <div class="form-group full-width">
                            <label for="alamat">Alamat Lengkap</label>
                            <textarea id="alamat" name="alamat" placeholder="Masukkan alamat lengkap"></textarea>
                        </div>
                    </div>

                    <div style="margin-top: 32px; display: flex; gap: 12px;">
                        <button type="submit" class="btn btn-primary">
                            Simpan Data Pasien
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            Reset Form
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tab: Form Kunjungan -->
        <div id="tab-kunjungan" class="tab-content">
            <div class="card">
                <h2>Form Kunjungan / Konsultasi</h2>
                
                <form method="post">
                    <input type="hidden" name="action" value="add_kunjungan">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="pasien_id">Pilih Pasien <span>*</span></label>
                            <select id="pasien_id" name="pasien_id" required>
                                <option value="">Pilih pasien...</option>
                                <?php foreach ($pasienList as $p): ?>
                                <option value="<?php echo (int)$p['id_pasien']; ?>"><?php echo htmlspecialchars($p['nama_pasien']); ?> - <?php echo htmlspecialchars($p['no_ktp']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="dokter_id">Pilih Dokter <span>*</span></label>
                            <select id="dokter_id" name="dokter_id" required>
                                <option value="">Pilih dokter...</option>
                                <?php foreach ($dokterList as $d): ?>
                                <option value="<?php echo (int)$d['id_dokter']; ?>"><?php echo htmlspecialchars($d['nama_dokter']); ?><?php echo $d['spesialisasi'] ? ', ' . htmlspecialchars($d['spesialisasi']) : ''; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="tanggal_kunjungan">Tanggal Kunjungan <span>*</span></label>
                            <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" required>
                        </div>

                        <div class="form-group">
                            <label for="biaya">Biaya Pemeriksaan (Rp)</label>
                            <input type="number" id="biaya" name="biaya" placeholder="0" min="0">
                        </div>

                        <div class="form-group full-width">
                            <label for="keluhan">Keluhan Pasien <span>*</span></label>
                            <textarea id="keluhan" name="keluhan" placeholder="Jelaskan keluhan pasien..." required></textarea>
                        </div>

                        <div class="form-group full-width">
                            <label for="diagnosa">Diagnosa Dokter</label>
                            <textarea id="diagnosa" name="diagnosa" placeholder="Diagnosa dan catatan dokter..."></textarea>
                        </div>
                    </div>

                    <div style="margin-top: 32px; display: flex; gap: 12px;">
                        <button type="submit" class="btn btn-primary">
                            Simpan Data Kunjungan
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            Reset Form
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Set tanggal hari ini default for kunjungan
        document.addEventListener('DOMContentLoaded', function() {
            const tanggalKunjungan = document.getElementById('tanggal_kunjungan');
            if (tanggalKunjungan) {
                tanggalKunjungan.valueAsDate = new Date();
            }
        });

        // Tab switching
        function switchTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(function(tab) {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab-btn').forEach(function(btn) {
                btn.classList.remove('active');
            });
            document.getElementById('tab-' + tabName).classList.add('active');
            event.target.classList.add('active');
        }

        // Search filter
        document.getElementById('searchPasien').addEventListener('input', function() {
            const term = this.value.toLowerCase();
            document.querySelectorAll('#tablePasien tr').forEach(function(tr) {
                if (tr.querySelector('.empty-state')) return;
                tr.style.display = tr.textContent.toLowerCase().includes(term) ? '' : 'none';
            });
        });
    </script>
</body>
</html>