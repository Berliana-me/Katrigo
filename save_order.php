<?php
// Pastikan tidak ada output HTML dari PHP
header('Content-Type: application/json');

// Error handling
error_reporting(E_ALL);
ini_set('display_errors', 0); // Matikan display errors HTML
ini_set('log_errors', 1);
error_log("Starting order process");

try {
    // Konfigurasi database
    $host = 'localhost';
    $dbname = 'katrigo'; // Ganti dengan nama database Anda
    $username = 'root'; // Ganti dengan username database Anda
    $password = ''; // Ganti dengan password database Anda

    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    // Baca raw input
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Invalid JSON data received');
    }
    
    if (empty($data['items'])) {
        throw new Exception('No items received');
    }

    $kodePesanan = 'ORD-' . date('Ymd') . '-' . substr(uniqid(), -5);
    $tanggal = date('Y-m-d H:i:s');
    
    $pdo->beginTransaction();
    
    foreach ($data['items'] as $item) {
        $sql = "INSERT INTO pesanan (nama_menu, jumlah_pesanan, harga, status, tanggal_pemesanan, kode_pesanan) 
                VALUES (:nama_menu, :jumlah_pesanan, :harga, :status, :tanggal_pemesanan, :kode_pesanan)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nama_menu' => $item['nama_menu'],
            ':jumlah_pesanan' => $item['jumlah'],
            ':harga' => $item['harga'],
            ':status' => 'pending',
            ':tanggal_pemesanan' => $tanggal,
            ':kode_pesanan' => $kodePesanan
        ]);
    }
    
    $pdo->commit();
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Pesanan berhasil disimpan',
        'kode_pesanan' => $kodePesanan
    ]);
    
} catch (Exception $e) {
    // Log error untuk debugging
    error_log("Error in save_order.php: " . $e->getMessage());
    
    // Rollback transaksi jika ada error
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    // Kirim response error dalam format JSON
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>