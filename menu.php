<?php
// Koneksi ke database
$host = "localhost"; // Ganti dengan host Anda
$username = "root"; // Ganti dengan username database Anda
$password = ""; // Ganti dengan password database Anda
$dbname = "katrigo"; // Nama database Anda

// Membuat koneksi
$conn = new mysqli($host, $username, $password, $dbname);

// Mengecek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Mengambil data dari tabel katering
$sql = "SELECT * FROM katering";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katering di Probolinggo</title>
    <style>
        body {
            font-family: cambria;
            margin: 0;
            padding: 0;
            background: linear-gradient(to right, #898121, #FDA403, #E8751A);
            color: white;
            padding: 20px 0;
            text-align: center;
        }

        header {
            background: linear-gradient(to right, #898121, #FDA403, #E8751A);
            color: white;
            padding: 20px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            text-align: center;
            font-family: cambria;
            font-style: bold;
        }
        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content:center;
        }

        nav li {
            margin-right: 20px;
        }

        nav a {
            color: #000000;
            text-decoration: none;
        }

        .container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
        }

        h1, h2 {
            color: black;
        }

        .katering-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .katering-item {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            flex: 1 1 calc(33.333% - 40px);
            padding: 15px;
            text-align: center;
        }

        .katering-item img {
            width: 50%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
        }

        .katering-item h3 {
            margin: 15px 0;
            color: #168d4d;
        }

        .katering-item p {
            color: #666;
        }

        .katering-item button {
            background-color: #C0C78C;
            color: black;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .katering-item button:hover {
            background-color: #F6E6CB;
        }

        footer {
            background-color: #333;
            color: white;
            padding: 0;
            text-align: center;
            position: fixed;
            width: 100%;
            bottom: 50;
            height: 40px; /* Atur tinggi sesuai kebutuhan */
        }
    </style>
</head>
<body>

<header>
    <h1>Daftar Katering di Probolinggo</h1>
    <nav>
        <ul>
            <li><a href="katrigo.php">Beranda</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    <h1>Pilihan Katering</h1>
    <div class="katering-list">
        <?php
        if ($result->num_rows > 0) {
            // Menampilkan data setiap menu katering
            while ($row = $result->fetch_assoc()) {
                echo '<div class="katering-item">
                <img src="' . $row['gambar'] . '" alt="' . $row['nama_katering'] . '">
                <h3>' . $row['nama_katering'] . '</h3>
                <p>' . $row['deskripsi'] . '</p>
                <button onclick="window.open(\'' . $row['link_menu'] . '\')">Menu Katering</button>
            </div>';    
            }
        } else {
            echo "<p>Tidak ada menu katering tersedia.</p>";
        }
        ?>
    </div>
</div>

<footer>
    <p>&copy; 2024 Katering Probolinggo. All Rights Reserved.</p>
</footer>

<?php
// Menutup koneksi
$conn->close();
?>

</body>
</html>
