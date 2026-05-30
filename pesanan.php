<?php
// Koneksi ke database
$host = 'localhost';
$dbname = 'katrigo'; // Ganti dengan nama database Anda
$username = 'root'; // Ganti dengan username database Anda
$password = ''; // Ganti dengan password database Anda

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Ambil data pesanan dari database
$query = $pdo->query("SELECT * FROM pesanan ORDER BY id DESC");
$orders = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesanan Anda</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
 <style>
/* Global Styles */
body {
  font-family: Cambria, sans-serif;
  margin: 0;
  padding: 0;
  background-color: #F6E6CB;
}

/* Header Styles */
header {
background: linear-gradient(to right, #898121, #FDA403, #E8751A);
color: black;
padding: 20px 0;
color: blacks;
padding: 20px;
text-align: center;
}

.back-btn {
background-color: transparent;
border: none;
cursor: pointer;
color: black;
outline-width: 100%;
font-size: 20px; /* Ukuran ikon */
margin-right: 980px;
font-weight: bold;
text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5); 
}

.home-btn {
background-color: transparent;
border: none;
cursor: pointer;
color: black;
font-size: 20px; /* Ukuran ikon */
margin-right: 10px;
}

/* Order Page Section Styles */
section {
  padding: 20px;
}

h2 {
  margin-top: 0;
}

ul {
  list-style: none;
  margin: 0;
  padding: 0;
}

li {
  margin-bottom: 20px;
}

.order-item {
  border: 1px solid #ccc;
  padding: 10px;
  border-radius: 5px;
  margin-bottom: 10px;
  background-color: white;
}

.order-status {
  color: #fff;
  padding: 5px 10px;
  border-radius: 5px;
}

.status-diproses {
  background-color: #FDA403;
}

.status-selesai {
  background-color: green;
}

.status-dibatalkan {
  background-color: red;
}
</style>
</head>
<body>
  <!-- Header Section -->
  <header>
    <h1>Pesanan Anda</h1>
    <nav>
      <ul>
        <button onclick="window.location.href='menu.php'" class="back-btn"><i class="fas fa-arrow-left"></i></button>
        <button onclick="window.location.href='katrigo.php'" class="home-btn"><i class="fas fa-home"></i></button>
      </ul>
    </nav>
  </header>

  <!-- Halaman Pesanan Section -->
  <section id="order-page">
    <h2>Riwayat Pesanan</h2>
    <ul id="confirmed-orders">
      <?php if (empty($orders)): ?>
        <li>Belum ada pesanan yang dibuat.</li>
      <?php else: ?>
        <?php foreach ($orders as $order): 
          // Normalisasi status agar sesuai dengan kelas CSS
          $statusClass = strtolower(trim($order['status']));
        ?>
          <li class="order-item">
            <h3><?= htmlspecialchars($order['nama_menu']) ?> - Jumlah: <?= htmlspecialchars($order['jumlah_pesanan']) ?></h3>
            <p>Harga: Rp <?= number_format($order['harga'], 0, '', '') ?></p>
            <p>Status: 
              <span class="order-status status-<?= $statusClass ?>">
                <?= htmlspecialchars($order['status']) ?>
              </span>
            </p>
          </li>
        <?php endforeach; ?>
      <?php endif; ?>
    </ul>
  </section>
</body>
</html>
