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

$id_kunjungan = (int)($_GET['id'] ?? 0);

if ($id_kunjungan <= 0) {
    die('ID kunjungan tidak valid');
}

// Get kunjungan data
$stmt = $pdo->prepare('
    SELECT k.*, 
           p.nama_pasien, p.no_ktp, p.tanggal_lahir, p.alamat as alamat_pasien, p.jenis_kelamin,
           d.nama_dokter, d.spesialisasi, d.no_str
    FROM kunjungan k
    LEFT JOIN pasien p ON k.id_pasien = p.id_pasien
    LEFT JOIN dokter d ON k.id_dokter = d.id_dokter
    WHERE k.id_kunjungan = ?
');
$stmt->execute([$id_kunjungan]);
$data = $stmt->fetch();

if (!$data) {
    die('Data kunjungan tidak ditemukan');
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
    <title>Surat Keterangan Sakit - <?php echo htmlspecialchars($data['nama_pasien']); ?></title>
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Times New Roman', Times, serif;
            padding: 40px;
            background: #f5f5f5;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 60px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            border-bottom: 4px double #000;
            padding-bottom: 20px;
            margin-bottom: 40px;
        }
        
        .header .logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 15px;
            background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: white;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 8px;
            text-transform: uppercase;
            color: #1a202c;
            font-weight: bold;
            letter-spacing: 2px;
        }
        
        .header .subtitle {
            font-size: 13px;
            color: #4a5568;
            font-style: italic;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 13px;
            margin: 2px 0;
            color: #475569;
        }
        
        .title {
            text-align: center;
            margin: 30px 0;
        }
        
        .title h2 {
            font-size: 20px;
            text-decoration: underline;
            margin-bottom: 5px;
        }
        
        .title p {
            font-size: 14px;
        }
        
        .content {
            line-height: 1.8;
            font-size: 14px;
            text-align: justify;
        }
        
        .content p {
            margin-bottom: 15px;
        }
        
        .patient-info {
            margin: 25px 0 25px 40px;
            background: #f8fafc;
            padding: 20px;
            border-left: 4px solid #4a5568;
            border-radius: 4px;
        }
        
        .patient-info table {
            width: 100%;
        }
        
        .patient-info td {
            padding: 8px 0;
            vertical-align: top;
            line-height: 1.6;
        }
        
        .patient-info td:first-child {
            width: 180px;
            font-weight: 600;
            color: #1a202c;
        }
        
        .patient-info td:nth-child(2) {
            width: 20px;
            font-weight: 600;
        }
        
        .patient-info td:last-child {
            color: #475569;
        }
        
        .diagnosa-box {
            margin: 20px 40px;
            padding: 15px 20px;
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            border-radius: 4px;
        }
        
        .diagnosa-box p {
            margin: 0;
            font-weight: 600;
            color: #92400e;
            font-size: 15px;
        }
        
        .rest-period {
            display: inline-block;
            background: #dbeafe;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: bold;
            color: #1e40af;
            margin: 0 4px;
        }
        
        .signature {
            margin-top: 60px;
            text-align: right;
            padding-right: 40px;
        }
        
        .signature p {
            margin: 5px 0;
            font-size: 14px;
        }
        
        .signature .sign-space {
            margin: 70px 0 10px 0;
            border-bottom: 1px solid #000;
            width: 200px;
            margin-left: auto;
        }
        
        .signature .name {
            font-weight: bold;
            font-size: 16px;
            color: #1a202c;
        }
        
        .signature .title {
            font-size: 13px;
            color: #4a5568;
        }
        
        .footer-note {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px dashed #cbd5e1;
            text-align: center;
            font-size: 12px;
            color: #64748b;
            font-style: italic;
        }
        
        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 12px 24px;
            background: #4a5568;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        
        .print-btn:hover {
            background: #2d3748;
        }
    </style>
</head>
<body>
    <button class="print-btn no-print" onclick="window.print()">
        🖨️ Cetak Surat
    </button>
    
    <div class="container">
        <div class="header">
            <div class="logo">
                <i class="fas fa-heartbeat"></i>
            </div>
            <h1>KLINIK NGOBAT.IN</h1>
            <p class="subtitle">"Imun Naik, Stres Turun, Hidup Aman"</p>
            <p>Jl. Kesehatan No. 123, Jakarta Pusat 10110</p>
            <p>Telp: (021) 1234-5678 | Email: info@ngobat.in | www.ngobat.in</p>
        </div>
        
        <div class="title">
            <h2>SURAT KETERANGAN SAKIT</h2>
            <p>Nomor: <?php echo str_pad($data['id_kunjungan'], 5, '0', STR_PAD_LEFT); ?>/SKS/<?php echo date('Y'); ?></p>
        </div>
        
        <div class="content">
            <p>Yang bertanda tangan di bawah ini, dokter pada Klinik Ngobat.in, menerangkan bahwa:</p>
            
            <div class="patient-info">
                <table>
                    <tr>
                        <td>Nama</td>
                        <td>:</td>
                        <td><strong><?php echo htmlspecialchars($data['nama_pasien']); ?></strong></td>
                    </tr>
                    <tr>
                        <td>Umur</td>
                        <td>:</td>
                        <td><?php echo hitungUmur($data['tanggal_lahir']); ?></td>
                    </tr>
                    <tr>
                        <td>Jenis Kelamin</td>
                        <td>:</td>
                        <td><?php echo htmlspecialchars($data['jenis_kelamin']); ?></td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>:</td>
                        <td><?php echo htmlspecialchars($data['alamat_pasien'] ?? '-'); ?></td>
                    </tr>
                </table>
            </div>
            
            <p>
                Telah diperiksa pada tanggal <strong><?php echo date('d F Y', strtotime($data['tanggal_kunjungan'])); ?></strong> 
                dan dinyatakan dalam kondisi <strong>SAKIT</strong> dengan diagnosa sebagai berikut:
            </p>
            
            <div class="diagnosa-box">
                <p>📋 <?php echo htmlspecialchars($data['diagnosa'] ?? 'Tidak ada diagnosa'); ?></p>
            </div>
            
            <p>
                Berdasarkan hasil pemeriksaan medis, yang bersangkutan memerlukan istirahat total selama 
                <span class="rest-period">3 (tiga) hari</span> 
                terhitung mulai tanggal <strong><?php echo date('d F Y', strtotime($data['tanggal_kunjungan'])); ?></strong> 
                sampai dengan <strong><?php echo date('d F Y', strtotime($data['tanggal_kunjungan'] . ' +3 days')); ?></strong>.
            </p>
            
            <p>
                Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.
            </p>
        </div>
        
        <div class="signature">
            <p>Jakarta, <?php echo date('d F Y'); ?></p>
            <p><strong>Dokter Pemeriksa</strong></p>
            <div class="sign-space"></div>
            <p class="name"><?php echo htmlspecialchars($data['nama_dokter']); ?></p>
            <?php if ($data['spesialisasi']): ?>
            <p class="title"><?php echo htmlspecialchars($data['spesialisasi']); ?></p>
            <?php endif; ?>
            <p class="title">SIP: <?php echo htmlspecialchars($data['no_str']); ?></p>
        </div>
        
        <div class="footer-note">
            <p>⚕️ Surat ini dicetak secara resmi oleh Sistem Klinik Ngobat.in</p>
            <p>Untuk verifikasi keaslian surat, hubungi: (021) 1234-5678</p>
        </div>
    </div>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</body>
</html>
