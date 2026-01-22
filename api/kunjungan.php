<?php
/**
 * API Endpoint untuk Kunjungan
 * POST /api/kunjungan.php - Mencatat kunjungan baru pasien
 * PUT /api/kunjungan.php?id={id} - Mengubah data kunjungan
 * DELETE /api/kunjungan.php?id={id} - Menghapus data kunjungan
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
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
            // GET /kunjungan - Menampilkan semua data kunjungan (bonus endpoint)
            $stmt = $pdo->query('
                SELECT k.*, 
                       p.nama_pasien, p.no_ktp, p.tanggal_lahir,
                       d.nama_dokter, d.spesialisasi
                FROM kunjungan k
                LEFT JOIN pasien p ON k.id_pasien = p.id_pasien
                LEFT JOIN dokter d ON k.id_dokter = d.id_dokter
                ORDER BY k.tanggal_kunjungan DESC, k.id_kunjungan DESC
            ');
            $kunjunganList = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Data kunjungan berhasil diambil',
                'data' => $kunjunganList,
                'total' => count($kunjunganList)
            ], JSON_PRETTY_PRINT);
            break;
            
        case 'POST':
            // POST /kunjungan - Mencatat kunjungan baru pasien
            $input = json_decode(file_get_contents('php://input'), true);
            
            // Validasi input
            if (empty($input['id_pasien']) || empty($input['id_dokter']) || empty($input['tanggal_kunjungan'])) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'ID Pasien, ID Dokter, dan tanggal kunjungan wajib diisi'
                ], JSON_PRETTY_PRINT);
                exit;
            }
            
            // Validasi ID pasien exists
            $stmt = $pdo->prepare('SELECT id_pasien FROM pasien WHERE id_pasien = ?');
            $stmt->execute([(int)$input['id_pasien']]);
            if (!$stmt->fetch()) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Pasien dengan ID tersebut tidak ditemukan'
                ], JSON_PRETTY_PRINT);
                exit;
            }
            
            // Validasi ID dokter exists
            $stmt = $pdo->prepare('SELECT id_dokter FROM dokter WHERE id_dokter = ?');
            $stmt->execute([(int)$input['id_dokter']]);
            if (!$stmt->fetch()) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Dokter dengan ID tersebut tidak ditemukan'
                ], JSON_PRETTY_PRINT);
                exit;
            }
            
            // Insert data
            $stmt = $pdo->prepare('INSERT INTO kunjungan (id_pasien, id_dokter, tanggal_kunjungan, keluhan, diagnosa, biaya) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                (int)$input['id_pasien'],
                (int)$input['id_dokter'],
                $input['tanggal_kunjungan'],
                $input['keluhan'] ?? null,
                $input['diagnosa'] ?? null,
                $input['biaya'] ?? null
            ]);
            
            $id_kunjungan = $pdo->lastInsertId();
            
            // Ambil data yang baru diinsert dengan JOIN
            $stmt = $pdo->prepare('
                SELECT k.*, 
                       p.nama_pasien, p.no_ktp,
                       d.nama_dokter, d.spesialisasi
                FROM kunjungan k
                LEFT JOIN pasien p ON k.id_pasien = p.id_pasien
                LEFT JOIN dokter d ON k.id_dokter = d.id_dokter
                WHERE k.id_kunjungan = ?
            ');
            $stmt->execute([$id_kunjungan]);
            $newKunjungan = $stmt->fetch(PDO::FETCH_ASSOC);
            
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Data kunjungan berhasil ditambahkan',
                'data' => $newKunjungan
            ], JSON_PRETTY_PRINT);
            break;
            
        case 'PUT':
            // PUT /kunjungan?id={id} - Mengubah data kunjungan
            $id = (int)($_GET['id'] ?? 0);
            
            if ($id <= 0) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'ID kunjungan tidak valid. Gunakan format: PUT /api/kunjungan.php?id={id}'
                ], JSON_PRETTY_PRINT);
                exit;
            }
            
            // Cek apakah kunjungan exists
            $stmt = $pdo->prepare('SELECT id_kunjungan FROM kunjungan WHERE id_kunjungan = ?');
            $stmt->execute([$id]);
            if (!$stmt->fetch()) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Data kunjungan tidak ditemukan'
                ], JSON_PRETTY_PRINT);
                exit;
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            // Build dynamic update query
            $updateFields = [];
            $params = [];
            
            if (isset($input['id_pasien'])) {
                $updateFields[] = 'id_pasien = ?';
                $params[] = (int)$input['id_pasien'];
            }
            if (isset($input['id_dokter'])) {
                $updateFields[] = 'id_dokter = ?';
                $params[] = (int)$input['id_dokter'];
            }
            if (isset($input['tanggal_kunjungan'])) {
                $updateFields[] = 'tanggal_kunjungan = ?';
                $params[] = $input['tanggal_kunjungan'];
            }
            if (isset($input['keluhan'])) {
                $updateFields[] = 'keluhan = ?';
                $params[] = $input['keluhan'];
            }
            if (isset($input['diagnosa'])) {
                $updateFields[] = 'diagnosa = ?';
                $params[] = $input['diagnosa'];
            }
            if (isset($input['biaya'])) {
                $updateFields[] = 'biaya = ?';
                $params[] = $input['biaya'];
            }
            
            if (empty($updateFields)) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Tidak ada data yang akan diupdate'
                ], JSON_PRETTY_PRINT);
                exit;
            }
            
            // Update data
            $params[] = $id;
            $sql = 'UPDATE kunjungan SET ' . implode(', ', $updateFields) . ' WHERE id_kunjungan = ?';
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            
            // Ambil data yang sudah diupdate
            $stmt = $pdo->prepare('
                SELECT k.*, 
                       p.nama_pasien, p.no_ktp,
                       d.nama_dokter, d.spesialisasi
                FROM kunjungan k
                LEFT JOIN pasien p ON k.id_pasien = p.id_pasien
                LEFT JOIN dokter d ON k.id_dokter = d.id_dokter
                WHERE k.id_kunjungan = ?
            ');
            $stmt->execute([$id]);
            $updatedKunjungan = $stmt->fetch(PDO::FETCH_ASSOC);
            
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Data kunjungan berhasil diupdate',
                'data' => $updatedKunjungan
            ], JSON_PRETTY_PRINT);
            break;
            
        case 'DELETE':
            // DELETE /kunjungan?id={id} - Menghapus data kunjungan
            $id = (int)($_GET['id'] ?? 0);
            
            if ($id <= 0) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'ID kunjungan tidak valid. Gunakan format: DELETE /api/kunjungan.php?id={id}'
                ], JSON_PRETTY_PRINT);
                exit;
            }
            
            // Cek apakah kunjungan exists
            $stmt = $pdo->prepare('SELECT * FROM kunjungan WHERE id_kunjungan = ?');
            $stmt->execute([$id]);
            $kunjungan = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$kunjungan) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'Data kunjungan tidak ditemukan'
                ], JSON_PRETTY_PRINT);
                exit;
            }
            
            // Delete data
            $stmt = $pdo->prepare('DELETE FROM kunjungan WHERE id_kunjungan = ?');
            $stmt->execute([$id]);
            
            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Data kunjungan berhasil dihapus',
                'data' => $kunjungan
            ], JSON_PRETTY_PRINT);
            break;
            
        default:
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'Method tidak diizinkan. Gunakan POST, PUT, atau DELETE'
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
