<?php
/**
 * API Endpoint untuk Pasien
 * GET /api/pasien.php - Menampilkan semua data pasien
 * POST /api/pasien.php - Menambahkan data pasien baru
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            // GET /pasien - Menampilkan semua data pasien
            $stmt = $pdo->query('SELECT * FROM pasien ORDER BY nama_pasien ASC');
            $pasienList = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Data pasien berhasil diambil',
                'data' => $pasienList,
                'total' => count($pasienList)
            ], JSON_PRETTY_PRINT);
            break;
            
        case 'POST':
            // POST /pasien - Menambahkan data pasien baru
            $input = json_decode(file_get_contents('php://input'), true);
            
            // Validasi input
            if (empty($input['nama_pasien']) || empty($input['no_ktp']) || empty($input['jenis_kelamin'])) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Nama pasien, No. KTP, dan jenis kelamin wajib diisi'
                ], JSON_PRETTY_PRINT);
                exit;
            }
            
            // Validasi jenis kelamin
            if (!in_array($input['jenis_kelamin'], ['Laki-laki', 'Perempuan'], true)) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Jenis kelamin harus Laki-laki atau Perempuan'
                ], JSON_PRETTY_PRINT);
                exit;
            }
            
            // Insert data
            $stmt = $pdo->prepare('INSERT INTO pasien (nama_pasien, no_ktp, jenis_kelamin, tanggal_lahir, no_telp, alamat) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                trim($input['nama_pasien']),
                trim($input['no_ktp']),
                $input['jenis_kelamin'],
                $input['tanggal_lahir'] ?? null,
                $input['no_telp'] ?? null,
                $input['alamat'] ?? null
            ]);
            
            $id_pasien = $pdo->lastInsertId();
            
            // Ambil data yang baru diinsert
            $stmt = $pdo->prepare('SELECT * FROM pasien WHERE id_pasien = ?');
            $stmt->execute([$id_pasien]);
            $newPasien = $stmt->fetch(PDO::FETCH_ASSOC);
            
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Data pasien berhasil ditambahkan',
                'data' => $newPasien
            ], JSON_PRETTY_PRINT);
            break;
            
        default:
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'Method tidak diizinkan. Gunakan GET atau POST'
            ], JSON_PRETTY_PRINT);
            break;
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ], JSON_PRETTY_PRINT);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
