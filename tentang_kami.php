<?php
// Konfigurasi database
$host = 'localhost'; // Host database
$user = 'root';      // Username database
$password = '';      // Password database
$dbname = 'katrigo'; // Nama database

// Membuat koneksi ke database
$conn = new mysqli($host, $user, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Query untuk mendapatkan semua data dari tabel "tentang_kami"
$sql = "SELECT * FROM tentang_kami"; // Ambil semua data
$result = $conn->query($sql);

// Periksa apakah ada data
if ($result->num_rows > 0) {
    $data_list = $result->fetch_all(MYSQLI_ASSOC); // Ambil semua data dalam bentuk array
} else {
    echo "Tidak ada data yang ditemukan.";
    exit;
}

// Tutup koneksi
$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami</title>
    <link rel="stylesheet" href="styles.css"> <!-- Menghubungkan file CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> <!-- Tambahkan Font Awesome -->
    <style>
        /* Inline CSS untuk styling */
        body {
            font-family: Cambria, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #F6E6CB;
        }

        header {
            background: linear-gradient(to right, #898121, #FDA403, #E8751A);
            color: black;
            padding: 30px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
        }

        header h1 {
            margin-left: 142px;
            font-size: 36px;
        }

        .btn {
            background-color: transparent;
            border: none;
            cursor: pointer;
            color: black;
            font-size: 20px;
            margin-right: 142px;
        }

        section {
            padding: 50px 20px;
            text-align: center;
            background-color: #F6E6CB;
        }

        section h2 {
            font-size: 42px;
            margin-bottom: 20px;
            color: #333;
        }

        section p {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 20px;
            color: #555;
            text-align: justify;
        }

        .about-us {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .about-us img {
            width: 300px;
            height: auto;
            border-radius: 10px;
            margin: 20px;
        }

        .about-us .content {
            max-width: 600px;
            text-align: left;
        }

        footer {
            color: #114232;
            text-align: center;
            padding: 20px 0;
        }

        footer p {
            margin: 0;
        }
    </style>
</head>
<body>

    <header>
        <h1>Tentang Kami</h1>
        <button onclick="window.location.href='katrigo.php'" class="btn"><i class="fas fa-home"></i></button>
    </header>

    <section>
        <!-- Loop untuk menampilkan semua data -->
        <?php foreach ($data_list as $data): ?>
            <div class="about-us">
                <img src="<?= htmlspecialchars($data['image_path']) ?>" alt="Tentang Kami">
                <div class="content">
                    <h2><?= htmlspecialchars($data['title']) ?></h2>
                    <p><?= nl2br(htmlspecialchars($data['content'])) ?></p>
                </div>
            </div>
        <?php endforeach; ?>

    </section>

    <footer>
        <p>&copy; 2024 Katering Probolinggo. Semua Hak Dilindungi.</p>
    </footer>

</body>
</html>
