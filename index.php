<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/database.php';

// Get statistics
$totalPasien = $pdo->query('SELECT COUNT(*) FROM pasien')->fetchColumn();
$totalDokter = $pdo->query('SELECT COUNT(*) FROM dokter')->fetchColumn();
$totalKunjungan = $pdo->query('SELECT COUNT(*) FROM kunjungan')->fetchColumn();
$kunjunganHariIni = $pdo->query("SELECT COUNT(*) FROM kunjungan WHERE DATE(tanggal_kunjungan) = CURDATE()")->fetchColumn();

// Get recent visits
$recentVisits = $pdo->query('SELECT k.*, p.nama_pasien, d.nama_dokter FROM kunjungan k 
    LEFT JOIN pasien p ON k.id_pasien = p.id_pasien 
    LEFT JOIN dokter d ON k.id_dokter = d.id_dokter 
    ORDER BY k.tanggal_kunjungan DESC LIMIT 5')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Sistem Manajemen Klinik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@700;800;900&display=swap" rel="stylesheet">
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
            padding: 80px 60px;
            width: 100%;
            position: relative;
        }

        .hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
            min-height: 500px;
        }

        .hero-content h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 56px;
            color: #1a1a1a;
            margin-bottom: 20px;
            font-weight: 900;
            line-height: 1.3;
            letter-spacing: -0.5px;
        }

        .hero-content h1 .highlight {
            color: #2563eb;
            display: block;
            font-weight: 800;
        }

        .hero-content p {
            font-size: 15px;
            color: #4a4a4a;
            line-height: 1.8;
            margin-bottom: 40px;
            max-width: 500px;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            margin-bottom: 60px;
        }

        .btn {
            padding: 16px 36px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #00d4aa;
            color: #1a1a1a;
            box-shadow: 0 4px 12px rgba(0, 212, 170, 0.3);
        }

        .btn-primary:hover {
            background: #00bfa0;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 212, 170, 0.4);
        }

        .btn-secondary {
            background: transparent;
            color: #1a1a1a;
            border: 2px solid #e5e7eb;
        }

        .btn-secondary:hover {
            background: #f9fafb;
            border-color: #1a1a1a;
        }

        .social-links {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .social-item {
            text-align: center;
        }

        .social-item a {
            text-decoration: none;
            color: #1a1a1a;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .social-item a:hover {
            transform: translateY(-3px);
        }

        .social-icon {
            width: 40px;
            height: 40px;
            background: #1a1a1a;
            border-radius: 50%;
            margin: 0 auto 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            transition: all 0.3s ease;
        }

        .social-item a:hover .social-icon {
            background: #2563eb;
            transform: scale(1.1);
        }

        .social-label {
            font-size: 11px;
            color: #1a1a1a;
            font-weight: 600;
            text-transform: capitalize;
        }

        .hero-image {
            position: relative;
            height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-logo {
            width: 400px;
            height: 400px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
            animation: float 3s ease-in-out infinite;
            background: white;
        }

        .hero-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .hero-logo::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transform: rotate(45deg);
            animation: shine 3s infinite;
            z-index: 1;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        @keyframes shine {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        .doctor-decoration {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 50%;
            max-width: 600px;
            height: auto;
            z-index: 10;
            pointer-events: none;
        }

        .doctor-decoration img {
            width: 100%;
            height: auto;
            object-fit: contain;
            display: block;
        }

        .doctor-text {
            position: absolute;
            bottom: -120px;
            right: 100px;
            max-width: 400px;
            z-index: 11;
            width: 50%;
            text-align: center;
        }

        .doctor-text p {
            font-family: 'Poppins', sans-serif;
            font-size: 25px;
            font-weight: 800;
            color: #1a1a1a;
            line-height: 1.4;
            margin: 0 0 10px 0;
            letter-spacing: -0.5px;
        }

        .doctor-text .tagline {
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: #666;
            font-style: italic;
            margin: 0;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }

        @media (max-width: 968px) {
            .hero {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .hero-content h1 {
                font-size: 42px;
            }

            .hero-image {
                height: 400px;
            }

            .hero-logo {
                width: 300px;
                height: 300px;
            }

            .container {
                padding: 40px 30px;
            }

            .doctor-decoration {
                display: none;
            }

            .doctor-text {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 30px 20px;
            }

            .hero-content h1 {
                font-size: 32px;
            }

            .hero-content p {
                font-size: 14px;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }

            .hero-image {
                height: 300px;
            }

            .hero-logo {
                width: 250px;
                height: 250px;
            }

            .doctor-decoration {
                display: none;
            }

            .doctor-text {
                display: none;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="container">
        <div class="hero">
            <div class="hero-content">
                <h1>
                Santuy boleh 
                    <span class="highlight">tapi imun jangan kendor</span>
                </h1>
                <p>
                Kalau badan udah mulai ngeluh, itu tandanya bukan butuh liburan doang,
                 tapi juga butuh vitamin! Ingat,
                 sehat itu bukan tren musiman, tapi kebutuhan harian.
                </p>

                <div class="hero-buttons">
                    <a href="pages/pasien.php" class="btn btn-primary">Learn More</a>
                    <a href="pages/kunjungan.php" class="btn btn-secondary">Contact Us</a>
                </div>

                <div class="social-links">
                    <div class="social-item">
                        <a href="https://wa.me/6283820635978" target="_blank" rel="noopener noreferrer">
                            <div class="social-icon">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div class="social-label">WhatsApp</div>
                        </a>
                    </div>
                    <div class="social-item">
                        <a href="https://instagram.com/diazzs" target="_blank" rel="noopener noreferrer">
                            <div class="social-icon">
                                <i class="fab fa-instagram"></i>
                            </div>
                            <div class="social-label">Instagram</div>
                        </a>
                    </div>
                    <div class="social-item">
                        <a href="mailto:diazmuhamad@gmail.com">
                            <div class="social-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="social-label">Email</div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="hero-image">
                <div class="hero-logo">
                    <img src="tirta.png" alt="Dias Profile">
                </div>
            </div>
        </div>
    </div>

    <div class="doctor-decoration">
        <img src="doctor.png" alt="Doctor">
    </div>

    <div class="doctor-text">
        <p>"Kami bukan Avengers, tapi siap nyelametin imun kamu!"</p>
        <p class="tagline">Kami gak jual obat kuat, tapi bisa bikin kamu kuat lagi!</p>
    </div>

</body>
</html>
